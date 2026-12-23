@extends('layouts.admin')

@section('page_title', 'Create Promotional Coupon')

@section('content')
<div class="max-w-3xl mx-auto space-y-6" x-data="{
    couponType: '{{ old('type', 'percentage') }}',
    hasTargetScope: '{{ old('specific_product_id') || old('specific_category_id') || old('specific_brand_id') || old('specific_user_id') ? 'yes' : 'no' }}'
}">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Create Promotional Coupon</h2>
            <p class="text-xs text-slate-500">Configure discount mechanisms, targeted conditions, limits, and schedule.</p>
        </div>
        <a href="{{ route('admin.coupons.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition flex items-center gap-1.5">
            &larr; Back to Coupons
        </a>
    </div>

    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 text-xs rounded-2xl">
            <ul class="list-disc pl-4 space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.coupons.store') }}" method="POST" class="space-y-6 text-xs">
        @csrf

        <!-- 1. Coupon Identity & Type -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-5">
            <h3 class="text-sm font-black text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="tag" class="w-4 h-4 text-electric-600"></i>
                <span>Coupon Identity & Type</span>
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Coupon Promo Code <span class="text-rose-500">*</span></label>
                    <input type="text" name="code" value="{{ old('code') }}" required class="w-full p-3 font-mono font-black uppercase text-slate-900 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-electric-500" placeholder="e.g. FLASH30, FREESHIP, B2G1">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Coupon Type <span class="text-rose-500">*</span></label>
                    <select name="type" x-model="couponType" required class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800 focus:bg-white focus:ring-2 focus:ring-electric-500">
                        <option value="percentage">Percentage Discount (%)</option>
                        <option value="fixed">Fixed Amount Discount (৳)</option>
                        <option value="free_shipping">Free Shipping</option>
                        <option value="buy_x_get_y">Buy X Get Y (BOGO / Bundle)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Internal Description / Promotion Note</label>
                <input type="text" name="description" value="{{ old('description') }}" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-900" placeholder="e.g. 15% discount for Eid electrical renovation campaign">
            </div>

            <!-- Value row (Percentage / Fixed) -->
            <div x-show="couponType === 'percentage' || couponType === 'fixed'" class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">
                        <span x-text="couponType === 'percentage' ? 'Discount Percentage (%) *' : 'Fixed Discount Taka Amount (৳) *'"></span>
                    </label>
                    <input type="number" step="0.01" name="value" value="{{ old('value', 10) }}" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-900 font-bold" placeholder="e.g. 15 or 300">
                </div>

                <div x-show="couponType === 'percentage'">
                    <label class="block font-bold text-slate-700 mb-1">Maximum Discount Cap (৳)</label>
                    <input type="number" step="0.01" name="max_discount" value="{{ old('max_discount') }}" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-900" placeholder="e.g. 1000 (Optional)">
                    <p class="text-[10px] text-slate-400 mt-1">Caps the maximum total discount value regardless of order size.</p>
                </div>
            </div>

            <!-- Buy X Get Y Configuration -->
            <div x-show="couponType === 'buy_x_get_y'" class="p-4 bg-purple-50 border border-purple-200 rounded-2xl space-y-4">
                <div class="font-bold text-purple-900 text-xs flex items-center gap-1.5">
                    <i data-lucide="layers" class="w-4 h-4 text-purple-600"></i>
                    <span>Buy X Get Y Bundle Rules</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block font-bold text-purple-900 mb-1">Buy Quantity (X) *</label>
                        <input type="number" name="buy_x_qty" value="{{ old('buy_x_qty', 2) }}" min="1" class="w-full p-2.5 bg-white border border-purple-200 rounded-xl text-slate-900 font-bold">
                    </div>
                    <div>
                        <label class="block font-bold text-purple-900 mb-1">Get Free Quantity (Y) *</label>
                        <input type="number" name="get_y_qty" value="{{ old('get_y_qty', 1) }}" min="1" class="w-full p-2.5 bg-white border border-purple-200 rounded-xl text-slate-900 font-bold">
                    </div>
                    <div>
                        <label class="block font-bold text-purple-900 mb-1">Specific Free Item (Y)</label>
                        <select name="get_y_product_id" class="w-full p-2.5 bg-white border border-purple-200 rounded-xl text-slate-800">
                            <option value="">Same as Purchased Product</option>
                            @foreach($products as $p)
                                <option value="{{ $p->id }}" {{ old('get_y_product_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Targeting Conditions -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-5">
            <h3 class="text-sm font-black text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="target" class="w-4 h-4 text-amber-500"></i>
                <span>Eligibility & Targeting Conditions</span>
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Minimum Order Spend (৳)</label>
                    <input type="number" step="0.01" name="min_spend" value="{{ old('min_spend') }}" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-900" placeholder="e.g. 1500.00 (Optional)">
                    <p class="text-[10px] text-slate-400 mt-1">Customer cart subtotal must reach this amount before voucher activates.</p>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Specific Customer Account</label>
                    <select name="specific_user_id" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800">
                        <option value="">&mdash; Any Customer (Open) &mdash;</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}" {{ old('specific_user_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }} ({{ $c->email }})
                            </option>
                        @endforeach
                    </select>
                    <p class="text-[10px] text-slate-400 mt-1">Restrict voucher usage exclusively to a single registered customer.</p>
                </div>
            </div>

            <!-- Specific Product / Category / Brand Targeting -->
            <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-4">
                <div class="text-slate-700 font-bold text-xs">Catalog Item Restrictions (Optional)</div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block font-bold text-slate-600 mb-1">Specific Product</label>
                        <select name="specific_product_id" class="w-full p-2.5 bg-white border border-slate-200 rounded-xl text-slate-800">
                            <option value="">All Products</option>
                            @foreach($products as $p)
                                <option value="{{ $p->id }}" {{ old('specific_product_id') == $p->id ? 'selected' : '' }}>
                                    {{ $p->name }} ({{ $p->sku }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1">Specific Category</label>
                        <select name="specific_category_id" class="w-full p-2.5 bg-white border border-slate-200 rounded-xl text-slate-800">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('specific_category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->hierarchical_name ?? $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1">Specific Brand / OEM</label>
                        <select name="specific_brand_id" class="w-full p-2.5 bg-white border border-slate-200 rounded-xl text-slate-800">
                            <option value="">All Brands</option>
                            @foreach($brands as $b)
                                <option value="{{ $b->id }}" {{ old('specific_brand_id') == $b->id ? 'selected' : '' }}>
                                    {{ $b->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="pt-2">
                <label class="flex items-center gap-2.5 cursor-pointer font-bold text-slate-800">
                    <input type="checkbox" name="first_order_only" value="1" {{ old('first_order_only') ? 'checked' : '' }} class="w-4 h-4 text-electric-600 rounded border-slate-300">
                    <span>First Order Condition (Only valid for new customer's first purchase)</span>
                </label>
            </div>
        </div>

        <!-- 3. Usage Caps & Date Validity -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-5">
            <h3 class="text-sm font-black text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="clock" class="w-4 h-4 text-cyan-600"></i>
                <span>Usage Limits & Schedule</span>
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Global Usage Limit</label>
                    <input type="number" name="usage_limit" value="{{ old('usage_limit') }}" min="1" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-900" placeholder="Leave blank for unlimited">
                    <p class="text-[10px] text-slate-400 mt-1">Total times this coupon can be redeemed across the entire store.</p>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Per Customer Limit</label>
                    <input type="number" name="per_customer_limit" value="{{ old('per_customer_limit', 1) }}" min="1" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-900" placeholder="e.g. 1 per user">
                    <p class="text-[10px] text-slate-400 mt-1">Maximum times a single customer account/email can use this voucher.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Start Date & Time</label>
                    <input type="datetime-local" name="starts_at" value="{{ old('starts_at') }}" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-900">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">End / Expiration Date & Time</label>
                    <input type="datetime-local" name="expires_at" value="{{ old('expires_at') }}" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-900">
                </div>
            </div>

            <div class="pt-2 border-t border-slate-100">
                <label class="flex items-center gap-2.5 cursor-pointer font-bold text-slate-800">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="w-4 h-4 text-emerald-600 rounded border-slate-300">
                    <span>Activate Coupon Immediately</span>
                </label>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.coupons.index') }}" class="px-5 py-3 rounded-xl border border-slate-200 text-slate-600 font-bold hover:bg-slate-100 transition">
                Cancel
            </a>
            <button type="submit" class="px-6 py-3 bg-electric-600 hover:bg-electric-700 text-white rounded-xl font-bold shadow-md hover:shadow-lg transition">
                Publish Coupon
            </button>
        </div>
    </form>
</div>
@endsection
