@if(isset($section) && !$section->is_active)
    @php return; @endphp
@endif

<!-- Section 02 — Hero -->
    <section class="relative bg-slate-900 overflow-hidden text-white">
        <!-- Background Grid Pattern & Glows -->
        <div class="absolute inset-0 bg-grid-pattern opacity-15"></div>
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-electric-600/30 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-flare-600/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-20 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                
                <!-- Left Banner Content -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-slate-800/80 border border-slate-700 text-xs font-bold">
                        <span class="w-2 h-2 rounded-full bg-flare-500 animate-ping"></span>
                        <span class="text-flare-400">OFFICIAL 2026 PRICE LIST</span>
                        <span class="text-slate-400">•</span>
                        <span class="text-slate-300">Certified Factory Products</span>
                    </div>

                    <!-- Prominent Hero Headline per architecture -->
                    <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-tight">
                        Powering Possibilities.<br class="hidden sm:inline">
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 via-sky-300 to-white">Quality Electrical & Electronics</span> for Every Need.
                    </h1>

                    <p class="text-sm sm:text-base text-slate-300 max-w-xl leading-relaxed">
                        Explore genuine Soket Plus electrical fittings: Signature Spirit Piano series in Green & Grey, Harmony frameless modular gang switches, heavy multi-bit extension power strips, universal batten holders, and 4-hour rechargeable inverter emergency LED lighting.
                    </p>

                    <!-- Primary Hero CTAs [Shop Now] and [Explore Categories] -->
                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <a href="{{ route('shop.index') }}" class="px-6 py-3.5 bg-electric-600 hover:bg-electric-700 text-white rounded-full font-bold text-xs uppercase tracking-wider transition flex items-center gap-2 shadow-lg shadow-electric-600/30">
                            <span>Shop Now</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                        <a href="#categories" class="px-5 py-3.5 bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 rounded-full font-bold text-xs uppercase tracking-wider transition flex items-center gap-2">
                            <i data-lucide="layout-grid" class="w-4 h-4 text-electric-400"></i>
                            <span>Explore Categories</span>
                        </a>
                        <a href="{{ route('shop.category', 'spirit-piano-series') }}" class="hidden sm:flex px-4 py-3.5 bg-slate-800/80 hover:bg-slate-700 text-slate-300 border border-slate-700 rounded-full font-bold text-xs uppercase tracking-wider transition items-center gap-1.5">
                            <i data-lucide="toggle-right" class="w-4 h-4 text-emerald-400"></i>
                            <span>Spirit Piano</span>
                        </a>
                    </div>

                    <!-- Quick Metrics (Retained original design) -->
                    <div class="grid grid-cols-3 gap-4 pt-6 border-t border-slate-800 text-xs">
                        <div>
                            <div class="text-xl font-black text-white">All</div>
                            <div class="text-slate-400">Official Catalog Items</div>
                        </div>
                        <div>
                            <div class="text-xl font-black text-flare-400">100%</div>
                            <div class="text-slate-400">Solid Brass Terminals</div>
                        </div>
                        <div>
                            <div class="text-xl font-black text-emerald-400">৳28 – ৳2,350</div>
                            <div class="text-slate-400">Direct Factory MRP</div>
                        </div>
                    </div>
                </div>

                <!-- Right Hero Visual / Featured Product Preview (Retained original design) -->
                <div class="lg:col-span-5 relative">
                    <div class="relative mx-auto max-w-md bg-slate-800/80 border border-slate-700 p-6 rounded-3xl backdrop-blur-md shadow-2xl space-y-4">
                        <div class="flex items-center justify-between text-xs pb-3 border-b border-slate-700/60">
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-400 font-bold border border-emerald-500/30">Official Factory MRP</span>
                            <span class="text-emerald-400 flex items-center gap-1"><i data-lucide="check" class="w-3.5 h-3.5"></i> In Stock</span>
                        </div>

                        <div class="aspect-4/3 w-full bg-slate-900/60 rounded-2xl p-4 flex items-center justify-center relative overflow-hidden group">
                            <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-emerald-500/10 rounded-full blur-2xl"></div>
                            <img src="{{ asset('images/products/spirit-piano-green.svg') }}" alt="Spirit Piano Switch (Green)" class="h-48 object-contain drop-shadow-2xl group-hover:scale-105 transition-transform duration-300">
                        </div>

                        <div>
                            <div class="text-xs text-slate-400 font-medium">Soket Plus • Spirit Piano Series (P-A011)</div>
                            <h3 class="text-base font-bold text-white mt-0.5">Spirit Piano Switch (Green)</h3>
                            <p class="text-[11px] text-slate-400 mt-1 line-clamp-2">Flame-retardant polycarbonate with signature Spirit Green indicator accent & silver alloy contact points.</p>
                            <div class="flex items-center justify-between mt-3 pt-3 border-t border-slate-700/60">
                                <div>
                                    <span class="text-2xl font-black text-white">৳40.80</span>
                                    <span class="text-[10px] text-slate-400 block uppercase font-bold tracking-wider">Official MRP</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('shop.category', 'spirit-piano-series') }}" class="px-4 py-2 bg-flare-600 hover:bg-flare-700 text-white rounded-xl text-xs font-bold transition flex items-center gap-1 shadow-md shadow-flare-600/30">
                                        <span>View Series</span>
                                        <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>