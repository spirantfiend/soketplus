@extends('layouts.admin')

@section('page_title', 'Category & Hierarchy Management')

@section('content')
<div class="space-y-6">

    <!-- Header & Action Controls -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Category Hierarchy & Subcategories</h2>
            <p class="text-xs text-slate-500">
                Organize unlimited depth category trees, switchgears, sub-branches, icons, images, and SEO metadata.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.categories.create') }}" class="px-4 py-2.5 bg-electric-600 hover:bg-electric-700 text-white font-bold text-xs rounded-xl transition flex items-center gap-1.5 shadow-md">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Add Category</span>
            </a>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white p-4 rounded-3xl border border-slate-200 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.categories.index') }}" class="w-full sm:w-80 relative">
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}" 
                placeholder="Search category or slug..." 
                class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-900 focus:outline-hidden focus:ring-2 focus:ring-electric-500 focus:bg-white transition"
            >
        </form>

        <div class="flex items-center gap-3 w-full sm:w-auto justify-between sm:justify-end">
            <div class="text-xs font-semibold text-slate-500">
                @if($isFiltered)
                    Showing search results
                    <a href="{{ route('admin.categories.index') }}" class="ml-2 text-electric-600 font-bold hover:underline">Clear</a>
                @else
                    Total Categories: <strong class="text-slate-900 font-black">{{ $totalCategoriesCount ?? 0 }}</strong>
                @endif
            </div>
        </div>
    </div>

    <!-- Categories Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <table class="w-full text-xs text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-black text-[10px]">
                <tr>
                    <th class="py-4 px-6">Category / Tree Branch</th>
                    <th class="py-4 px-4">Parent Category</th>
                    <th class="py-4 px-4">Products</th>
                    <th class="py-4 px-4">Subcategories</th>
                    <th class="py-4 px-4">Sort Order</th>
                    <th class="py-4 px-4">Status</th>
                    <th class="py-4 px-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @if($isFiltered)
                    <!-- Flat Search Results -->
                    @forelse($categories as $category)
                        <tr class="hover:bg-slate-50/90 transition">
                            <td class="py-3.5 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center overflow-hidden flex-shrink-0">
                                        @if($category->image)
                                            <img loading="lazy" src="{{ asset($category->image) }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                                        @elseif($category->icon)
                                            <i data-lucide="{{ $category->icon }}" class="w-4 h-4 text-electric-600"></i>
                                        @else
                                            <i data-lucide="folder" class="w-4 h-4 text-slate-400"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="font-bold text-slate-900 hover:text-electric-600">
                                            {{ $category->name }}
                                        </a>
                                        <div class="text-[10px] text-slate-400 font-mono">/{{ $category->slug }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                {{ $category->parent ? $category->parent->name : 'Root' }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $category->products_count > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-400' }}">
                                    {{ $category->products_count }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-400">&mdash;</td>
                            <td class="py-3.5 px-4 font-mono text-slate-500">{{ $category->display_order }}</td>
                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $category->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $category->is_active ? 'Active' : 'Draft' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="p-1.5 text-slate-400 hover:text-slate-900">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </a>
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Delete category?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400 font-bold">No categories matched your search.</td>
                        </tr>
                    @endforelse
                @else
                    <!-- Unlimited Nested Recursive Tree -->
                    @if($rootCategories->isEmpty())
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400 font-bold">
                                No categories created yet. Click "Add Category" above to build your catalog taxonomy.
                            </td>
                        </tr>
                    @else
                        @include('admin.categories.partials.tree-row', ['categories' => $rootCategories, 'level' => 0])
                    @endif
                @endif
            </tbody>
        </table>

        @if($isFiltered && method_exists($categories, 'links'))
            <div class="p-4 border-t border-slate-200">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
