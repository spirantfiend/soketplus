@extends('layouts.app')

@section('title', 'Special Electrical Deals & Flash Sales — Soket Plus')
@section('meta_description', 'Limited-time discounts on authentic Soket Plus Spirit Piano switches, Harmony Modular gang plates, holders, and emergency LED lighting.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    
    <!-- Deals Header Banner with Live Countdown -->
    <div 
        class="bg-gradient-to-r from-slate-900 via-flare-950 to-slate-900 rounded-3xl p-8 sm:p-12 text-white border border-flare-900 relative overflow-hidden shadow-xl"
        x-data="{
            timeLeft: 'Limited Time Deal',
            targetTime: new Date(Date.now() + 72 * 3600 * 1000),
            hours: '48',
            minutes: '00',
            seconds: '00',
            init() {
                setInterval(() => {
                    const diff = this.targetTime - new Date();
                    if (diff > 0) {
                        this.hours = String(Math.floor((diff / (1000 * 60 * 60)))).padStart(2, '0');
                        this.minutes = String(Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60))).padStart(2, '0');
                        this.seconds = String(Math.floor((diff % (1000 * 60)) / 1000)).padStart(2, '0');
                    }
                }, 1000);
            }
        }"
    >
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 relative z-10">
            <div class="max-w-2xl space-y-3">
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-flare-600 text-white text-[10px] font-black tracking-wider uppercase shadow-md animate-pulse">
                    <i data-lucide="zap" class="w-3.5 h-3.5 fill-current"></i>
                    <span>DIRECT CONTRACTOR SAVINGS • LIMITED RUN</span>
                </div>
                <h1 class="text-3xl sm:text-5xl font-black tracking-tight">Contractor Flash Sales & Deals</h1>
                <p class="text-xs sm:text-sm text-slate-300">Take advantage of limited-time wholesale discounts on authentic Soket Plus Spirit Piano switches, Harmony Modular gang plates, and inverter emergency LED fixtures.</p>
            </div>

            <!-- Ticking Countdown Box -->
            <div class="bg-white/10 backdrop-blur-md border border-white/15 p-4 sm:p-6 rounded-2xl flex flex-col items-center gap-2 flex-shrink-0">
                <span class="text-[10px] font-black uppercase tracking-widest text-flare-400">Offer Closes In:</span>
                <div class="flex items-center gap-2 font-mono text-2xl sm:text-3xl font-black">
                    <div class="bg-slate-900/80 px-3 py-2 rounded-xl border border-white/10 text-white" x-text="hours">48</div>
                    <span class="text-flare-400">:</span>
                    <div class="bg-slate-900/80 px-3 py-2 rounded-xl border border-white/10 text-white" x-text="minutes">00</div>
                    <span class="text-flare-400">:</span>
                    <div class="bg-slate-900/80 px-3 py-2 rounded-xl border border-white/10 text-flare-400" x-text="seconds">00</div>
                </div>
                <div class="flex justify-between w-full text-[9px] uppercase font-bold text-slate-400 px-1">
                    <span>Hours</span>
                    <span>Mins</span>
                    <span>Secs</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Promotional Campaigns (Bundles, Free Shipping, Category Sales, etc.) -->
    @if(isset($activePromotions) && $activePromotions->isNotEmpty())
        <div class="space-y-4">
            <h2 class="text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
                <i data-lucide="sparkles" class="w-5 h-5 text-flare-500"></i>
                <span>Active Special Campaigns & Bundle Deals</span>
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($activePromotions as $promo)
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs flex flex-col justify-between hover:shadow-md transition group">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-1 rounded-xl text-[10px] font-black uppercase tracking-wider bg-flare-100 text-flare-800">
                                    {{ $promo->badge_text ?: strtoupper(str_replace('_', ' ', $promo->type)) }}
                                </span>
                                @if($promo->time_remaining)
                                    <span class="text-[10px] font-bold text-slate-400">⏳ {{ $promo->time_remaining }}</span>
                                @endif
                            </div>
                            <h3 class="font-black text-slate-900 text-base group-hover:text-electric-600 transition">
                                {{ $promo->title }}
                            </h3>
                            @if($promo->description)
                                <p class="text-xs text-slate-500 line-clamp-2">{{ $promo->description }}</p>
                            @endif

                            <div class="pt-2">
                                @if($promo->discount_type === 'percentage')
                                    <div class="text-xl font-black text-emerald-600">{{ (float)$promo->discount_value }}% DISCOUNT</div>
                                @elseif($promo->discount_type === 'fixed')
                                    <div class="text-xl font-black text-electric-600">৳{{ number_format($promo->discount_value, 2) }} OFF</div>
                                @elseif($promo->discount_type === 'bundle_price')
                                    <div class="text-xl font-black text-purple-700">৳{{ number_format($promo->bundle_price, 2) }} COMBO BUNDLE</div>
                                @elseif($promo->discount_type === 'free_shipping')
                                    <div class="text-xl font-black text-cyan-600">FREE SHIPPING ORDER</div>
                                @endif

                                @if($promo->min_order_amount)
                                    <div class="text-[10px] text-slate-400 font-medium">On orders over ৳{{ number_format($promo->min_order_amount, 2) }}</div>
                                @endif
                            </div>
                        </div>

                        <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-[11px] font-bold text-slate-600">
                                @if($promo->category)
                                    Category: {{ $promo->category->name }}
                                @elseif($promo->brand)
                                    Brand: {{ $promo->brand->name }}
                                @elseif($promo->products->count() > 0)
                                    {{ $promo->products->count() }} Products Included
                                @else
                                    Sitewide Store
                                @endif
                            </span>
                            <a href="{{ route('shop.index') }}" class="text-xs font-bold text-electric-600 hover:text-electric-700 flex items-center gap-1">
                                <span>Shop Now</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Deals Grid -->
    @if($products->isEmpty())
        <div class="bg-white rounded-3xl p-12 text-center border border-slate-200 space-y-4">
            <h3 class="text-base font-bold text-slate-800">Check back soon for new flash deals!</h3>
            <p class="text-xs text-slate-500">All current deals have concluded. Browse our standard catalog for competitive pricing.</p>
            <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-electric-600 text-white text-xs font-bold hover:bg-electric-700 transition">
                <span>Browse Shop</span>
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>

        <div class="pt-6">
            {{ $products->links() }}
        </div>
    @endif

</div>
@endsection
