<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['brand', 'category', 'primaryImage', 'variants'])
            ->withAvg(['reviews' => fn($q) => $q->where('status', 'approved')], 'rating')
            ->where('is_active', true);

        // Filter by Category (Unlimited Nesting Architecture)
        if ($request->filled('category')) {
            $catSlug = $request->category;
            $category = Category::with('childrenRecursive')->where('slug', $catSlug)->first();
            if ($category) {
                $categoryIds = array_merge([$category->id], $category->getAllDescendantIds());
                $query->where(function ($q) use ($categoryIds) {
                    $q->whereIn('category_id', $categoryIds)
                      ->orWhereHas('categories', fn ($c) => $c->whereIn('categories.id', $categoryIds));
                });
            }
        }

        // Filter by Brand
        if ($request->filled('brand')) {
            $brand = Brand::where('slug', $request->brand)->first();
            if ($brand) {
                $query->where('brand_id', $brand->id);
            }
        }

        // Filter by Price
        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float) $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float) $request->max_price);
        }

        // Filter In-Stock Only
        if ($request->boolean('in_stock')) {
            $query->where('stock_quantity', '>', 0);
        }

        // Filter Discounted
        if ($request->boolean('on_sale')) {
            $query->whereNotNull('compare_at_price')->whereColumn('compare_at_price', '>', 'price');
        }

        // Filter Rating
        if ($request->filled('rating')) {
            $query->having('reviews_avg_rating', '>=', (float) $request->rating);
        }

        // Additional Attributes Filtering (Dynamic from JSON)
        $filterableAttributes = ['color', 'voltage', 'current', 'power', 'material', 'product_type'];
        foreach ($filterableAttributes as $attr) {
            if ($request->filled($attr)) {
                if ($attr === 'product_type') {
                    $query->where('product_type', $request->$attr);
                } else {
                    $query->where('specifications->' . $attr, $request->$attr);
                }
            }
        }

        // Search Term
        if ($request->filled('q')) {
            $term = trim($request->q);
            $words = array_filter(explode(' ', $term));
            
            $query->where(function ($q) use ($words) {
                foreach ($words as $word) {
                    $q->where(function ($sq) use ($word) {
                        $sq->where('name', 'like', "%{$word}%")
                          ->orWhere('sku', 'like', "%{$word}%")
                          ->orWhere('barcode', 'like', "%{$word}%")
                          ->orWhere('model_number', 'like', "%{$word}%")
                          ->orWhere('specifications', 'like', "%{$word}%")
                          ->orWhere('short_description', 'like', "%{$word}%")
                          ->orWhereHas('brand', fn($bq) => $bq->where('name', 'like', "%{$word}%"))
                          ->orWhereHas('category', fn($cq) => $cq->where('name', 'like', "%{$word}%"));
                    });
                }
            });
        }

        switch ($request->get('sort', 'latest')) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'popular':
                $query->orderBy('stock_quantity', 'desc');
                break;
            case 'featured':
                $query->orderBy('is_featured', 'desc')->latest();
                break;
            case 'rating':
                $query->orderBy('reviews_avg_rating', 'desc')->latest();
                break;
            case 'discount':
                $query->orderByRaw('(compare_at_price - price) DESC')->latest();
                break;
            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::parentsOnly()->with('childrenRecursive')->withCount('products')->get();
        $brands = Brand::has('products')->withCount('products')->get();

        $selectedCategory = $request->filled('category') ? Category::with(['parentRecursive', 'childrenRecursive'])->where('slug', $request->category)->first() : null;
        $selectedBrand = $request->filled('brand') ? Brand::where('slug', $request->brand)->first() : null;

        // Distinct Attribute Values for Filters (extracted from JSON in DB, caching recommended in prod)
        $filterData = [
            'colors' => Product::where('is_active', true)->whereNotNull('specifications->color')->pluck('specifications->color')->unique()->filter(),
            'voltages' => Product::where('is_active', true)->whereNotNull('specifications->voltage')->pluck('specifications->voltage')->unique()->filter(),
            'currents' => Product::where('is_active', true)->whereNotNull('specifications->current')->pluck('specifications->current')->unique()->filter(),
            'powers' => Product::where('is_active', true)->whereNotNull('specifications->power')->pluck('specifications->power')->unique()->filter(),
            'materials' => Product::where('is_active', true)->whereNotNull('specifications->material')->pluck('specifications->material')->unique()->filter(),
            'product_types' => Product::where('is_active', true)->whereNotNull('product_type')->distinct()->pluck('product_type')->filter(),
        ];

        return view('shop.index', compact(
            'products',
            'categories',
            'brands',
            'selectedCategory',
            'selectedBrand',
            'filterData'
        ));
    }

    public function categories()
    {
        $featuredCategories = Category::parentsOnly()
            ->featured()
            ->with(['childrenRecursive', 'products'])
            ->orderBy('display_order')
            ->get();

        $catalogueCategories = Category::parentsOnly()
            ->where('is_featured', false)
            ->with(['childrenRecursive'])
            ->orderBy('display_order')
            ->get();

        return view('categories.index', compact('featuredCategories', 'catalogueCategories'));
    }

    public function category($slug)
    {
        request()->merge(['category' => $slug]);
        return $this->index(request());
    }

    public function brand($slug)
    {
        request()->merge(['brand' => $slug]);
        return $this->index(request());
    }

    public function deals()
    {
        $products = Product::with(['brand', 'category', 'primaryImage', 'variants'])
            ->where('is_deal', true)
            ->where('is_active', true)
            ->latest()
            ->paginate(12);

        $activePromotions = \App\Models\Promotion::active()
            ->with(['products.primaryImage', 'category', 'brand'])
            ->orderBy('display_order')
            ->get();

        return view('shop.deals', compact('products', 'activePromotions'));
    }

    public function show($slug)
    {
        $product = Product::with([
            'category.parentRecursive',
            'subcategory.parentRecursive',
            'brand',
            'images',
            'variants',
            'reviews' => fn($q) => $q->where('status', 'approved')->latest(),
        ])->where('slug', $slug)->where('is_active', true)->firstOrFail();

        // Related Products in same category or brand
        $relatedProducts = Product::with(['brand', 'primaryImage'])
            ->where('id', '!=', $product->id)
            ->where(function ($q) use ($product) {
                $q->where('category_id', $product->category_id)
                  ->orWhere('brand_id', $product->brand_id);
            })
            ->where('is_active', true)
            ->take(4)
            ->get();

        return view('shop.show', compact('product', 'relatedProducts'));
    }

    public function quickView($id)
    {
        $product = Product::with(['category', 'subcategory', 'brand', 'primaryImage', 'variants'])
            ->where('is_active', true)
            ->findOrFail($id);

        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'sku' => $product->sku,
            'barcode' => $product->barcode,
            'model_number' => $product->model_number,
            'price' => (float) $product->price,
            'compare_at_price' => $product->compare_at_price ? (float) $product->compare_at_price : null,
            'sale_price' => $product->sale_price ? (float) $product->sale_price : null,
            'image' => $product->primaryImage ? asset($product->primaryImage->image_path) : null,
            'category' => $product->category?->name,
            'subcategory' => $product->subcategory?->name,
            'brand' => $product->brand ? $product->brand->name : null,
            'short_description' => $product->short_description,
            'stock_quantity' => $product->stock_quantity,
            'is_in_stock' => $product->is_in_stock,
            'voltage' => $product->voltage,
            'current' => $product->current,
            'power' => $product->power,
            'material' => $product->material,
            'color' => $product->color,
            'warranty_period' => $product->warranty_period,
            'formatted_dimensions' => $product->formatted_dimensions,
            'features' => $product->features,
            'variants' => $product->variants,
            'specifications' => $product->specifications,
        ]);
    }
}
