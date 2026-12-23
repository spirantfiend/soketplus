<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PromotionController extends Controller
{
    /**
     * Display all marketing promotions across 8 campaign engines.
     */
    public function index(Request $request)
    {
        $query = Promotion::with(['category', 'brand', 'products']);

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->active();
            } elseif ($request->status === 'expired') {
                $query->where('ends_at', '<', now());
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('badge_text', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $promotions = $query->orderBy('display_order')->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => Promotion::count(),
            'active' => Promotion::active()->count(),
            'flash_sales' => Promotion::where('type', Promotion::TYPE_FLASH_SALE)->active()->count(),
            'bundles' => Promotion::where('type', Promotion::TYPE_BUNDLE_OFFER)->count(),
        ];

        return view('admin.promotions.index', compact('promotions', 'stats'));
    }

    /**
     * Show form to create a new promotion.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        $products = Product::where('is_active', true)->select('id', 'name', 'sku', 'price')->orderBy('name')->get();

        return view('admin.promotions.create', compact('categories', 'brands', 'products'));
    }

    /**
     * Store newly created promotion.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'type' => 'required|in:flash_sale,category_sale,product_sale,seasonal_sale,new_customer_discount,first_order_offer,free_shipping,bundle_offer',
            'badge_text' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:1000',
            'discount_type' => 'required|in:percentage,fixed,bundle_price,free_shipping',
            'discount_value' => 'nullable|numeric|min:0',
            'min_order_amount' => 'nullable|numeric|min:0',
            'max_discount_cap' => 'nullable|numeric|min:0',
            'specific_category_id' => 'nullable|exists:categories,id',
            'specific_brand_id' => 'nullable|exists:brands,id',
            'bundle_price' => 'nullable|numeric|min:0',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'is_active' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'display_order' => 'nullable|integer',
            'product_ids' => 'nullable|array',
            'product_ids.*' => 'exists:products,id',
            'special_prices' => 'nullable|array',
        ]);

        $baseSlug = Str::slug($validated['title']);
        $slug = $baseSlug;
        $c = 1;
        while (Promotion::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$c}";
            $c++;
        }
        $validated['slug'] = $slug;

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['discount_value'] = $validated['discount_value'] ?? 0;
        $validated['display_order'] = $validated['display_order'] ?? 0;

        $promotion = Promotion::create($validated);

        // Sync products if provided
        if (!empty($request->product_ids)) {
            $syncData = [];
            foreach ($request->product_ids as $pid) {
                $specialPrice = $request->special_prices[$pid] ?? null;
                $syncData[$pid] = ['special_price' => $specialPrice ?: null];
            }
            $promotion->products()->sync($syncData);
        }

        return redirect()->route('admin.promotions.index')->with('success', "Promotion '{$promotion->title}' created successfully.");
    }

    /**
     * Show form for editing promotion.
     */
    public function edit($id)
    {
        $promotion = Promotion::with('products')->findOrFail($id);
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        $products = Product::where('is_active', true)->select('id', 'name', 'sku', 'price')->orderBy('name')->get();

        return view('admin.promotions.edit', compact('promotion', 'categories', 'brands', 'products'));
    }

    /**
     * Update specified promotion.
     */
    public function update(Request $request, $id)
    {
        $promotion = Promotion::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'type' => 'required|in:flash_sale,category_sale,product_sale,seasonal_sale,new_customer_discount,first_order_offer,free_shipping,bundle_offer',
            'badge_text' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:1000',
            'discount_type' => 'required|in:percentage,fixed,bundle_price,free_shipping',
            'discount_value' => 'nullable|numeric|min:0',
            'min_order_amount' => 'nullable|numeric|min:0',
            'max_discount_cap' => 'nullable|numeric|min:0',
            'specific_category_id' => 'nullable|exists:categories,id',
            'specific_brand_id' => 'nullable|exists:brands,id',
            'bundle_price' => 'nullable|numeric|min:0',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date',
            'is_active' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'display_order' => 'nullable|integer',
            'product_ids' => 'nullable|array',
            'product_ids.*' => 'exists:products,id',
            'special_prices' => 'nullable|array',
        ]);

        if ($promotion->title !== $validated['title']) {
            $baseSlug = Str::slug($validated['title']);
            $slug = $baseSlug;
            $c = 1;
            while (Promotion::where('slug', $slug)->where('id', '!=', $promotion->id)->exists()) {
                $slug = "{$baseSlug}-{$c}";
                $c++;
            }
            $validated['slug'] = $slug;
        }

        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['discount_value'] = $validated['discount_value'] ?? 0;
        $validated['display_order'] = $validated['display_order'] ?? 0;

        $promotion->update($validated);

        // Sync products
        $syncData = [];
        if (!empty($request->product_ids)) {
            foreach ($request->product_ids as $pid) {
                $specialPrice = $request->special_prices[$pid] ?? null;
                $syncData[$pid] = ['special_price' => $specialPrice ?: null];
            }
        }
        $promotion->products()->sync($syncData);

        return redirect()->route('admin.promotions.index')->with('success', "Promotion '{$promotion->title}' updated successfully.");
    }

    /**
     * Delete promotion.
     */
    public function destroy($id)
    {
        $promotion = Promotion::findOrFail($id);
        $promotion->products()->detach();
        $promotion->delete();

        return redirect()->route('admin.promotions.index')->with('success', "Promotion '{$promotion->title}' deleted successfully.");
    }

    /**
     * Toggle active status.
     */
    public function toggle($id)
    {
        $promotion = Promotion::findOrFail($id);
        $promotion->is_active = !$promotion->is_active;
        $promotion->save();

        return back()->with('success', "Promotion status updated.");
    }
}
