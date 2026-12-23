@extends('layouts.app')

@section('title', 'Product Categories & Technical Electrical Catalogue — Soket Plus')
@section('meta_description', 'Browse the comprehensive Soket Plus electrical directory: official Spirit Piano & Harmony series, protection switchgear, cables & wiring, lighting, electronics, smart home, and electrician tools.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-12">

    <!-- 1. Breadcrumb Navigation -->
    <nav class="flex text-xs text-slate-500 items-center gap-2 flex-wrap">
        <a href="{{ route('home') }}" class="hover:text-electric-600">Home</a>
        <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
        <span class="font-bold text-slate-800">Product Categories</span>
    </nav>

    <!-- 2. Header Banner -->
    <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 rounded-3xl p-8 sm:p-12 text-white relative overflow-hidden border border-slate-700">
        <div class="absolute -right-20 -top-20 w-80 h-80 bg-electric-600/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="max-w-3xl space-y-3 relative z-10">
            <span class="px-3 py-1 rounded-full bg-electric-500/20 border border-electric-500/30 text-xs font-bold text-electric-400 uppercase tracking-wider inline-flex items-center gap-1.5">
                <i data-lucide="layers" class="w-3.5 h-3.5"></i> Complete Technical Directory
            </span>
            <h1 class="text-3xl sm:text-5xl font-black tracking-tight leading-tight">
                Product Categories & Catalogue
            </h1>
            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                Explore our official Soket Plus factory-certified series alongside our full electrical, protection, wiring, lighting, electronics, smart home automation, and electrician tool catalog.
            </p>
        </div>
    </div>

    <!-- Section A: Official Soket Plus Product Series (In Stock) -->
    <section class="space-y-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-2 pb-4 border-b border-slate-200">
            <div>
                <span class="text-xs font-bold text-electric-600 uppercase tracking-wider">Manufacturer Series</span>
                <h2 class="text-2xl font-black text-slate-900 tracking-tight">Official Soket Plus Series</h2>
            </div>
            <a href="{{ route('shop.index') }}" class="text-xs font-bold text-electric-600 hover:text-electric-800 flex items-center gap-1">
                <span>View Full Shop Catalog</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredCategories as $series)
                <div class="bg-white rounded-3xl border border-slate-200 hover:border-electric-500 transition-all duration-300 hover:shadow-xl p-6 flex flex-col justify-between group">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="w-14 h-14 rounded-2xl bg-electric-50 text-electric-600 flex items-center justify-center group-hover:scale-105 transition-transform">
                                <i data-lucide="{{ $series->icon ?: 'box' }}" class="w-7 h-7"></i>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-extrabold uppercase border border-emerald-200">
                                In Stock
                            </span>
                        </div>

                        <div>
                            <h3 class="text-base font-black text-slate-900 group-hover:text-electric-600 transition">
                                <a href="{{ route('shop.category', $series->slug) }}">
                                    {{ $series->name }}
                                </a>
                            </h3>
                            <p class="text-xs text-slate-500 mt-1 line-clamp-2">
                                {{ $series->description }}
                            </p>
                        </div>

                        @if($series->children->isNotEmpty())
                            <div class="pt-2 border-t border-slate-100 space-y-1">
                                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Series Sub-Categories:</div>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($series->children as $child)
                                        <a href="{{ route('shop.category', $child->slug) }}" class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-600 hover:text-electric-600 bg-slate-50 hover:bg-electric-50 px-2 py-1 rounded-lg transition border border-slate-100">
                                            <span>{{ $child->name }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-500">
                            {{ $series->total_products_count }} {{ Str::plural('Product', $series->total_products_count) }}
                        </span>
                        <a href="{{ route('shop.category', $series->slug) }}" class="px-3.5 py-1.5 bg-electric-600 hover:bg-electric-700 text-white rounded-xl text-xs font-bold transition flex items-center gap-1 shadow-xs">
                            <span>Browse Series</span>
                            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Section B: Comprehensive Electrical & Electronics Catalogue (7 Departments & 49 Sub-categories) -->
    <section class="space-y-6 pt-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-2 pb-4 border-b border-slate-200">
            <div>
                <span class="text-xs font-bold text-electric-600 uppercase tracking-wider">Product Categories</span>
                <h2 class="text-2xl font-black text-slate-900 tracking-tight">Electrical & Electronics Directory</h2>
            </div>
            <div class="text-xs text-slate-500 flex items-center gap-1.5">
                <i data-lucide="info" class="w-4 h-4 text-electric-600"></i>
                <span>Complete classification index for contractors and builders</span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($catalogueCategories as $dept)
                <div class="bg-white rounded-3xl border border-slate-200 hover:border-slate-300 transition-all p-6 flex flex-col justify-between space-y-4 shadow-xs">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-700 flex items-center justify-center">
                                    <i data-lucide="{{ $dept->icon ?: 'folder' }}" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h3 class="text-base font-black text-slate-900">
                                        <a href="{{ route('shop.category', $dept->slug) }}" class="hover:text-electric-600 transition">
                                            {{ $dept->name }}
                                        </a>
                                    </h3>
                                    <span class="text-[11px] text-slate-400 font-semibold">
                                        {{ $dept->children->count() }} Sub-Categories
                                    </span>
                                </div>
                            </div>
                        </div>

                        <p class="text-xs text-slate-500 leading-relaxed">
                            {{ $dept->description }}
                        </p>

                        <!-- Sub-Categories Grid -->
                        <div class="pt-3 border-t border-slate-100 space-y-2">
                            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Sub-Categories:</div>
                            <div class="flex flex-wrap gap-2">
                                @foreach($dept->children as $child)
                                    <a 
                                        href="{{ route('shop.category', $child->slug) }}" 
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-50 hover:bg-electric-50 hover:text-electric-700 border border-slate-200/80 text-xs font-semibold text-slate-700 transition"
                                    >
                                        <i data-lucide="{{ $child->icon ?: 'circle' }}" class="w-3.5 h-3.5 text-slate-400"></i>
                                        <span>{{ $child->name }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-[11px] text-slate-400 italic">Catalog item</span>
                        <a href="{{ route('shop.category', $dept->slug) }}" class="font-bold text-electric-600 hover:text-electric-800 flex items-center gap-1">
                            <span>Open Category</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

</div>
@endsection
