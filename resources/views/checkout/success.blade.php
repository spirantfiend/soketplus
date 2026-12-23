@extends('layouts.app')

@section('title', 'Order Confirmed #' . $order->order_number . ' — Soket Plus')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    
    <!-- Success Banner -->
    <div class="bg-white rounded-3xl p-8 sm:p-10 border border-slate-200 shadow-sm text-center space-y-4">
        <div class="w-18 h-18 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto shadow-inner">
            <i data-lucide="check" class="w-10 h-10 stroke-[3]"></i>
        </div>

        <div class="space-y-1">
            <span class="text-xs font-black uppercase tracking-wider text-emerald-600">Order Successfully Placed</span>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Thank You For Your Electrical Order!</h1>
            <p class="text-xs text-slate-500 max-w-md mx-auto">
                We have received your order. Our logistics team will inspect, test, and prepare your parcel for dispatch.
            </p>
        </div>

        <!-- Order Reference Tag -->
        <div class="inline-flex items-center gap-3 bg-slate-100 px-5 py-2.5 rounded-2xl">
            <span class="text-xs text-slate-500 font-semibold">Order Reference:</span>
            <span class="text-base font-black font-mono text-electric-600 tracking-wider">{{ $order->order_number }}</span>
        </div>

        <!-- If bKash Mobile Transfer -->
        @if($order->payment_method === 'bkash_manual')
            <div class="p-5 bg-pink-50 border border-pink-200 rounded-2xl text-left text-xs space-y-2 text-[#E2136E] mt-6">
                <div class="font-bold flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-[#E2136E] text-white flex items-center justify-center font-black text-[10px]">b</span>
                    <span>bKash Payment Transfer Instructions</span>
                </div>
                <p class="text-[11px] text-slate-700 leading-relaxed">
                    Please make a payment of <strong class="text-slate-900">৳{{ number_format($order->grand_total, 2) }}</strong> to our official bKash Merchant Number: <strong class="text-pink-600 font-mono text-sm font-black">{{ \App\Models\Setting::get('payment_bkash_number', '01724211120') }}</strong>.
                </p>
                <div class="bg-white p-3.5 rounded-xl border border-pink-200 text-slate-700 text-[11px] space-y-1">
                    <div>1. Go to your bKash App & tap <strong>Make Payment</strong>.</div>
                    <div>2. Enter Merchant Number: <strong class="font-mono text-slate-900 font-bold">{{ \App\Models\Setting::get('payment_bkash_number', '01724211120') }}</strong> (Counter 1).</div>
                    <div>3. Enter Amount: <strong class="font-mono text-slate-900 font-bold">৳{{ number_format($order->grand_total, 2) }}</strong> and Reference: <strong class="font-mono text-pink-600 font-bold">{{ $order->order_number }}</strong>.</div>
                    <div>4. Send TrxID via SMS/WhatsApp to <strong class="font-mono">+880 1408-992449</strong> for instant order clearance.</div>
                </div>
            </div>
        @endif

        <!-- If Nagad Mobile Transfer -->
        @if($order->payment_method === 'nagad_manual')
            <div class="p-5 bg-orange-50 border border-orange-200 rounded-2xl text-left text-xs space-y-2 text-[#F7931E] mt-6">
                <div class="font-bold flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-[#F7931E] text-white flex items-center justify-center font-black text-[10px]">N</span>
                    <span>Nagad Payment Transfer Instructions</span>
                </div>
                <p class="text-[11px] text-slate-700 leading-relaxed">
                    Please send payment of <strong class="text-slate-900">৳{{ number_format($order->grand_total, 2) }}</strong> to our Nagad Number: <strong class="text-orange-600 font-mono text-sm font-black">{{ \App\Models\Setting::get('payment_nagad_number', '01408-992449') }}</strong> using reference <strong class="font-mono text-slate-900">{{ $order->order_number }}</strong>.
                </p>
            </div>
        @endif

        <!-- If Bank Transfer: Show Bank Deposit Info -->
        @if($order->payment_method === 'bank_transfer')
            <div class="p-5 bg-amber-50/80 border border-amber-200 rounded-2xl text-left text-xs space-y-2 text-amber-900 mt-6">
                <div class="font-bold flex items-center gap-2">
                    <i data-lucide="landmark" class="w-4 h-4 text-amber-600"></i>
                    <span>Direct Bank Wire Instructions</span>
                </div>
                <p class="text-[11px] text-amber-800">
                    Please transfer the total amount of <strong>৳{{ number_format($order->grand_total, 2) }}</strong> to the following corporate account and mention <strong>{{ $order->order_number }}</strong> in your payment reference:
                </p>
                <div class="bg-white p-3 rounded-xl border border-amber-200 font-mono text-[11px] whitespace-pre-line text-slate-800">
Bank: {{ \App\Models\Setting::get('payment_bank_name', 'IFIC') }}
Account Name: {{ \App\Models\Setting::get('payment_bank_account_name', 'Md. Abu Sayed Rana') }}
Account Number: {{ \App\Models\Setting::get('payment_bank_account_number', '0210323648811') }}
Branch: {{ \App\Models\Setting::get('payment_bank_branch', 'Garibe Newaz, Uttara') }}
Routing: {{ \App\Models\Setting::get('payment_bank_routing', '') }}
                </div>
            </div>
        @endif

        <!-- Order Summary Breakdown -->
        <div class="pt-6 border-t border-slate-100 text-left space-y-4">
            <h3 class="text-xs font-black uppercase tracking-wider text-slate-800">Order Items</h3>
            <div class="divide-y divide-slate-100 text-xs">
                @foreach($order->items as $item)
                    <div class="flex items-center justify-between py-2.5">
                        <div class="space-y-0.5">
                            <span class="font-bold text-slate-800">{{ $item->product_name }}</span>
                            @if($item->variant_name)
                                <div class="text-[10px] text-electric-600">{{ $item->variant_name }}</div>
                            @endif
                            <div class="text-[10px] text-slate-400">Qty: {{ $item->quantity }} × ৳{{ number_format($item->unit_price, 2) }}</div>
                        </div>
                        <span class="font-bold text-slate-900">৳{{ number_format($item->total_price, 2) }}</span>
                    </div>
                @endforeach
            </div>

            <div class="pt-3 border-t border-slate-100 flex justify-between items-baseline text-sm font-black text-slate-900">
                <span>Total Amount</span>
                <span class="text-xl text-electric-600">৳{{ number_format($order->grand_total, 2) }}</span>
            </div>
        </div>

        <!-- Action Links -->
        <div class="pt-6 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('orders.track') }}" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5">
                <i data-lucide="truck" class="w-4 h-4 text-flare-400"></i>
                <span>Track This Order</span>
            </a>
            <a href="{{ route('home') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition">
                <span>Back to Home</span>
            </a>
        </div>
    </div>

</div>
@endsection
