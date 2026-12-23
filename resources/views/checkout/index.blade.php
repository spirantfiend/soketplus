@extends('layouts.app')

@section('title', 'Secure Checkout — Soket Plus')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8" x-data="{
    step: 1,
    // Step 1
    name: '{{ old('customer_name', $user?->name) }}',
    phone: '{{ old('customer_phone') }}',
    email: '{{ old('customer_email', $user?->email) }}',
    // Step 2
    division: '{{ old('state_zone') }}',
    district: '{{ old('city', 'Dhaka') }}',
    upazila: '{{ old('upazila') }}',
    area: '{{ old('area') }}',
    address: '{{ old('address_line1') }}',
    postcode: '{{ old('postal_code') }}',
    // Step 3
    shippingMethod: '{{ $shippingMethods->first()?->code ?? "dhaka_standard" }}',
    shippingCosts: {{ json_encode($shippingMethods->mapWithKeys(fn($m) => [$m->code => $m->calculateCost((float)$cart->subtotal)])) }},
    // Step 4
    paymentMethod: 'cod',
    // Order totals
    subtotal: {{ (float) $cart->subtotal }},
    discount: {{ (float) $cart->discount_amount }},
    taxAmount: {{ (float) $cart->tax_amount }},
    get shippingCost() {
        return this.shippingCosts[this.shippingMethod] !== undefined ? this.shippingCosts[this.shippingMethod] : 60;
    },
    get grandTotal() {
        return Math.max(0, (this.subtotal - this.discount) + this.shippingCost + this.taxAmount);
    },
    nextStep(current) {
        // Simple frontend validation before proceeding
        if(current === 1) {
            const phoneRegex = /^(?:\+?880|0)?1[3-9]\d{8}$/;
            if(!this.name || !this.phone || !this.email) return Alpine.store('toast').show('Please fill all required fields in Step 1', 'error');
            if(!phoneRegex.test(this.phone)) return Alpine.store('toast').show('Please enter a valid Bangladeshi phone number', 'error');
            this.step = 2;
        } else if(current === 2) {
            if(!this.division || !this.district || !this.upazila || !this.address) return Alpine.store('toast').show('Please fill Division, District, Upazila and Address', 'error');
            this.step = 3;
        } else if(current === 3) {
            this.step = 4;
        } else if(current === 4) {
            this.step = 5;
        }
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}">

    <div class="text-center pb-4">
        <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Checkout</h1>
        <p class="text-xs text-slate-500 mt-1">Complete your order in a few simple steps</p>
    </div>

    <!-- Progress Bar -->
    <div class="mb-8">
        <div class="flex items-center justify-between relative z-10">
            <template x-for="i in 5" :key="i">
                <div class="flex flex-col items-center gap-2 relative z-10">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs transition-colors duration-300"
                        :class="step >= i ? 'bg-electric-600 text-white shadow-md shadow-electric-600/30' : 'bg-slate-200 text-slate-400'">
                        <span x-text="i"></span>
                    </div>
                    <span class="text-[9px] font-bold uppercase tracking-wider hidden sm:block"
                        :class="step >= i ? 'text-electric-700' : 'text-slate-400'">
                        <span x-show="i===1">Account</span>
                        <span x-show="i===2">Shipping</span>
                        <span x-show="i===3">Delivery</span>
                        <span x-show="i===4">Payment</span>
                        <span x-show="i===5">Review</span>
                    </span>
                </div>
            </template>
            <!-- Line behind steps -->
            <div class="absolute top-4 left-4 right-4 h-0.5 bg-slate-200 -z-10 rounded-full"></div>
            <div class="absolute top-4 left-4 h-0.5 bg-electric-600 -z-10 rounded-full transition-all duration-300" :style="`width: ${(step-1) * 25}%`"></div>
        </div>
    </div>

    <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form">
        @csrf
        
        <!-- STEP 1: Customer Information -->
        <div x-show="step === 1" x-transition.opacity.duration.300ms class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
            <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                <i data-lucide="user" class="w-5 h-5 text-electric-600"></i>
                <h2 class="text-lg font-black text-slate-900">Step 1: Customer Information</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Full Name *</label>
                    <input type="text" name="customer_name" x-model="name" required class="w-full text-sm p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-electric-500 focus:ring-2 focus:ring-electric-100 transition" placeholder="John Doe">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Phone Number *</label>
                    <input type="tel" name="customer_phone" x-model="phone" required class="w-full text-sm p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-electric-500 focus:ring-2 focus:ring-electric-100 transition" placeholder="01XXXXXXXXX">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Address *</label>
                    <input type="email" name="customer_email" x-model="email" required class="w-full text-sm p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-electric-500 focus:ring-2 focus:ring-electric-100 transition" placeholder="john@example.com">
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="button" @click="nextStep(1)" class="px-8 py-3.5 bg-electric-600 hover:bg-electric-700 text-white rounded-xl font-bold text-sm shadow-md flex items-center gap-2 transition">
                    Continue to Shipping <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </div>
        </div>

        <!-- STEP 2: Shipping Address -->
        <div x-show="step === 2" x-transition.opacity.duration.300ms style="display: none;" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div class="flex items-center gap-3">
                    <i data-lucide="map-pin" class="w-5 h-5 text-electric-600"></i>
                    <h2 class="text-lg font-black text-slate-900">Step 2: Shipping Address</h2>
                </div>
                <button type="button" @click="step = 1" class="text-xs font-bold text-slate-500 hover:text-electric-600">Back</button>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Division *</label>
                    <select name="state_zone" x-model="division" required class="w-full text-sm p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-electric-500 focus:ring-2 focus:ring-electric-100 transition">
                        <option value="">Select Division</option>
                        <option value="Dhaka">Dhaka</option>
                        <option value="Chittagong">Chittagong</option>
                        <option value="Rajshahi">Rajshahi</option>
                        <option value="Khulna">Khulna</option>
                        <option value="Barishal">Barishal</option>
                        <option value="Sylhet">Sylhet</option>
                        <option value="Rangpur">Rangpur</option>
                        <option value="Mymensingh">Mymensingh</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">District *</label>
                    <input type="text" name="city" x-model="district" required class="w-full text-sm p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-electric-500 focus:ring-2 focus:ring-electric-100 transition" placeholder="e.g. Dhaka">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Upazila/Thana *</label>
                    <input type="text" name="upazila" x-model="upazila" required class="w-full text-sm p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-electric-500 focus:ring-2 focus:ring-electric-100 transition" placeholder="e.g. Uttara / Dhanmondi">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Area</label>
                    <input type="text" name="area" x-model="area" class="w-full text-sm p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-electric-500 focus:ring-2 focus:ring-electric-100 transition" placeholder="e.g. Sector 7">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Postcode</label>
                    <input type="text" name="postal_code" x-model="postcode" class="w-full text-sm p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-electric-500 focus:ring-2 focus:ring-electric-100 transition" placeholder="1230">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Detailed Address (House, Road, Block) *</label>
                    <input type="text" name="address_line1" x-model="address" required class="w-full text-sm p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-electric-500 focus:ring-2 focus:ring-electric-100 transition" placeholder="House 12, Road 4">
                </div>
            </div>

            <div class="flex justify-end pt-4 border-t border-slate-100 mt-6">
                <button type="button" @click="nextStep(2)" class="px-8 py-3.5 bg-electric-600 hover:bg-electric-700 text-white rounded-xl font-bold text-sm shadow-md flex items-center gap-2 transition">
                    Continue to Delivery <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </div>
        </div>

        <!-- STEP 3: Delivery Method -->
        <div x-show="step === 3" x-transition.opacity.duration.300ms style="display: none;" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div class="flex items-center gap-3">
                    <i data-lucide="truck" class="w-5 h-5 text-electric-600"></i>
                    <h2 class="text-lg font-black text-slate-900">Step 3: Delivery Method</h2>
                </div>
                <button type="button" @click="step = 2" class="text-xs font-bold text-slate-500 hover:text-electric-600">Back</button>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach($shippingMethods as $sm)
                    <label class="border-2 rounded-2xl p-4 sm:p-5 cursor-pointer transition-all flex items-start gap-4 relative overflow-hidden" 
                           :class="shippingMethod === '{{ $sm->code }}' ? 'border-electric-600 bg-electric-50/30' : 'border-slate-200 bg-white hover:border-slate-300'">
                        <input type="radio" name="shipping_method" value="{{ $sm->code }}" x-model="shippingMethod" class="mt-1 text-electric-600 w-4 h-4">
                        <div class="flex-1">
                            <div class="font-bold text-sm text-slate-900">{{ $sm->name }}</div>
                            <div class="text-xs text-slate-500 mt-1">{{ $sm->estimated_delivery }}</div>
                            <div class="text-[11px] text-slate-400 mt-0.5">{{ $sm->description }}</div>
                            <div class="mt-3 inline-block px-3 py-1 rounded-lg font-black text-xs" 
                                 :class="shippingCosts['{{ $sm->code }}'] === 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-800'">
                                <span x-text="shippingCosts['{{ $sm->code }}'] === 0 ? 'FREE' : '৳' + shippingCosts['{{ $sm->code }}']"></span>
                            </div>
                        </div>
                        <div x-show="shippingMethod === '{{ $sm->code }}'" class="absolute top-0 right-0 w-12 h-12 bg-electric-600 flex items-start justify-end p-2 text-white" style="clip-path: polygon(100% 0, 0 0, 100% 100%);">
                            <i data-lucide="check" class="w-4 h-4 ml-2 mb-2"></i>
                        </div>
                    </label>
                @endforeach
            </div>

            <div class="flex justify-end pt-4 border-t border-slate-100 mt-6">
                <button type="button" @click="nextStep(3)" class="px-8 py-3.5 bg-electric-600 hover:bg-electric-700 text-white rounded-xl font-bold text-sm shadow-md flex items-center gap-2 transition">
                    Continue to Payment <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </div>
        </div>

        <!-- STEP 4: Payment -->
        <div x-show="step === 4" x-transition.opacity.duration.300ms style="display: none;" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div class="flex items-center gap-3">
                    <i data-lucide="credit-card" class="w-5 h-5 text-electric-600"></i>
                    <h2 class="text-lg font-black text-slate-900">Step 4: Payment Method</h2>
                </div>
                <button type="button" @click="step = 3" class="text-xs font-bold text-slate-500 hover:text-electric-600">Back</button>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- COD -->
                <label class="border-2 rounded-2xl p-4 cursor-pointer transition flex items-center gap-4" :class="paymentMethod === 'cod' ? 'border-electric-600 bg-electric-50/50' : 'border-slate-200 bg-white hover:border-slate-300'">
                    <input type="radio" name="payment_method" value="cod" x-model="paymentMethod" class="text-electric-600 w-4 h-4">
                    <div>
                        <div class="font-bold text-sm text-slate-900">Cash on Delivery</div>
                        <div class="text-xs text-slate-500">Pay when you receive the products</div>
                    </div>
                </label>

                <!-- bKash -->
                <label class="border-2 rounded-2xl p-4 cursor-pointer transition flex items-center gap-4" :class="paymentMethod === 'bkash_manual' ? 'border-[#E2136E] bg-pink-50/30' : 'border-slate-200 bg-white hover:border-slate-300'">
                    <input type="radio" name="payment_method" value="bkash_manual" x-model="paymentMethod" class="text-[#E2136E] w-4 h-4">
                    <div>
                        <div class="font-bold text-sm text-slate-900 flex items-center gap-2">bKash <span class="text-[9px] px-1.5 py-0.5 rounded bg-[#E2136E] text-white">Online</span></div>
                        <div class="text-xs text-slate-500">Send to 01724211120</div>
                    </div>
                </label>

                <!-- Nagad -->
                <label class="border-2 rounded-2xl p-4 cursor-pointer transition flex items-center gap-4" :class="paymentMethod === 'nagad_manual' ? 'border-[#F7931E] bg-orange-50/30' : 'border-slate-200 bg-white hover:border-slate-300'">
                    <input type="radio" name="payment_method" value="nagad_manual" x-model="paymentMethod" class="text-[#F7931E] w-4 h-4">
                    <div>
                        <div class="font-bold text-sm text-slate-900 flex items-center gap-2">Nagad <span class="text-[9px] px-1.5 py-0.5 rounded bg-[#F7931E] text-white">Online</span></div>
                        <div class="text-xs text-slate-500">Send to 01724211120</div>
                    </div>
                </label>

                <!-- Card / SSLCommerz (Generic Online Payment) -->
                <label class="border-2 rounded-2xl p-4 cursor-pointer transition flex items-center gap-4" :class="paymentMethod === 'online_payment' ? 'border-electric-600 bg-electric-50/50' : 'border-slate-200 bg-white hover:border-slate-300'">
                    <!-- We'll map 'online_payment' to 'bank_transfer' in backend for now or modify controller -->
                    <input type="radio" name="payment_method" value="bank_transfer" x-model="paymentMethod" class="text-electric-600 w-4 h-4">
                    <div>
                        <div class="font-bold text-sm text-slate-900">Card / Online Payment</div>
                        <div class="text-xs text-slate-500">Visa, MasterCard, Amex via Gateway</div>
                    </div>
                </label>

                <!-- Bank Transfer -->
                <label class="border-2 rounded-2xl p-4 cursor-pointer transition flex items-center gap-4" :class="paymentMethod === 'bank_transfer' ? 'border-electric-600 bg-electric-50/50' : 'border-slate-200 bg-white hover:border-slate-300'">
                    <input type="radio" name="payment_method" value="bank_transfer" x-model="paymentMethod" class="text-electric-600 w-4 h-4">
                    <div>
                        <div class="font-bold text-sm text-slate-900">Bank Transfer</div>
                        <div class="text-xs text-slate-500">IFIC Bank - Garibe Newaz Branch</div>
                    </div>
                </label>
            </div>

            <div class="flex justify-end pt-4 border-t border-slate-100 mt-6">
                <button type="button" @click="nextStep(4)" class="px-8 py-3.5 bg-electric-600 hover:bg-electric-700 text-white rounded-xl font-bold text-sm shadow-md flex items-center gap-2 transition">
                    Review Order <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </div>
        </div>

        <!-- STEP 5 & 6: Order Review & Place Order -->
        <div x-show="step === 5" x-transition.opacity.duration.300ms style="display: none;" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-7 space-y-6">
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-4">
                        <div class="flex items-center gap-3">
                            <i data-lucide="clipboard-list" class="w-5 h-5 text-electric-600"></i>
                            <h2 class="text-lg font-black text-slate-900">Step 5: Order Review</h2>
                        </div>
                        <button type="button" @click="step = 4" class="text-xs font-bold text-slate-500 hover:text-electric-600">Back</button>
                    </div>

                    <div class="space-y-4">
                        <h3 class="text-xs font-bold text-slate-500 uppercase tracking-wider">Items</h3>
                        <div class="divide-y divide-slate-100 border border-slate-100 rounded-xl overflow-hidden">
                            @foreach($cart->items as $item)
                                <div class="p-3 flex items-center gap-4 bg-slate-50/50">
                                    <div class="w-12 h-12 rounded-lg bg-white border border-slate-200 p-1 flex items-center justify-center">
                                        <img loading="lazy" src="{{ $item->product->primaryImage ? asset($item->product->primaryImage->image_path) : asset('images/products/switch.svg') }}" class="w-full h-full object-contain">
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="text-xs font-bold text-slate-900 truncate">{{ $item->product->name }}</div>
                                        <div class="text-[10px] text-slate-500">Qty: {{ $item->quantity }} &times; ৳{{ number_format($item->price, 2) }}</div>
                                    </div>
                                    <div class="text-sm font-black text-electric-600">
                                        ৳{{ number_format($item->price * $item->quantity, 2) }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-6 grid grid-cols-2 gap-6 bg-slate-50 rounded-2xl p-4 border border-slate-100">
                        <div>
                            <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Shipping To</h3>
                            <div class="text-xs text-slate-700 font-semibold" x-text="name"></div>
                            <div class="text-xs text-slate-600 mt-1" x-text="address + ', ' + area"></div>
                            <div class="text-xs text-slate-600" x-text="district + ', ' + division + ' ' + postcode"></div>
                            <div class="text-xs text-slate-600 mt-1" x-text="phone"></div>
                            <button type="button" @click="step = 2" class="text-[10px] text-electric-600 font-bold hover:underline mt-2">Edit Address</button>
                        </div>
                        <div>
                            <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Payment & Delivery</h3>
                            <div class="text-xs font-bold text-slate-700 uppercase" x-text="paymentMethod.replace('_manual', '').replace('_', ' ')"></div>
                            <div class="text-xs text-slate-600 mt-1" x-text="shippingMethod.replace('_', ' ').toUpperCase()"></div>
                            <button type="button" @click="step = 4" class="text-[10px] text-electric-600 font-bold hover:underline mt-2">Edit Methods</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5 space-y-6">
                <!-- Order Summary Totals -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs sticky top-24">
                    <h2 class="text-base font-black text-slate-900 mb-6">Payment Summary</h2>
                    
                    <div class="space-y-4 text-sm">
                        <div class="flex justify-between items-center text-slate-600">
                            <span>Subtotal</span>
                            <span class="font-semibold">৳<span x-text="subtotal.toFixed(2)"></span></span>
                        </div>
                        
                        <div x-show="discount > 0" class="flex justify-between items-center text-emerald-600">
                            <span>Discount</span>
                            <span class="font-bold">- ৳<span x-text="discount.toFixed(2)"></span></span>
                        </div>

                        <div class="flex justify-between items-center text-slate-600">
                            <span>Shipping</span>
                            <span class="font-semibold text-slate-900" x-text="shippingCost === 0 ? 'FREE' : '৳' + shippingCost.toFixed(2)"></span>
                        </div>

                        <div class="flex justify-between items-center text-slate-600">
                            <span>Estimated Tax (15%)</span>
                            <span class="font-semibold">৳<span x-text="taxAmount.toFixed(2)"></span></span>
                        </div>
                        
                        <div class="border-t border-slate-200 pt-4 mt-4 flex justify-between items-center">
                            <span class="text-base font-black text-slate-900">Grand Total</span>
                            <span class="text-2xl font-black text-electric-600">৳<span x-text="grandTotal.toFixed(2)"></span></span>
                        </div>
                    </div>

                    <!-- Step 6: Place Order -->
                    <div class="mt-8 space-y-4">
                        <button type="submit" class="w-full py-4 bg-flare-600 hover:bg-flare-700 text-white rounded-2xl font-black text-sm uppercase tracking-wider transition shadow-lg shadow-flare-600/20 flex items-center justify-center gap-2 relative overflow-hidden group">
                            <span class="relative z-10 flex items-center gap-2">Step 6: Confirm & Place Order <i data-lucide="check-circle" class="w-5 h-5"></i></span>
                            <div class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-300"></div>
                        </button>
                        
                        <div class="text-center">
                            <div class="inline-flex items-center gap-1.5 text-[10px] font-bold text-slate-400 justify-center">
                                <i data-lucide="lock" class="w-3.5 h-3.5"></i>
                                <span>256-BIT SECURE SSL CHECKOUT</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </form>
</div>
@endsection
