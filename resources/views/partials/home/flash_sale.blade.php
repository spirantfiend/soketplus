@if(isset($section) && !$section->is_active)
    @php return; @endphp
@endif

<!-- Section 05 — Flash Sale with Countdown & Stock Urgency Indicator -->
    @if($flashDeals->isNotEmpty())
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 rounded-3xl p-6 sm:p-8 text-white relative overflow-hidden border border-slate-700">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-6 border-b border-slate-700/80 mb-6">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-flare-600 text-white flex items-center justify-center shadow-lg shadow-flare-600/40">
                            <i data-lucide="zap" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <div class="text-[11px] font-bold uppercase tracking-wider text-flare-400">Featured Price Specials</div>
                            <h2 class="text-2xl font-black tracking-tight">Flash Sale & Contractor Deals</h2>
                        </div>
                    </div>

                    <!-- Countdown Timer -->
                    <div class="flex items-center gap-2 text-xs font-mono" x-data="{
                        hours: 14,
                        minutes: 42,
                        seconds: 35,
                        init() {
                            setInterval(() => {
                                if (this.seconds > 0) this.seconds--;
                                else { this.seconds = 59; this.minutes--; }
                            }, 1000);
                        }
                    }">
                        <span class="text-slate-400 text-xs font-sans mr-2">Deals Expire In:</span>
                        <div class="px-2.5 py-1.5 bg-slate-800 border border-slate-700 rounded-lg text-center font-bold">
                            <span x-text="String(hours).padStart(2, '0')"></span><span class="text-[9px] text-slate-400 block font-sans">HRS</span>
                        </div>
                        <span class="text-flare-500 font-bold">:</span>
                        <div class="px-2.5 py-1.5 bg-slate-800 border border-slate-700 rounded-lg text-center font-bold">
                            <span x-text="String(minutes).padStart(2, '0')"></span><span class="text-[9px] text-slate-400 block font-sans">MIN</span>
                        </div>
                        <span class="text-flare-500 font-bold">:</span>
                        <div class="px-2.5 py-1.5 bg-slate-800 border border-slate-700 rounded-lg text-center font-bold text-flare-400">
                            <span x-text="String(seconds).padStart(2, '0')"></span><span class="text-[9px] text-slate-400 block font-sans">SEC</span>
                        </div>
                    </div>
                </div>

                <!-- Stock Urgency Indicator Bar -->
                <div class="mb-6 p-3.5 rounded-2xl bg-flare-950/70 border border-flare-600/40 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
                    <div class="flex items-center gap-2 text-flare-300 font-semibold text-center sm:text-left">
                        <span class="w-2.5 h-2.5 rounded-full bg-flare-500 animate-pulse flex-shrink-0"></span>
                        <span>🔥 <strong>Flash Stock Alert:</strong> High contractor demand — limited factory stock at these promotional prices!</span>
                    </div>
                    <a href="{{ route('shop.deals') }}" class="px-4 py-1.5 bg-flare-600 hover:bg-flare-700 text-white font-bold text-xs rounded-full transition shadow-xs flex-shrink-0">
                        View All Flash Deals &rarr;
                    </a>
                </div>

                <!-- Flash Deals Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($flashDeals as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
