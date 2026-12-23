@extends('account.layout')

@section('title', 'My Coupons & Vouchers — Soket Plus')

@section('account_content')
<div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
    <div class="pb-3 border-b border-slate-100 flex items-center justify-between">
        <div>
            <h2 class="text-base font-black text-slate-900 tracking-tight">Available Coupons & Vouchers</h2>
            <p class="text-xs text-slate-500">Apply these promotional codes during checkout to save on your orders.</p>
        </div>
    </div>

    @if(isset($coupons) && $coupons->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach($coupons as $coupon)
                <div class="p-5 border-2 border-dashed border-electric-200 bg-linear-to-br from-electric-50/50 to-white rounded-2xl relative flex flex-col justify-between space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="font-mono font-black text-electric-700 text-lg tracking-widest bg-white px-3 py-1 rounded-xl border border-electric-200 shadow-2xs">
                            {{ $coupon->code }}
                        </span>
                        @if($coupon->type === 'free_shipping')
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase bg-indigo-100 text-indigo-700">Free Ship</span>
                        @elseif($coupon->type === 'buy_x_get_y')
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase bg-purple-100 text-purple-700">BOGO</span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase bg-emerald-100 text-emerald-700">Discount</span>
                        @endif
                    </div>

                    <div>
                        <div class="text-sm text-slate-900 font-extrabold">
                            @if($coupon->type === 'percentage')
                                {{ (float)$coupon->value }}% OFF
                            @elseif($coupon->type === 'fixed')
                                ৳{{ number_format($coupon->value, 2) }} FLAT DISCOUNT
                            @elseif($coupon->type === 'free_shipping')
                                100% FREE SHIPPING
                            @elseif($coupon->type === 'buy_x_get_y')
                                Buy {{ $coupon->buy_x_qty }} Get {{ $coupon->get_y_qty }} Free
                            @endif
                        </div>
                        @if($coupon->description)
                            <div class="text-[11px] text-slate-500 mt-0.5">{{ $coupon->description }}</div>
                        @endif
                    </div>

                    <div class="pt-2 border-t border-electric-100 text-[10px] text-slate-500 space-y-0.5">
                        @if($coupon->min_spend)
                            <div>Min. Order: <strong>৳{{ number_format($coupon->min_spend, 2) }}</strong></div>
                        @endif
                        @if($coupon->max_discount)
                            <div>Max. Discount: <strong>৳{{ number_format($coupon->max_discount, 2) }}</strong></div>
                        @endif
                        @if($coupon->expires_at)
                            <div>Valid until: <strong>{{ $coupon->expires_at->format('M d, Y') }}</strong></div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-12 text-xs text-slate-400 font-bold">
            No active coupons or vouchers available for your account at the moment.
        </div>
    @endif
</div>
@endsection
