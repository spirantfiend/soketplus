@extends('layouts.admin')

@section('page_title', 'Brand Manufacturers')

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Electrical Brand Manufacturers</h2>
            <p class="text-xs text-slate-500">
                Manage OEM partners, brand logos, origins, websites, status, and search engine optimization.
            </p>
        </div>
        <a href="{{ route('admin.brands.create') }}" class="px-4 py-2.5 bg-electric-600 hover:bg-electric-700 text-white font-bold text-xs rounded-xl transition flex items-center gap-1.5 shadow-md">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Add Brand</span>
        </a>
    </div>

    <!-- Stats Bar -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Brands</div>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ number_format($stats['total']) }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider">Active in Store</div>
            <div class="text-2xl font-black text-emerald-600 mt-1">{{ number_format($stats['active']) }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-[10px] font-bold text-amber-600 uppercase tracking-wider">Featured Partners</div>
            <div class="text-2xl font-black text-amber-600 mt-1">{{ number_format($stats['featured']) }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-[10px] font-bold text-blue-600 uppercase tracking-wider">With Catalog Items</div>
            <div class="text-2xl font-black text-blue-600 mt-1">{{ number_format($stats['with_products']) }}</div>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white p-4 rounded-3xl border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('admin.brands.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Search brand name, country, website..." 
                    class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-semibold text-slate-900 focus:outline-hidden focus:ring-2 focus:ring-electric-500 focus:bg-white transition"
                >
            </div>

            <div class="flex items-center gap-2">
                <select name="status" class="px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-bold text-slate-700 focus:outline-hidden focus:ring-2 focus:ring-electric-500" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active Only</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Draft / Inactive</option>
                    <option value="featured" {{ request('status') === 'featured' ? 'selected' : '' }}>Featured Partners</option>
                </select>

                <button type="submit" class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-2xl transition">
                    Filter
                </button>

                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.brands.index') }}" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs rounded-2xl transition flex items-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Brands Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <table class="w-full text-xs text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-black text-[10px]">
                <tr>
                    <th class="py-4 px-6">Brand / Logo</th>
                    <th class="py-4 px-4">Country</th>
                    <th class="py-4 px-4">Website</th>
                    <th class="py-4 px-4 text-center">Catalog Products</th>
                    <th class="py-4 px-4">Status</th>
                    <th class="py-4 px-4">SEO Config</th>
                    <th class="py-4 px-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($brands as $b)
                    <tr class="hover:bg-slate-50/80 transition">
                        <!-- Brand Name & Logo -->
                        <td class="py-4 px-6 font-bold text-slate-900 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 p-1 flex items-center justify-center overflow-hidden flex-shrink-0 shadow-xs">
                                @if($b->logo)
                                    <img loading="lazy" src="{{ asset($b->logo) }}" alt="{{ $b->name }}" class="max-w-full max-h-full object-contain">
                                @else
                                    <span class="font-black text-xs text-electric-600">
                                        {{ strtoupper(substr($b->name, 0, 2)) }}
                                    </span>
                                @endif
                            </div>
                            <div>
                                <a href="{{ route('admin.brands.edit', $b->id) }}" class="font-bold text-slate-900 hover:text-electric-600 transition block">
                                    {{ $b->name }}
                                </a>
                                <div class="text-[10px] text-slate-400 font-mono">/brand/{{ $b->slug }}</div>
                            </div>
                        </td>

                        <!-- Country -->
                        <td class="py-4 px-4 text-slate-600 font-semibold">
                            @if($b->origin_country)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-[11px] font-bold">
                                    <i data-lucide="map-pin" class="w-3 h-3 text-slate-400"></i>
                                    <span>{{ $b->origin_country }}</span>
                                </span>
                            @else
                                <span class="text-slate-400 italic">Global</span>
                            @endif
                        </td>

                        <!-- Website -->
                        <td class="py-4 px-4 text-slate-600">
                            @if($b->website)
                                <a href="{{ $b->website }}" target="_blank" rel="noopener noreferrer" class="text-electric-600 hover:underline font-bold inline-flex items-center gap-1">
                                    <span>{{ parse_url($b->website, PHP_URL_HOST) ?? $b->website }}</span>
                                    <i data-lucide="external-link" class="w-3 h-3"></i>
                                </a>
                            @else
                                <span class="text-slate-300">&mdash;</span>
                            @endif
                        </td>

                        <!-- Products Count -->
                        <td class="py-4 px-4 text-center">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-black {{ $b->products_count > 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-400' }}">
                                <i data-lucide="package" class="w-3 h-3"></i>
                                <span>{{ $b->products_count }}</span>
                            </span>
                        </td>

                        <!-- Status & Badges -->
                        <td class="py-4 px-4">
                            <div class="flex items-center gap-1.5">
                                @if($b->is_active)
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Active
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase bg-slate-100 text-slate-500 border border-slate-200">
                                        Draft
                                    </span>
                                @endif

                                @if($b->is_featured)
                                    <span class="px-1.5 py-0.5 rounded-md text-[10px] font-extrabold uppercase bg-amber-50 text-amber-700 border border-amber-200" title="Featured Partner">
                                        ★ Featured
                                    </span>
                                @endif
                            </div>
                        </td>

                        <!-- SEO Config indicator -->
                        <td class="py-4 px-4">
                            @if($b->seo_title || $b->seo_description)
                                <span class="inline-flex items-center gap-1 text-[11px] font-bold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-lg border border-indigo-100">
                                    <i data-lucide="check" class="w-3 h-3"></i> Optimized
                                </span>
                            @else
                                <span class="text-[11px] text-slate-400">Default</span>
                            @endif
                        </td>

                        <!-- Actions -->
                        <td class="py-4 px-6 text-right">
                            <div class="flex items-center justify-end gap-1.5">
                                <a href="{{ route('admin.brands.edit', $b->id) }}" class="p-1.5 text-slate-400 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition" title="Edit Brand">
                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                </a>

                                <form action="{{ route('admin.brands.toggle', $b->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="p-1.5 text-slate-400 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition" title="Toggle active status">
                                        <i data-lucide="{{ $b->is_active ? 'eye-off' : 'eye' }}" class="w-4 h-4"></i>
                                    </button>
                                </form>

                                <form action="{{ route('admin.brands.destroy', $b->id) }}" method="POST" onsubmit="return confirm('Delete brand \'{{ addslashes($b->name) }}\'? Products will remain in catalog.');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Delete Brand">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-slate-400 font-bold">
                            No brand manufacturers found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($brands->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $brands->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
