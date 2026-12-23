@extends('layouts.admin')

@section('page_title', 'Marketing & Promotion Engine')

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Campaign & Promotion Engine</h2>
            <p class="text-xs text-slate-500">
                Launch Flash Sales, Category Sales, Product Sales, Seasonal Campaigns, First Order Offers, Free Shipping & Bundles.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('shop.deals') }}" target="_blank" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition flex items-center gap-1.5">
                <i data-lucide="external-link" class="w-4 h-4 text-slate-500"></i>
                <span>Storefront Deals</span>
            </a>
            <a href="{{ route('admin.promotions.create') }}" class="px-4 py-2.5 bg-electric-600 hover:bg-electric-700 text-white font-bold text-xs rounded-xl transition flex items-center gap-1.5 shadow-md">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Launch New Campaign</span>
            </a>
        </div>
    </div>

    <!-- Stats Bar -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Campaigns</div>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ number_format($stats['total']) }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider">Active Deals</div>
            <div class="text-2xl font-black text-emerald-600 mt-1">{{ number_format($stats['active']) }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-[10px] font-bold text-flare-600 uppercase tracking-wider">Active Flash Sales</div>
            <div class="text-2xl font-black text-flare-600 mt-1">{{ number_format($stats['flash_sales']) }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-[10px] font-bold text-purple-600 uppercase tracking-wider">Bundle Packages</div>
            <div class="text-2xl font-black text-purple-600 mt-1">{{ number_format($stats['bundles']) }}</div>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white p-4 rounded-3xl border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('admin.promotions.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Search campaign title, badge text, or details..." 
                    class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-semibold text-slate-900 focus:outline-hidden focus:ring-2 focus:ring-electric-500 focus:bg-white transition"
                >
            </div>

            <div class="flex items-center gap-2">
                <select name="type" class="px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-bold text-slate-700" onchange="this.form.submit()">
                    <option value="">All Campaign Types (8 Types)</option>
                    <option value="flash_sale" {{ request('type') === 'flash_sale' ? 'selected' : '' }}>Flash Sale</option>
                    <option value="category_sale" {{ request('type') === 'category_sale' ? 'selected' : '' }}>Category Sale</option>
                    <option value="product_sale" {{ request('type') === 'product_sale' ? 'selected' : '' }}>Product Sale</option>
                    <option value="seasonal_sale" {{ request('type') === 'seasonal_sale' ? 'selected' : '' }}>Seasonal Sale</option>
                    <option value="new_customer_discount" {{ request('type') === 'new_customer_discount' ? 'selected' : '' }}>New Customer Discount</option>
                    <option value="first_order_offer" {{ request('type') === 'first_order_offer' ? 'selected' : '' }}>First Order Offer</option>
                    <option value="free_shipping" {{ request('type') === 'free_shipping' ? 'selected' : '' }}>Free Shipping</option>
                    <option value="bundle_offer" {{ request('type') === 'bundle_offer' ? 'selected' : '' }}>Bundle Offer</option>
                </select>

                <select name="status" class="px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-bold text-slate-700" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Running Active</option>
                    <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Disabled</option>
                </select>

                <button type="submit" class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-2xl transition">
                    Filter
                </button>

                @if(request()->hasAny(['search', 'type', 'status']))
                    <a href="{{ route('admin.promotions.index') }}" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs rounded-2xl transition flex items-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Promotions Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <table class="w-full text-xs text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-black text-[10px]">
                <tr>
                    <th class="py-4 px-6">Promotion Campaign</th>
                    <th class="py-4 px-4">Campaign Type</th>
                    <th class="py-4 px-4">Discount / Value</th>
                    <th class="py-4 px-4">Catalog Scope</th>
                    <th class="py-4 px-4">Schedule / Expiry</th>
                    <th class="py-4 px-4">Status</th>
                    <th class="py-4 px-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($promotions as $promo)
                    <tr class="hover:bg-slate-50/80 transition">
                        <!-- Campaign Title & Badge -->
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.promotions.edit', $promo->id) }}" class="font-bold text-slate-900 hover:text-electric-600 text-sm">
                                    {{ $promo->title }}
                                </a>
                                @if($promo->badge_text)
                                    <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-flare-100 text-flare-800">
                                        {{ $promo->badge_text }}
                                    </span>
                                @endif
                            </div>
                            @if($promo->description)
                                <div class="text-[11px] text-slate-400 mt-0.5 line-clamp-1 max-w-[240px]" title="{{ $promo->description }}">
                                    {{ $promo->description }}
                                </div>
                            @endif
                        </td>

                        <!-- Campaign Type Badge -->
                        <td class="py-4 px-4">
                            @php
                                $typeLabels = [
                                    'flash_sale' => ['Flash Sale', 'bg-rose-50 text-rose-700 border-rose-200', 'flame'],
                                    'category_sale' => ['Category Sale', 'bg-blue-50 text-blue-700 border-blue-200', 'layers'],
                                    'product_sale' => ['Product Sale', 'bg-emerald-50 text-emerald-700 border-emerald-200', 'tag'],
                                    'seasonal_sale' => ['Seasonal Sale', 'bg-amber-50 text-amber-800 border-amber-200', 'calendar'],
                                    'new_customer_discount' => ['New Customer', 'bg-purple-50 text-purple-700 border-purple-200', 'user-plus'],
                                    'first_order_offer' => ['First Order Offer', 'bg-indigo-50 text-indigo-700 border-indigo-200', 'sparkles'],
                                    'free_shipping' => ['Free Shipping', 'bg-cyan-50 text-cyan-700 border-cyan-200', 'truck'],
                                    'bundle_offer' => ['Bundle Offer', 'bg-violet-50 text-violet-700 border-violet-200', 'package'],
                                ];
                                $meta = $typeLabels[$promo->type] ?? [$promo->type, 'bg-slate-100 text-slate-600 border-slate-200', 'tag'];
                            @endphp
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl text-[10px] font-bold border {{ $meta[1] }}">
                                <i data-lucide="{{ $meta[2] }}" class="w-3 h-3"></i>
                                <span>{{ $meta[0] }}</span>
                            </span>
                        </td>

                        <!-- Discount Benefit -->
                        <td class="py-4 px-4">
                            @if($promo->discount_type === 'percentage')
                                <div class="font-black text-emerald-600 text-sm">{{ (float)$promo->discount_value }}% OFF</div>
                                @if($promo->max_discount_cap)
                                    <div class="text-[10px] text-slate-400">Cap: ৳{{ number_format($promo->max_discount_cap, 2) }}</div>
                                @endif
                            @elseif($promo->discount_type === 'fixed')
                                <div class="font-black text-electric-600 text-sm">৳{{ number_format($promo->discount_value, 2) }} FLAT</div>
                            @elseif($promo->discount_type === 'bundle_price')
                                <div class="font-black text-purple-600 text-sm">৳{{ number_format($promo->bundle_price, 2) }} Combo</div>
                            @elseif($promo->discount_type === 'free_shipping')
                                <div class="font-black text-cyan-600">100% Free Shipping</div>
                            @endif

                            @if($promo->min_order_amount)
                                <div class="text-[10px] text-slate-500 font-semibold mt-0.5">
                                    Min: ৳{{ number_format($promo->min_order_amount, 2) }}
                                </div>
                            @endif
                        </td>

                        <!-- Catalog Scope -->
                        <td class="py-4 px-4 text-slate-600">
                            @if($promo->category)
                                <div class="font-bold text-slate-800">Cat: {{ $promo->category->name }}</div>
                            @elseif($promo->brand)
                                <div class="font-bold text-slate-800">Brand: {{ $promo->brand->name }}</div>
                            @elseif($promo->products->count() > 0)
                                <div class="font-bold text-slate-800">{{ $promo->products->count() }} Linked Items</div>
                            @else
                                <div class="text-slate-400 italic">Sitewide Store</div>
                            @endif
                        </td>

                        <!-- Schedule / Expiry -->
                        <td class="py-4 px-4 text-slate-600">
                            @if($promo->ends_at)
                                <div class="text-[11px] font-semibold {{ $promo->ends_at->isPast() ? 'text-rose-600' : 'text-slate-900' }}">
                                    {{ $promo->ends_at->format('M d, Y h:i A') }}
                                </div>
                                @if($promo->isRunning() && $promo->time_remaining)
                                    <div class="text-[10px] font-black text-flare-600">
                                        ⏳ {{ $promo->time_remaining }}
                                    </div>
                                @endif
                            @else
                                <span class="text-slate-400 italic">No expiry</span>
                            @endif
                        </td>

                        <!-- Status -->
                        <td class="py-4 px-4">
                            @if(!$promo->is_active)
                                <span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase bg-slate-100 text-slate-500 border border-slate-200">
                                    Disabled
                                </span>
                            @elseif($promo->ends_at && $promo->ends_at->isPast())
                                <span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase bg-rose-50 text-rose-700 border border-rose-200">
                                    Ended
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Live
                                </span>
                            @endif
                        </td>

                        <!-- Actions -->
                        <td class="py-4 px-6 text-right">
                            <div class="flex items-center justify-end gap-1.5">
                                <a href="{{ route('admin.promotions.edit', $promo->id) }}" class="p-1.5 text-slate-400 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition" title="Edit Campaign">
                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                </a>

                                <form action="{{ route('admin.promotions.toggle', $promo->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="p-1.5 text-slate-400 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition" title="Toggle active status">
                                        <i data-lucide="{{ $promo->is_active ? 'eye-off' : 'eye' }}" class="w-4 h-4"></i>
                                    </button>
                                </form>

                                <form action="{{ route('admin.promotions.destroy', $promo->id) }}" method="POST" onsubmit="return confirm('Delete campaign \'{{ addslashes($promo->title) }}\'?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Delete Campaign">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-slate-400 font-bold">
                            No marketing campaigns found. Click "Launch New Campaign" to activate flash sales, bundles, or free shipping.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($promotions->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $promotions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
