<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    /**
     * Display a listing of all promotional coupons.
     */
    public function index(Request $request)
    {
        $query = Coupon::with(['specificProduct', 'specificCategory', 'specificBrand', 'specificUser', 'getYProduct'])
            ->withCount('usages');

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true)
                      ->where(fn($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>=', now()));
            } elseif ($request->status === 'expired') {
                $query->where('expires_at', '<', now());
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $coupons = $query->latest()->paginate(20)->withQueryString();

        $stats = [
            'total' => Coupon::count(),
            'active' => Coupon::where('is_active', true)->where(fn($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>=', now()))->count(),
            'total_redeemed' => Coupon::sum('used_count'),
            'free_shipping' => Coupon::where('type', Coupon::TYPE_FREE_SHIPPING)->count(),
        ];

        return view('admin.coupons.index', compact('coupons', 'stats'));
    }

    /**
     * Show the form for creating a new coupon.
     */
    public function create()
    {
        $products = Product::where('is_active', true)->select('id', 'name', 'sku', 'price')->orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        $customers = User::orderBy('name')->limit(100)->get();

        return view('admin.coupons.create', compact('products', 'categories', 'brands', 'customers'));
    }

    /**
     * Store a newly created coupon in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:coupons,code',
            'description' => 'nullable|string|max:500',
            'type' => 'required|in:percentage,fixed,free_shipping,buy_x_get_y',
            'value' => 'nullable|numeric|min:0',
            'buy_x_qty' => 'nullable|integer|min:1',
            'get_y_qty' => 'nullable|integer|min:1',
            'get_y_product_id' => 'nullable|exists:products,id',
            'min_spend' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'specific_product_id' => 'nullable|exists:products,id',
            'specific_category_id' => 'nullable|exists:categories,id',
            'specific_brand_id' => 'nullable|exists:brands,id',
            'specific_user_id' => 'nullable|exists:users,id',
            'first_order_only' => 'nullable|boolean',
            'usage_limit' => 'nullable|integer|min:1',
            'per_customer_limit' => 'nullable|integer|min:1',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after_or_equal:starts_at',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['first_order_only'] = $request->boolean('first_order_only');
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['value'] = $validated['value'] ?? 0;

        Coupon::create($validated);

        return redirect()->route('admin.coupons.index')->with('success', "Coupon '{$validated['code']}' created successfully.");
    }

    /**
     * Show the form for editing the specified coupon.
     */
    public function edit($id)
    {
        $coupon = Coupon::findOrFail($id);
        $products = Product::where('is_active', true)->select('id', 'name', 'sku', 'price')->orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        $customers = User::orderBy('name')->limit(100)->get();

        return view('admin.coupons.edit', compact('coupon', 'products', 'categories', 'brands', 'customers'));
    }

    /**
     * Update the specified coupon in storage.
     */
    public function update(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);

        $validated = $request->validate([
            'code' => "required|string|max:50|unique:coupons,code,{$id}",
            'description' => 'nullable|string|max:500',
            'type' => 'required|in:percentage,fixed,free_shipping,buy_x_get_y',
            'value' => 'nullable|numeric|min:0',
            'buy_x_qty' => 'nullable|integer|min:1',
            'get_y_qty' => 'nullable|integer|min:1',
            'get_y_product_id' => 'nullable|exists:products,id',
            'min_spend' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'specific_product_id' => 'nullable|exists:products,id',
            'specific_category_id' => 'nullable|exists:categories,id',
            'specific_brand_id' => 'nullable|exists:brands,id',
            'specific_user_id' => 'nullable|exists:users,id',
            'first_order_only' => 'nullable|boolean',
            'usage_limit' => 'nullable|integer|min:1',
            'per_customer_limit' => 'nullable|integer|min:1',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['first_order_only'] = $request->boolean('first_order_only');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['value'] = $validated['value'] ?? 0;

        $coupon->update($validated);

        return redirect()->route('admin.coupons.index')->with('success', "Coupon '{$coupon->code}' updated successfully.");
    }

    /**
     * Remove the specified coupon from storage.
     */
    public function destroy($id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->delete();

        return redirect()->route('admin.coupons.index')->with('success', "Coupon '{$coupon->code}' deleted successfully.");
    }
}
