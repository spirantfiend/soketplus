<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function liveSearch(Request $request)
    {
        $term = trim($request->get('q', ''));

        if (strlen($term) < 2) {
            return response()->json(['products' => [], 'categories' => [], 'brands' => []]);
        }

        $words = array_filter(explode(' ', $term));

        $products = Product::with(['primaryImage', 'category', 'brand'])
            ->where('is_active', true)
            ->where(function ($q) use ($words) {
                foreach ($words as $word) {
                    $q->where(function ($sq) use ($word) {
                        $sq->where('name', 'like', "%{$word}%")
                          ->orWhere('sku', 'like', "%{$word}%")
                          ->orWhere('barcode', 'like', "%{$word}%")
                          ->orWhere('model_number', 'like', "%{$word}%")
                          ->orWhere('specifications', 'like', "%{$word}%")
                          ->orWhereHas('brand', fn($bq) => $bq->where('name', 'like', "%{$word}%"))
                          ->orWhereHas('category', fn($cq) => $cq->where('name', 'like', "%{$word}%"));
                    });
                }
            })
            ->take(6)
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'name' => $p->name,
                    'sku' => $p->sku,
                    'url' => route('shop.show', $p->slug),
                    'price' => number_format($p->price, 2),
                    'compare_at_price' => $p->compare_at_price ? number_format($p->compare_at_price, 2) : null,
                    'image' => $p->primaryImage ? asset($p->primaryImage->image_path) : asset('images/products/switch.svg'),
                    'category' => $p->category->name,
                    'brand' => $p->brand ? $p->brand->name : null,
                ];
            });

        $categories = Category::where('name', 'like', "%{$term}%")
            ->where('is_active', true)
            ->take(3)
            ->get()
            ->map(function ($c) {
                return [
                    'name' => $c->name,
                    'url' => route('shop.category', $c->slug),
                ];
            });

        $brands = Brand::has('products')
            ->where('name', 'like', "%{$term}%")
            ->where('is_active', true)
            ->take(3)
            ->get()
            ->map(function ($b) {
                return [
                    'name' => $b->name,
                    'url' => route('shop.brand', $b->slug),
                ];
            });

        return response()->json([
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands,
        ]);
    }
}
