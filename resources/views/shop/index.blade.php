@extends('layouts.app')

@section('title', $selectedCategory ? ($selectedCategory->seo_title ?: $selectedCategory->name . ' — Electrical & Electronics Catalog — Soket Plus') : ($selectedBrand ? ($selectedBrand->seo_title ?: $selectedBrand->name . ' Electrical Products & Switches — Soket Plus') : 'Electrical & Electronics Catalog — Soket Plus'))
@section('meta_description', $selectedCategory ? ($selectedCategory->seo_description ?: 'Explore ' . $selectedCategory->name . ' at Soket Plus factory-certified electrical catalog.') : ($selectedBrand ? ($selectedBrand->seo_description ?: 'Explore authentic ' . $selectedBrand->name . ' electrical products, switches, and wiring accessories at Soket Plus.') : 'Explore Soket Plus factory-certified electrical catalog: Spirit Piano switches, Harmony Modular gang plates, holders, ceiling roses, extension sockets, and LED lighting.'))

@section('structured_data')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "{{ route('home') }}"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Shop Catalog",
      "item": "{{ route('shop.index') }}"
    }
    @if($selectedCategory)
    ,{
      "@type": "ListItem",
      "position": 3,
      "name": "{{ addslashes($selectedCategory->name) }}",
      "item": "{{ route('shop.category', $selectedCategory->slug) }}"
    }
    @endif
  ]
}
</script>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6" x-data="{ mobileFilterOpen: false }">

    <!-- 1. Breadcrumbs -->
    <nav class="flex text-xs text-slate-500 items-center gap-2 flex-wrap">
        <a href="{{ route('home') }}" class="hover:text-electric-600">Home</a>
        <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
        <a href="{{ route('shop.index') }}" class="hover:text-electric-600">Shop Catalog</a>
        @if($selectedCategory)
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <span class="font-bold text-slate-800">{{ $selectedCategory->name }}</span>
        @elseif($selectedBrand)
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <span class="font-bold text-slate-800">{{ $selectedBrand->name }}</span>
        @endif
    </nav>

    <!-- 2. Catalog Header & Filters Toggle -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-200">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                @if($selectedCategory)
                    {{ $selectedCategory->name }}
                @elseif($selectedBrand)
                    {{ $selectedBrand->name }} Collection
                @else
                    Soket Plus Official Catalog
                @endif
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Showing {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }} of {{ $products->total() }} certified factory products with official MRP
            </p>
        </div>

        <!-- Sorting & Mobile Filter Toggle -->
        <div class="flex items-center gap-2 sm:gap-3">
            <!-- Mobile Filter Toggle Button -->
            <button 
                type="button" 
                @click="mobileFilterOpen = !mobileFilterOpen"
                class="lg:hidden inline-flex items-center gap-1.5 px-3.5 py-2 bg-white border border-slate-300 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-50 transition shadow-xs"
            >
                <i data-lucide="filter" class="w-4 h-4 text-electric-600"></i>
                <span x-text="mobileFilterOpen ? 'Hide Filters' : 'Filter & Refine'">Filter & Refine</span>
                @if(request()->hasAny(['category', 'brand', 'min_price', 'max_price', 'in_stock']))
                    <span class="w-2 h-2 rounded-full bg-flare-600"></span>
                @endif
            </button>

            <form action="{{ url()->current() }}" method="GET" class="flex items-center gap-2">
                @foreach(request()->except('sort', 'page') as $key => $val)
                    <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                @endforeach
                <label for="sort" class="text-xs font-bold text-slate-600 hidden sm:inline">Sort:</label>
                <select 
                    id="sort" 
                    name="sort" 
                    onchange="this.form.submit()"
                    class="text-xs font-semibold bg-white border border-slate-300 rounded-xl px-3 py-2 focus:ring-2 focus:ring-electric-500 focus:border-electric-500"
                >
                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Newest</option>
                    <option value="featured" {{ request('sort') == 'featured' ? 'selected' : '' }}>Featured</option>
                    <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Best Selling (In Stock)</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Top Rated</option>
                    <option value="discount" {{ request('sort') == 'discount' ? 'selected' : '' }}>Biggest Discount</option>
                </select>
            </form>
        </div>
    </div>

    <!-- 3. Catalog Main Layout (Sidebar + Products Grid) -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 lg:gap-8">
        
        <!-- Left Filter Sidebar (Collapsible on mobile) -->
        <aside :class="mobileFilterOpen ? 'block' : 'hidden lg:block'" class="space-y-6">
            <form action="{{ route('shop.index') }}" method="GET" class="space-y-6">
                @if(request('q'))
                    <input type="hidden" name="q" value="{{ request('q') }}">
                @endif
                @if(request('sort'))
                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                @endif

                <!-- Active Filters Clear -->
                @if(request()->hasAny(['category', 'brand', 'min_price', 'max_price', 'in_stock', 'q']))
                    <div class="p-4 bg-slate-100 rounded-2xl flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-700">Filters Applied</span>
                        <a href="{{ route('shop.index') }}" class="text-xs font-bold text-electric-600 hover:text-rose-600 transition">
                            Reset All
                        </a>
                    </div>
                @endif

                <!-- Categories Filter -->
                <div class="bg-white p-5 rounded-3xl border border-slate-200 space-y-3" x-data="{ showAllCats: {{ request('category') && !in_array(request('category'), ['spirit-piano-series', 'harmony-modular-series', 'holders-ceiling-roses', 'extension-sockets', 'combination-sockets', 'mounting-boxes', 'power-plugs', 'led-lighting']) ? 'true' : 'false' }} }">
                    <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 flex items-center justify-between">
                        <span>Categories</span>
                        <i data-lucide="layers" class="w-4 h-4 text-slate-400"></i>
                    </h3>
                    <div class="space-y-1 max-h-72 overflow-y-auto pr-1">
                        <a href="{{ route('shop.index', request()->except('category', 'page')) }}" class="block px-2.5 py-1.5 text-xs rounded-lg {{ !request('category') ? 'bg-electric-50 text-electric-700 font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                            All Categories
                        </a>
                        
                        <!-- 1. Official Manufacturer Series (Featured) -->
                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400 px-2.5 pt-2 pb-0.5">
                            Official Series
                        </div>
                        @foreach($categories->where('is_featured', true) as $cat)
                            <a href="{{ route('shop.index', array_merge(request()->except('page'), ['category' => $cat->slug])) }}" class="flex items-center justify-between px-2.5 py-1.5 text-xs rounded-lg {{ request('category') === $cat->slug ? 'bg-electric-50 text-electric-700 font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                                <span>{{ $cat->name }}</span>
                                <span class="text-[10px] text-slate-400">({{ $cat->total_products_count }})</span>
                            </a>
                        @endforeach

                        <!-- 2. Full Product Catalogue (Collapsible) -->
                        @if($categories->where('is_featured', false)->isNotEmpty())
                            <div class="pt-2 border-t border-slate-100">
                                <button 
                                    type="button" 
                                    @click="showAllCats = !showAllCats"
                                    class="w-full flex items-center justify-between px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-400 hover:text-electric-600 transition"
                                >
                                    <span>Product Catalogue ({{ $categories->where('is_featured', false)->count() }})</span>
                                    <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform" :class="{'rotate-180': showAllCats}"></i>
                                </button>
                                <div x-show="showAllCats" x-cloak class="space-y-1 pt-1">
                                    @foreach($categories->where('is_featured', false) as $cat)
                                        <div class="space-y-0.5">
                                            <a href="{{ route('shop.index', array_merge(request()->except('page'), ['category' => $cat->slug])) }}" class="flex items-center justify-between px-2.5 py-1 text-xs rounded-lg {{ request('category') === $cat->slug ? 'bg-electric-50 text-electric-700 font-bold' : 'text-slate-700 font-semibold hover:bg-slate-50' }}">
                                                <span class="truncate">{{ $cat->name }}</span>
                                                <span class="text-[10px] text-slate-400">({{ $cat->total_products_count }})</span>
                                            </a>
                                            @if($cat->children->isNotEmpty())
                                                <div class="pl-3 space-y-0.5 border-l border-slate-100 ml-2">
                                                    @foreach($cat->children as $sub)
                                                        <a href="{{ route('shop.index', array_merge(request()->except('page'), ['category' => $sub->slug])) }}" class="flex items-center justify-between px-2 py-0.5 text-[11px] rounded-md {{ request('category') === $sub->slug ? 'bg-electric-50 text-electric-700 font-bold' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                                                            <span class="truncate">{{ $sub->name }}</span>
                                                            <span class="text-[9px] text-slate-400">({{ $sub->total_products_count }})</span>
                                                        </a>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                @if($brands->count() > 1)
                <!-- Brands Filter -->
                <div class="bg-white p-5 rounded-3xl border border-slate-200 space-y-3">
                    <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 flex items-center justify-between">
                        <span>Manufacturers</span>
                        <i data-lucide="shield" class="w-4 h-4 text-slate-400"></i>
                    </h3>
                    <div class="space-y-1 max-h-52 overflow-y-auto pr-1">
                        <a href="{{ route('shop.index', request()->except('brand', 'page')) }}" class="block px-2.5 py-1.5 text-xs rounded-lg {{ !request('brand') ? 'bg-electric-50 text-electric-700 font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                            All Brands
                        </a>
                        @foreach($brands as $brand)
                            <a href="{{ route('shop.index', array_merge(request()->except('page'), ['brand' => $brand->slug])) }}" class="flex items-center justify-between px-2.5 py-1.5 text-xs rounded-lg {{ request('brand') === $brand->slug ? 'bg-electric-50 text-electric-700 font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                                <span>{{ $brand->name }}</span>
                                <span class="text-[10px] text-slate-400">({{ $brand->products_count }})</span>
                            </a>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Price Range Filter -->
                <div class="bg-white p-5 rounded-3xl border border-slate-200 space-y-3">
                    <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 flex items-center justify-between">
                        <span>Price Range (৳)</span>
                        <i data-lucide="tag" class="w-4 h-4 text-slate-400"></i>
                    </h3>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <div>
                            <label class="text-[10px] text-slate-400 block mb-1">Min (৳)</label>
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="0" class="w-full text-xs p-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500">
                        </div>
                        <div>
                            <label class="text-[10px] text-slate-400 block mb-1">Max (৳)</label>
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="10000" class="w-full text-xs p-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500">
                        </div>
                    </div>
                    <button type="submit" class="w-full py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition">
                        Apply Price Filter
                    </button>
                </div>

                <!-- In-Stock Toggle -->
                <div class="bg-white p-5 rounded-3xl border border-slate-200 space-y-3">
                    <label class="flex items-center justify-between cursor-pointer">
                        <span class="text-xs font-bold text-slate-800">In-Stock Only</span>
                        <input type="checkbox" name="in_stock" value="1" {{ request('in_stock') ? 'checked' : '' }} onchange="this.form.submit()" class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500">
                    </label>
                    <div class="border-t border-slate-100 pt-3"></div>
                    <label class="flex items-center justify-between cursor-pointer">
                        <span class="text-xs font-bold text-rose-600">On Sale / Discounted</span>
                        <input type="checkbox" name="on_sale" value="1" {{ request('on_sale') ? 'checked' : '' }} onchange="this.form.submit()" class="w-4 h-4 text-rose-600 rounded border-slate-300 focus:ring-rose-500">
                    </label>
                </div>

                <!-- Rating Filter -->
                <div class="bg-white p-5 rounded-3xl border border-slate-200 space-y-3">
                    <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 flex items-center justify-between">
                        <span>Minimum Rating</span>
                        <i data-lucide="star" class="w-4 h-4 text-amber-400"></i>
                    </h3>
                    <div class="space-y-2">
                        @foreach([4 => '4 Stars & Up', 3 => '3 Stars & Up', 2 => '2 Stars & Up'] as $val => $label)
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <input type="radio" name="rating" value="{{ $val }}" {{ request('rating') == $val ? 'checked' : '' }} onchange="this.form.submit()" class="w-4 h-4 text-amber-500 border-slate-300 focus:ring-amber-500">
                            <span class="text-xs text-slate-700 group-hover:text-amber-600">{{ $label }}</span>
                        </label>
                        @endforeach
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <input type="radio" name="rating" value="" {{ !request('rating') ? 'checked' : '' }} onchange="this.form.submit()" class="w-4 h-4 text-amber-500 border-slate-300 focus:ring-amber-500">
                            <span class="text-xs text-slate-700 group-hover:text-amber-600">Any Rating</span>
                        </label>
                    </div>
                </div>

                <!-- Dynamic Specs Filters -->
                @php
                    $specFilters = [
                        'color' => ['title' => 'Color Finish', 'icon' => 'palette', 'data' => 'colors'],
                        'voltage' => ['title' => 'Voltage Rating', 'icon' => 'zap', 'data' => 'voltages'],
                        'current' => ['title' => 'Current (Amperage)', 'icon' => 'plug', 'data' => 'currents'],
                        'power' => ['title' => 'Wattage (Power)', 'icon' => 'lightbulb', 'data' => 'powers'],
                        'material' => ['title' => 'Material Build', 'icon' => 'box', 'data' => 'materials'],
                        'product_type' => ['title' => 'Product Type', 'icon' => 'layers', 'data' => 'product_types'],
                    ];
                @endphp

                @foreach($specFilters as $key => $spec)
                    @if(isset($filterData[$spec['data']]) && $filterData[$spec['data']]->isNotEmpty())
                    <div class="bg-white p-5 rounded-3xl border border-slate-200 space-y-3" x-data="{ expanded: {{ request($key) ? 'true' : 'false' }} }">
                        <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 flex items-center justify-between cursor-pointer select-none" @click="expanded = !expanded">
                            <span class="flex items-center gap-2"><i data-lucide="{{ $spec['icon'] }}" class="w-3.5 h-3.5 text-slate-400"></i> {{ $spec['title'] }}</span>
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 transition-transform" :class="{'rotate-180': expanded}"></i>
                        </h3>
                        <div x-show="expanded" x-collapse class="space-y-2 pt-1">
                            @foreach($filterData[$spec['data']] as $val)
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="{{ $key }}" value="{{ $val }}" {{ request($key) == $val ? 'checked' : '' }} onchange="this.form.submit()" class="w-4 h-4 text-electric-600 border-slate-300 focus:ring-electric-500">
                                <span class="text-xs text-slate-600 group-hover:text-electric-600 truncate" title="{{ $val }}">{{ $val }}</span>
                            </label>
                            @endforeach
                            <label class="flex items-center gap-2 cursor-pointer group mt-2 pt-2 border-t border-slate-100">
                                <input type="radio" name="{{ $key }}" value="" {{ !request($key) ? 'checked' : '' }} onchange="this.form.submit()" class="w-4 h-4 text-slate-400 border-slate-300 focus:ring-slate-400">
                                <span class="text-xs text-slate-400 group-hover:text-slate-600 font-medium">Any / Clear</span>
                            </label>
                        </div>
                    </div>
                    @endif
                @endforeach

            </form>
        </aside>

        <!-- Right Products Grid -->
        <main class="lg:col-span-3 space-y-6">
            @if($products->isEmpty())
                <div class="bg-white rounded-3xl p-12 text-center border border-slate-200 space-y-4">
                    <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center mx-auto text-slate-400">
                        <i data-lucide="package-search" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-800">No products match your selected criteria</h3>
                    <p class="text-xs text-slate-500 max-w-sm mx-auto">Try broadening your search term, clearing brand/category filters, or resetting the price boundaries.</p>
                    <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-electric-600 text-white text-xs font-bold hover:bg-electric-700 transition">
                        <span>Reset All Filters</span>
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="pt-6">
                    {{ $products->links() }}
                </div>
            @endif
        </main>

    </div>
</div>
@endsection
