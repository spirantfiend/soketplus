@if(isset($section) && !$section->is_active)
    @php return; @endphp
@endif

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 bg-slate-50 py-12 rounded-3xl border border-slate-200">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-2 px-2">
        <div>
            <span class="text-xs font-bold text-electric-600 uppercase tracking-wider">{{ $section->subtitle ?? 'Most Popular Items' }}</span>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ $section->title ?? 'Best Sellers' }}</h2>
        </div>
        <a href="{{ route('shop.index', ['sort' => 'popular']) }}" class="text-xs font-bold text-electric-600 hover:text-electric-800 flex items-center gap-1 transition">
            <span>View All Bestsellers</span>
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 px-2">
        @foreach($bestSellers as $product)
            <x-product-card :product="$product" />
        @endforeach
    </div>
</section>
