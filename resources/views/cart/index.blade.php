@extends('layouts.app')

@section('title', 'Shopping Basket — Soket Plus')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    
    <!-- Breadcrumb & Title -->
    <div>
        <nav class="flex text-xs text-slate-500 items-center gap-2 mb-2">
            <a href="{{ route('home') }}" class="hover:text-electric-600">Home</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <span class="font-bold text-slate-800">Shopping Basket</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Your Electrical Order Basket</h1>
    </div>

    @if($cart->items->isEmpty())
        <div class="bg-white rounded-3xl p-12 text-center border border-slate-200 space-y-4 max-w-xl mx-auto">
            <div class="w-20 h-20 rounded-full bg-slate-100 flex items-center justify-center mx-auto text-slate-400">
                <i data-lucide="shopping-cart" class="w-10 h-10"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-800">Your basket is completely empty</h3>
            <p class="text-xs text-slate-500">Explore our catalog of certified switches, sockets, holders, extension strips, and LED lighting.</p>
            <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-electric-600 hover:bg-electric-700 text-white text-xs font-bold transition">
                <span>Start Shopping</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left 8 Cols: Cart Items Table -->
            <div class="lg:col-span-8 bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
                
                <!-- Free Shipping Progress Tracker -->
                <div class="p-4 bg-electric-50/50 border-b border-electric-100">
                    <div class="flex justify-between text-xs font-semibold mb-1.5">
                        <span class="text-electric-900">
                            @if($cart->subtotal >= 5000)
                                🎉 Congratulations! Your order qualifies for <strong>FREE Site Delivery</strong>.
                            @else
                                Add <strong>৳{{ number_format(5000 - $cart->subtotal, 2) }}</strong> more to unlock <strong>FREE Delivery</strong>.
                            @endif
                        </span>
                        <span class="text-electric-700 font-bold">
                            {{ min(100, round(($cart->subtotal / 5000) * 100)) }}%
                        </span>
                    </div>
                    <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                        <div class="bg-electric-600 h-2 rounded-full transition-all duration-500" style="width: {{ min(100, ($cart->subtotal / 5000) * 100) }}%"></div>
                    </div>
                </div>

                <div class="divide-y divide-slate-100 p-6 space-y-4">
                    @foreach($cart->items as $item)
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-4 first:pt-0">
                            <div class="flex items-center gap-4">
                                <img loading="lazy" src="{{ $item->product->primaryImage ? asset($item->product->primaryImage->image_path) : asset('images/products/switch.svg') }}" 
                                    alt="{{ $item->product->name }}" 
                                    class="w-18 h-18 object-contain rounded-2xl bg-slate-50 border border-slate-200 p-2 flex-shrink-0"
                                >
                                <div class="space-y-1">
                                    <a href="{{ route('shop.show', $item->product->slug) }}" class="text-xs sm:text-sm font-bold text-slate-900 hover:text-electric-600 transition line-clamp-2">
                                        {{ $item->product->name }}
                                    </a>
                                    @if($item->variant)
                                        <div class="text-xs font-semibold text-electric-600">
                                            Variant: {{ $item->variant->name }}
                                        </div>
                                    @endif
                                    <div class="text-xs text-slate-400">
                                        Unit Price: <strong>৳{{ number_format($item->price, 2) }}</strong>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between sm:justify-end gap-6">
                                <!-- Stepper -->
                                <div class="flex items-center border border-slate-300 rounded-xl bg-slate-50 overflow-hidden">
                                    <button 
                                        type="button" 
                                        class="px-3 py-1.5 text-xs text-slate-600 hover:bg-slate-200 font-bold"
                                        onclick="updateCartItemPage({{ $item->id }}, {{ $item->quantity - 1 }})"
                                    >-</button>
                                    <span class="px-3 py-1.5 text-xs font-bold text-slate-800">{{ $item->quantity }}</span>
                                    <button 
                                        type="button" 
                                        class="px-3 py-1.5 text-xs text-slate-600 hover:bg-slate-200 font-bold"
                                        onclick="updateCartItemPage({{ $item->id }}, {{ $item->quantity + 1 }})"
                                    >+</button>
                                </div>

                                <!-- Subtotal -->
                                <div class="text-right min-w-[80px]">
                                    <div class="text-sm font-black text-slate-900">
                                        ৳{{ number_format($item->subtotal, 2) }}
                                    </div>
                                </div>

                                <!-- Remove -->
                                <a href="{{ route('cart.remove', $item->id) }}" class="p-2 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition" title="Remove Item">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Bottom Cart Table Actions -->
                <div class="p-6 bg-slate-50 border-t border-slate-100 flex flex-col sm:flex-row justify-between items-center gap-4">
                    <a href="{{ route('shop.index') }}" class="text-xs font-bold text-slate-600 hover:text-electric-600 flex items-center gap-1.5 transition">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i>
                        <span>Continue Shopping</span>
                    </a>
                </div>

            </div>

            <!-- Right 4 Cols: Order Summary & Coupon -->
            <div class="lg:col-span-4 space-y-6">
                
                <!-- Promo Coupon Form -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200 space-y-3 shadow-xs">
                    <h3 class="text-xs font-black uppercase tracking-wider text-slate-800">Promotional Coupon</h3>
                    
                    @if($cart->coupon_code)
                        <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center justify-between text-xs">
                            <div>
                                <span class="font-bold text-emerald-800">{{ $cart->coupon_code }}</span>
                                <span class="text-emerald-600 ml-1">(-৳{{ number_format($cart->discount_amount, 2) }})</span>
                            </div>
                            <a href="{{ route('cart.coupon.remove') }}" class="text-rose-600 hover:underline font-bold text-[11px]">Remove</a>
                        </div>
                    @else
                        <form action="{{ route('cart.coupon') }}" method="POST" class="flex gap-2">
                            @csrf
                            <input 
                                type="text" 
                                name="code" 
                                required 
                                placeholder="Enter code (e.g. SOKETPLUS10)"
                                class="w-full text-xs p-2.5 uppercase font-bold tracking-wider border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500 focus:border-electric-500"
                            >
                            <button type="submit" class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition">
                                Apply
                            </button>
                        </form>
                    @endif
                </div>

                <!-- Order Breakdown Box -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200 space-y-4 shadow-xs">
                    <h3 class="text-sm font-black tracking-tight text-slate-900 pb-3 border-b border-slate-100">Order Summary</h3>

                    <div class="space-y-2 text-xs">
                        <div class="flex justify-between text-slate-600">
                            <span>Subtotal</span>
                            <span class="font-bold text-slate-800">৳{{ number_format($cart->subtotal, 2) }}</span>
                        </div>

                        @if($cart->discount_amount > 0)
                            <div class="flex justify-between text-emerald-600 font-bold">
                                <span>Coupon Discount</span>
                                <span>-৳{{ number_format($cart->discount_amount, 2) }}</span>
                            </div>
                        @endif

                        <div class="flex justify-between text-slate-600">
                            <span>Tax (VAT)</span>
                            <span class="font-bold text-slate-800">৳{{ number_format($cart->tax_amount, 2) }}</span>
                        </div>

                        <div class="flex justify-between text-slate-600">
                            <span>Standard Delivery</span>
                            <span class="font-bold text-slate-800">
                                @if($cart->delivery_charge == 0)
                                    <span class="text-emerald-600 uppercase font-black">Free</span>
                                @else
                                    ৳{{ number_format($cart->delivery_charge, 2) }}
                                @endif
                            </span>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex justify-between items-baseline text-sm font-black text-slate-900">
                            <span>Total Payable</span>
                            <span class="text-xl text-electric-600">
                                ৳{{ number_format($cart->total, 2) }}
                            </span>
                        </div>
                    </div>

                    <div class="pt-2">
                        <a href="{{ route('checkout.index') }}" class="w-full py-3.5 px-6 bg-flare-600 hover:bg-flare-700 text-white rounded-2xl font-bold text-xs uppercase tracking-wider transition flex items-center justify-center gap-2 shadow-lg shadow-flare-600/30">
                            <span>Proceed to Secure Checkout</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                    
                    @php
                        $waNum = \App\Models\Setting::get('whatsapp_number', env('WHATSAPP_NUMBER'));
                        if ($waNum) {
                            $waNum = preg_replace('/[^0-9]/', '', $waNum);
                            $waCartMsg = urlencode("Hi Soket Plus,\nI need help with my cart.\nSubtotal: ৳".number_format($cart->subtotal, 2));
                        }
                    @endphp
                    @if($waNum)
                    <div class="pt-1">
                        <a href="https://wa.me/{{ $waNum }}?text={{ $waCartMsg }}" target="_blank" rel="noopener noreferrer" class="w-full py-3 px-6 bg-[#25D366]/10 text-[#25D366] hover:bg-[#25D366] hover:text-white rounded-2xl border border-[#25D366]/20 font-bold text-xs uppercase tracking-wider transition flex items-center justify-center gap-2">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            <span>Cart Support</span>
                        </a>
                    </div>
                    @endif
                </div>

            </div>

        </div>
    @endif

</div>

<script>
    async function updateCartItemPage(itemId, newQty) {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        try {
            const res = await fetch('/api/cart/update', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ item_id: itemId, quantity: newQty }),
            });
            const data = await res.json();
            if (data.success) {
                window.location.reload();
            }
        } catch(e) {
            console.error(e);
        }
    }
</script>
@endsection
