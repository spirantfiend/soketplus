@if(isset($section) && !$section->is_active)
    @php return; @endphp
@endif

<!-- Section 03 — Shop by Category (Series cards) -->
    <section id="categories" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 scroll-mt-24">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-2">
            <div>
                <span class="text-xs font-bold text-electric-600 uppercase tracking-wider">Product Categories</span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Shop by Product Series</h2>
            </div>
            <a href="{{ route('categories.index') }}" class="text-xs font-bold text-electric-600 hover:text-electric-800 flex items-center gap-1 transition">
                <span>View All Categories</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            @foreach($featuredCategories as $cat)
                <a href="{{ route('shop.category', $cat->slug) }}" class="group bg-white p-5 rounded-3xl border border-slate-200 hover:border-electric-500 transition-all duration-300 hover:shadow-lg flex flex-col items-center text-center space-y-3">
                    <div class="w-16 h-16 rounded-2xl bg-slate-50 group-hover:bg-electric-50 flex items-center justify-center text-slate-600 group-hover:text-electric-600 transition border border-slate-100">
                        <i data-lucide="{{ $cat->icon ?: 'box' }}" class="w-8 h-8"></i>
                    </div>
                    <div>
                        <h3 class="text-xs sm:text-sm font-bold text-slate-800 group-hover:text-electric-600 transition">
                            {{ $cat->name }}
                        </h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">
                            {{ $cat->total_products_count }} {{ Str::plural('Product', $cat->total_products_count) }}
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>