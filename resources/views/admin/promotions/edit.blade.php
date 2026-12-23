@extends('layouts.admin')

@section('page_title', 'Edit Campaign: ' . $promotion->title)

@section('content')
<div class="max-w-3xl mx-auto space-y-6" x-data="{
    promoType: '{{ old('type', $promotion->type) }}',
    discType: '{{ old('discount_type', $promotion->discount_type) }}',
    updateType(val) {
        this.promoType = val;
        if (val === 'free_shipping') {
            this.discType = 'free_shipping';
        } else if (val === 'bundle_offer') {
            this.discType = 'bundle_price';
        } else if (this.discType === 'free_shipping' || this.discType === 'bundle_price') {
            this.discType = 'percentage';
        }
    }
}">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Edit Campaign: {{ $promotion->title }}</h2>
            <p class="text-xs text-slate-500">Update promotional rules, discount values, product bundles, and expiration timer.</p>
        </div>
        <a href="{{ route('admin.promotions.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition flex items-center gap-1.5">
            &larr; Back to Campaigns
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

    <form action="{{ route('admin.promotions.update', $promotion->id) }}" method="POST" class="space-y-6 text-xs">
        @csrf
        @method('PUT')

        <!-- 1. Campaign Strategy & Type Selection -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-5">
            <h3 class="text-sm font-black text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="sparkles" class="w-4 h-4 text-electric-600"></i>
                <span>1. Campaign Strategy & Type</span>
            </h3>

            <!-- 8 Type Radio Buttons Grid -->
            <div>
                <label class="block font-bold text-slate-700 mb-2">Select Campaign Engine <span class="text-rose-500">*</span></label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <button type="button" @click="updateType('flash_sale')" :class="promoType === 'flash_sale' ? 'border-electric-600 bg-electric-50/50 text-electric-900 ring-2 ring-electric-500' : 'border-slate-200 hover:bg-slate-50 text-slate-700'" class="p-3 border rounded-2xl text-left transition flex flex-col justify-between h-20">
                        <i data-lucide="flame" class="w-4 h-4 text-rose-600"></i>
                        <div class="font-extrabold text-[11px] leading-tight">Flash Sale</div>
                    </button>

                    <button type="button" @click="updateType('category_sale')" :class="promoType === 'category_sale' ? 'border-electric-600 bg-electric-50/50 text-electric-900 ring-2 ring-electric-500' : 'border-slate-200 hover:bg-slate-50 text-slate-700'" class="p-3 border rounded-2xl text-left transition flex flex-col justify-between h-20">
                        <i data-lucide="layers" class="w-4 h-4 text-blue-600"></i>
                        <div class="font-extrabold text-[11px] leading-tight">Category Sale</div>
                    </button>

                    <button type="button" @click="updateType('product_sale')" :class="promoType === 'product_sale' ? 'border-electric-600 bg-electric-50/50 text-electric-900 ring-2 ring-electric-500' : 'border-slate-200 hover:bg-slate-50 text-slate-700'" class="p-3 border rounded-2xl text-left transition flex flex-col justify-between h-20">
                        <i data-lucide="tag" class="w-4 h-4 text-emerald-600"></i>
                        <div class="font-extrabold text-[11px] leading-tight">Product Sale</div>
                    </button>

                    <button type="button" @click="updateType('seasonal_sale')" :class="promoType === 'seasonal_sale' ? 'border-electric-600 bg-electric-50/50 text-electric-900 ring-2 ring-electric-500' : 'border-slate-200 hover:bg-slate-50 text-slate-700'" class="p-3 border rounded-2xl text-left transition flex flex-col justify-between h-20">
                        <i data-lucide="calendar" class="w-4 h-4 text-amber-600"></i>
                        <div class="font-extrabold text-[11px] leading-tight">Seasonal Sale</div>
                    </button>

                    <button type="button" @click="updateType('new_customer_discount')" :class="promoType === 'new_customer_discount' ? 'border-electric-600 bg-electric-50/50 text-electric-900 ring-2 ring-electric-500' : 'border-slate-200 hover:bg-slate-50 text-slate-700'" class="p-3 border rounded-2xl text-left transition flex flex-col justify-between h-20">
                        <i data-lucide="user-plus" class="w-4 h-4 text-purple-600"></i>
                        <div class="font-extrabold text-[11px] leading-tight">New Customer</div>
                    </button>

                    <button type="button" @click="updateType('first_order_offer')" :class="promoType === 'first_order_offer' ? 'border-electric-600 bg-electric-50/50 text-electric-900 ring-2 ring-electric-500' : 'border-slate-200 hover:bg-slate-50 text-slate-700'" class="p-3 border rounded-2xl text-left transition flex flex-col justify-between h-20">
                        <i data-lucide="sparkles" class="w-4 h-4 text-indigo-600"></i>
                        <div class="font-extrabold text-[11px] leading-tight">First Order Offer</div>
                    </button>

                    <button type="button" @click="updateType('free_shipping')" :class="promoType === 'free_shipping' ? 'border-electric-600 bg-electric-50/50 text-electric-900 ring-2 ring-electric-500' : 'border-slate-200 hover:bg-slate-50 text-slate-700'" class="p-3 border rounded-2xl text-left transition flex flex-col justify-between h-20">
                        <i data-lucide="truck" class="w-4 h-4 text-cyan-600"></i>
                        <div class="font-extrabold text-[11px] leading-tight">Free Shipping</div>
                    </button>

                    <button type="button" @click="updateType('bundle_offer')" :class="promoType === 'bundle_offer' ? 'border-electric-600 bg-electric-50/50 text-electric-900 ring-2 ring-electric-500' : 'border-slate-200 hover:bg-slate-50 text-slate-700'" class="p-3 border rounded-2xl text-left transition flex flex-col justify-between h-20">
                        <i data-lucide="package" class="w-4 h-4 text-violet-600"></i>
                        <div class="font-extrabold text-[11px] leading-tight">Bundle Offer</div>
                    </button>
                </div>
                <input type="hidden" name="type" :value="promoType">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Campaign Title <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $promotion->title) }}" required class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-electric-500 text-slate-900">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Badge Tag / Ribbon Text</label>
                    <input type="text" name="badge_text" value="{{ old('badge_text', $promotion->badge_text) }}" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-900">
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Promotion Description & Customer Terms</label>
                <textarea name="description" rows="2" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-900">{{ old('description', $promotion->description) }}</textarea>
            </div>
        </div>

        <!-- 2. Discount & Benefits -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-5">
            <h3 class="text-sm font-black text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="tag" class="w-4 h-4 text-emerald-600"></i>
                <span>2. Discount Mechanism & Value</span>
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Discount Calculation Type</label>
                    <select name="discount_type" x-model="discType" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800">
                        <option value="percentage">Percentage Discount (%)</option>
                        <option value="fixed">Fixed Taka Discount (৳)</option>
                        <option value="bundle_price">Fixed Bundle Package Price (৳)</option>
                        <option value="free_shipping">Free Shipping Exemption</option>
                    </select>
                </div>

                <div x-show="discType === 'percentage' || discType === 'fixed'">
                    <label class="block font-bold text-slate-700 mb-1">
                        <span x-text="discType === 'percentage' ? 'Discount Value (%) *' : 'Discount Amount (৳) *'"></span>
                    </label>
                    <input type="number" step="0.01" name="discount_value" value="{{ old('discount_value', $promotion->discount_value) }}" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-900 font-bold">
                </div>

                <div x-show="discType === 'bundle_price'">
                    <label class="block font-bold text-purple-900 mb-1">Combo Bundle Special Price (৳) *</label>
                    <input type="number" step="0.01" name="bundle_price" value="{{ old('bundle_price', $promotion->bundle_price) }}" class="w-full p-3 bg-purple-50 border border-purple-200 rounded-xl focus:bg-white text-purple-900 font-black">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Minimum Order Spend (৳)</label>
                    <input type="number" step="0.01" name="min_order_amount" value="{{ old('min_order_amount', $promotion->min_order_amount) }}" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-900">
                </div>

                <div x-show="discType === 'percentage'">
                    <label class="block font-bold text-slate-700 mb-1">Maximum Discount Cap (৳)</label>
                    <input type="number" step="0.01" name="max_discount_cap" value="{{ old('max_discount_cap', $promotion->max_discount_cap) }}" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-900">
                </div>
            </div>
        </div>

        <!-- 3. Catalog Scope & Target Items -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-5">
            <h3 class="text-sm font-black text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="layers" class="w-4 h-4 text-blue-600"></i>
                <span>3. Targeted Catalog Scope</span>
            </h3>

            <!-- Specific Category Selection -->
            <div x-show="promoType === 'category_sale'">
                <label class="block font-bold text-slate-700 mb-1">Target Category *</label>
                <select name="specific_category_id" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800">
                    <option value="">&mdash; Select Electrical Category &mdash;</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('specific_category_id', $promotion->specific_category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->hierarchical_name ?? $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Specific Brand Selection -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Target Brand / OEM Manufacturer</label>
                    <select name="specific_brand_id" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800">
                        <option value="">&mdash; Any Brand / Sitewide &mdash;</option>
                        @foreach($brands as $b)
                            <option value="{{ $b->id }}" {{ old('specific_brand_id', $promotion->specific_brand_id) == $b->id ? 'selected' : '' }}>
                                {{ $b->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Products Selection (For Flash Sale, Product Sale, Bundle Offer) -->
            @php
                $attachedProductIds = $promotion->products->pluck('id')->toArray();
                $productPivotPrices = $promotion->products->pluck('pivot.special_price', 'id')->toArray();
            @endphp
            <div x-show="promoType === 'product_sale' || promoType === 'flash_sale' || promoType === 'bundle_offer'" class="space-y-3 pt-2">
                <label class="block font-bold text-slate-700">
                    <span x-text="promoType === 'bundle_offer' ? 'Select Bundle Products *' : 'Select Featured Promotional Items'"></span>
                </label>
                <div class="max-h-60 overflow-y-auto border border-slate-200 rounded-2xl p-3 space-y-2 bg-slate-50">
                    @foreach($products as $prod)
                        @php
                            $isSelected = in_array($prod->id, $attachedProductIds);
                            $dealPrice = $productPivotPrices[$prod->id] ?? '';
                        @endphp
                        <label class="flex items-center justify-between p-2 hover:bg-white rounded-xl cursor-pointer transition border border-transparent hover:border-slate-200">
                            <div class="flex items-center gap-2.5">
                                <input type="checkbox" name="product_ids[]" value="{{ $prod->id }}" {{ $isSelected ? 'checked' : '' }} class="w-4 h-4 text-electric-600 rounded border-slate-300">
                                <div>
                                    <div class="font-bold text-slate-900">{{ $prod->name }}</div>
                                    <div class="text-[10px] text-slate-400 font-mono">{{ $prod->sku }} &bull; Regular: ৳{{ number_format($prod->price, 2) }}</div>
                                </div>
                            </div>
                            <div class="w-28">
                                <input type="number" step="0.01" name="special_prices[{{ $prod->id }}]" value="{{ $dealPrice }}" placeholder="Deal ৳" class="w-full p-1.5 bg-white border border-slate-200 rounded-lg text-xs font-bold text-emerald-700 text-right">
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- 4. Campaign Scheduling & Flags -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-5">
            <h3 class="text-sm font-black text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="clock" class="w-4 h-4 text-cyan-600"></i>
                <span>4. Countdown Schedule & Visibility</span>
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Start Date & Time</label>
                    <input type="datetime-local" name="starts_at" value="{{ old('starts_at', $promotion->starts_at ? $promotion->starts_at->format('Y-m-d\TH:i') : '') }}" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-900">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">End / Countdown Expiration Date</label>
                    <input type="datetime-local" name="ends_at" value="{{ old('ends_at', $promotion->ends_at ? $promotion->ends_at->format('Y-m-d\TH:i') : '') }}" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-900">
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-6 pt-2 border-t border-slate-100">
                <label class="flex items-center gap-2.5 cursor-pointer font-bold text-slate-800">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $promotion->is_active) ? 'checked' : '' }} class="w-4 h-4 text-emerald-600 rounded border-slate-300">
                    <span>Activate Campaign Immediately</span>
                </label>

                <label class="flex items-center gap-2.5 cursor-pointer font-bold text-slate-800">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $promotion->is_featured) ? 'checked' : '' }} class="w-4 h-4 text-amber-500 rounded border-slate-300">
                    <span>Pin on Homepage Top Hero Banner</span>
                </label>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.promotions.index') }}" class="px-5 py-3 rounded-xl border border-slate-200 text-slate-600 font-bold hover:bg-slate-100 transition">
                Cancel
            </a>
            <button type="submit" class="px-6 py-3 bg-electric-600 hover:bg-electric-700 text-white rounded-xl font-bold shadow-md hover:shadow-lg transition">
                Update Campaign
            </button>
        </div>
    </form>
</div>
@endsection
