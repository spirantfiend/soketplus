@if(isset($section) && !$section->is_active)
    @php return; @endphp
@endif

<!-- Section 04 — Featured Products -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-2">
            <div>
                <span class="text-xs font-bold text-electric-600 uppercase tracking-wider">Top Engineering Picks</span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Featured Products</h2>
            </div>
            <a href="{{ route('shop.index') }}" class="text-xs font-bold text-electric-600 hover:text-electric-800 flex items-center gap-1 transition">
                <span>View Full Catalog</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>