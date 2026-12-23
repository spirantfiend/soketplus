@extends('layouts.admin')

@section('page_title', 'Marketing & Promotional Coupons')

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Coupons & Promotional Vouchers</h2>
            <p class="text-xs text-slate-500">
                Create and manage Percentage, Fixed, Free Shipping, and Buy X Get Y discounts with granular targeting.
            </p>
        </div>
        <a href="{{ route('admin.coupons.create') }}" class="px-4 py-2.5 bg-electric-600 hover:bg-electric-700 text-white font-bold text-xs rounded-xl transition flex items-center gap-1.5 shadow-md">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Create Coupon</span>
        </a>
    </div>

    <!-- Stats Bar -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Vouchers</div>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ number_format($stats['total']) }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider">Active & Valid</div>
            <div class="text-2xl font-black text-emerald-600 mt-1">{{ number_format($stats['active']) }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-[10px] font-bold text-electric-600 uppercase tracking-wider">Total Redemptions</div>
            <div class="text-2xl font-black text-electric-600 mt-1">{{ number_format($stats['total_redeemed']) }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-[10px] font-bold text-indigo-600 uppercase tracking-wider">Free Shipping Deals</div>
            <div class="text-2xl font-black text-indigo-600 mt-1">{{ number_format($stats['free_shipping']) }}</div>
        </div>
    </div>

    <!-- Filters & Search Toolbar -->
    <div class="bg-white p-4 rounded-3xl border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('admin.coupons.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Search coupon code or description..." 
                    class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-semibold text-slate-900 focus:outline-hidden focus:ring-2 focus:ring-electric-500 focus:bg-white transition"
                >
            </div>

            <div class="flex items-center gap-2">
                <select name="type" class="px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-bold text-slate-700" onchange="this.form.submit()">
                    <option value="">All Types</option>
                    <option value="percentage" {{ request('type') === 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                    <option value="fixed" {{ request('type') === 'fixed' ? 'selected' : '' }}>Fixed Amount (৳)</option>
                    <option value="free_shipping" {{ request('type') === 'free_shipping' ? 'selected' : '' }}>Free Shipping</option>
                    <option value="buy_x_get_y" {{ request('type') === 'buy_x_get_y' ? 'selected' : '' }}>Buy X Get Y</option>
                </select>

                <select name="status" class="px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-bold text-slate-700" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Disabled</option>
                </select>

                <button type="submit" class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-2xl transition">
                    Filter
                </button>

                @if(request()->hasAny(['search', 'type', 'status']))
                    <a href="{{ route('admin.coupons.index') }}" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs rounded-2xl transition flex items-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Coupons Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <table class="w-full text-xs text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-black text-[10px]">
                <tr>
                    <th class="py-4 px-6">Coupon Code</th>
                    <th class="py-4 px-4">Type & Benefit</th>
                    <th class="py-4 px-4">Targeting / Conditions</th>
                    <th class="py-4 px-4 text-center">Usage / Limits</th>
                    <th class="py-4 px-4">Validity Window</th>
                    <th class="py-4 px-4">Status</th>
                    <th class="py-4 px-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($coupons as $c)
                    <tr class="hover:bg-slate-50/80 transition">
                        <!-- Code -->
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-2">
                                <span class="font-mono font-black text-slate-900 text-sm tracking-wider bg-slate-100 px-2.5 py-1 rounded-lg border border-slate-200">
                                    {{ $c->code }}
                                </span>
                            </div>
                            @if($c->description)
                                <div class="text-[11px] text-slate-400 mt-1 max-w-[200px] truncate" title="{{ $c->description }}">
                                    {{ $c->description }}
                                </div>
                            @endif
                        </td>

                        <!-- Type & Benefit -->
                        <td class="py-4 px-4">
                            @if($c->type === 'percentage')
                                <div class="font-black text-emerald-600 text-sm">{{ (float)$c->value }}% OFF</div>
                                @if($c->max_discount)
                                    <div class="text-[10px] text-slate-400">Max: ৳{{ number_format($c->max_discount, 2) }}</div>
                                @endif
                            @elseif($c->type === 'fixed')
                                <div class="font-black text-electric-600 text-sm">৳{{ number_format($c->value, 2) }} FLAT</div>
                            @elseif($c->type === 'free_shipping')
                                <div class="font-black text-indigo-600 flex items-center gap-1">
                                    <i data-lucide="truck" class="w-3.5 h-3.5"></i>
                                    <span>FREE SHIPPING</span>
                                </div>
                            @elseif($c->type === 'buy_x_get_y')
                                <div class="font-black text-purple-600">
                                    Buy {{ $c->buy_x_qty }} Get {{ $c->get_y_qty }} Free
                                </div>
                                @if($c->getYProduct)
                                    <div class="text-[10px] text-slate-500 font-semibold truncate max-w-[150px]">
                                        Free: {{ $c->getYProduct->name }}
                                    </div>
                                @endif
                            @endif

                            @if($c->min_spend)
                                <div class="text-[10px] text-slate-500 font-medium mt-0.5">
                                    Min Order: ৳{{ number_format($c->min_spend, 2) }}
                                </div>
                            @endif
                        </td>

                        <!-- Targeting / Conditions -->
                        <td class="py-4 px-4 text-slate-600">
                            <div class="space-y-1">
                                @if($c->first_order_only)
                                    <span class="inline-block px-1.5 py-0.5 rounded bg-amber-50 text-amber-700 text-[10px] font-bold border border-amber-200">
                                        First Order Only
                                    </span>
                                @endif

                                @if($c->specificProduct)
                                    <div class="text-[11px] text-slate-800 font-bold truncate max-w-[180px]" title="{{ $c->specificProduct->name }}">
                                        Product: {{ $c->specificProduct->name }}
                                    </div>
                                @endif

                                @if($c->specificCategory)
                                    <div class="text-[11px] text-slate-700 font-medium">
                                        Category: <strong>{{ $c->specificCategory->name }}</strong>
                                    </div>
                                @endif

                                @if($c->specificBrand)
                                    <div class="text-[11px] text-slate-700 font-medium">
                                        Brand: <strong>{{ $c->specificBrand->name }}</strong>
                                    </div>
                                @endif

                                @if($c->specificUser)
                                    <div class="text-[11px] text-purple-700 font-bold">
                                        Customer: {{ $c->specificUser->name }}
                                    </div>
                                @endif

                                @if(!$c->first_order_only && !$c->specific_product_id && !$c->specific_category_id && !$c->specific_brand_id && !$c->specific_user_id)
                                    <span class="text-slate-400 italic text-[11px]">All Store Products</span>
                                @endif
                            </div>
                        </td>

                        <!-- Usage Limits -->
                        <td class="py-4 px-4 text-center">
                            <div class="font-bold text-slate-900">
                                {{ $c->used_count }} <span class="text-slate-400 font-normal">used</span>
                            </div>
                            <div class="text-[10px] text-slate-400">
                                Limit: {{ $c->usage_limit ? $c->usage_limit : 'Unlimited' }}
                            </div>
                            @if($c->per_customer_limit)
                                <div class="text-[10px] text-blue-600 font-bold">
                                    {{ $c->per_customer_limit }}/cust. max
                                </div>
                            @endif
                        </td>

                        <!-- Validity Window -->
                        <td class="py-4 px-4 text-slate-600">
                            @if($c->starts_at || $c->expires_at)
                                <div class="text-[11px]">
                                    {{ $c->starts_at ? $c->starts_at->format('M d, Y') : 'Immediate' }}
                                    <span class="text-slate-400">&rarr;</span>
                                    <span class="{{ $c->expires_at && $c->expires_at->isPast() ? 'text-rose-600 font-bold' : '' }}">
                                        {{ $c->expires_at ? $c->expires_at->format('M d, Y') : 'No Expiry' }}
                                    </span>
                                </div>
                            @else
                                <span class="text-slate-400 italic">No expiry date</span>
                            @endif
                        </td>

                        <!-- Status -->
                        <td class="py-4 px-4">
                            @php
                                $isExpired = $c->expires_at && $c->expires_at->isPast();
                            @endphp
                            @if(!$c->is_active)
                                <span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase bg-slate-100 text-slate-500 border border-slate-200">
                                    Disabled
                                </span>
                            @elseif($isExpired)
                                <span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase bg-rose-50 text-rose-700 border border-rose-200">
                                    Expired
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Active
                                </span>
                            @endif
                        </td>

                        <!-- Actions -->
                        <td class="py-4 px-6 text-right">
                            <div class="flex items-center justify-end gap-1.5">
                                <a href="{{ route('admin.coupons.edit', $c->id) }}" class="p-1.5 text-slate-400 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition" title="Edit Coupon">
                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                </a>

                                <form action="{{ route('admin.coupons.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Delete coupon \'{{ $c->code }}\'?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Delete Coupon">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-slate-400 font-bold">
                            No coupons or vouchers found. Click "Create Coupon" to launch your next promotion.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($coupons->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $coupons->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
