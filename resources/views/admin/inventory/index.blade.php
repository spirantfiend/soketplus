@extends('layouts.admin')

@section('page_title', 'Inventory & Stock Ledger')

@section('content')
<div class="space-y-8" x-data="{ adjustModal: false, activeProduct: null, adjustType: 'add', adjustQty: 10, lowStockThreshold: 5 }">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Real-Time Stock & Warehouse Ledger</h2>
            <p class="text-xs text-slate-500">Monitor warehouse SKUs, audit stock levels, and make instant adjustments to prevent stockouts.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.inventory.logs') }}" class="px-3.5 py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold text-xs rounded-xl transition flex items-center gap-1.5 border border-indigo-200">
                <i data-lucide="clipboard-list" class="w-4 h-4 text-indigo-600"></i>
                <span>Global Audit Logs</span>
            </a>
            <a href="{{ route('admin.products.index') }}" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition flex items-center gap-1.5">
                <i data-lucide="package" class="w-4 h-4"></i>
                <span>Products Catalog</span>
            </a>
        </div>
    </div>

    <!-- Inventory KPIs -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-slate-500 font-bold text-[11px] uppercase tracking-wider">Catalog SKUs</span>
                <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i data-lucide="boxes" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 text-2xl font-black text-slate-900">{{ number_format($stats['total_skus']) }}</div>
            <p class="text-[10px] text-slate-400 mt-0.5">Active electrical products</p>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-slate-500 font-bold text-[11px] uppercase tracking-wider">Physical Units</span>
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="layers" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 text-2xl font-black text-emerald-700">{{ number_format($stats['total_units']) }}</div>
            <p class="text-[10px] text-slate-400 mt-0.5">Total inventory on hand</p>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-slate-500 font-bold text-[11px] uppercase tracking-wider">Low Stock Warning</span>
                <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 text-2xl font-black text-amber-600">{{ number_format($stats['low_stock_count']) }}</div>
            <p class="text-[10px] text-slate-400 mt-0.5">Below reorder threshold</p>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-slate-500 font-bold text-[11px] uppercase tracking-wider">Out of Stock</span>
                <div class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                    <i data-lucide="x-circle" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 text-2xl font-black text-rose-600">{{ number_format($stats['out_of_stock_count']) }}</div>
            <p class="text-[10px] text-slate-400 mt-0.5">Requires immediate restock</p>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white p-4 rounded-3xl border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('admin.inventory.index') }}" class="flex flex-col md:flex-row gap-3">
            <div class="flex-1 relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Search by product name, SKU (e.g. SKP-SS-1G)..." 
                    class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-bold text-slate-900 focus:outline-hidden focus:ring-2 focus:ring-electric-500 focus:bg-white transition"
                >
            </div>

            <div class="flex flex-wrap sm:flex-nowrap gap-2">
                <select 
                    name="status" 
                    class="px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-bold text-slate-700 focus:outline-hidden focus:ring-2 focus:ring-electric-500"
                    onchange="this.form.submit()"
                >
                    <option value="">All Stock Statuses</option>
                    <option value="low_stock" {{ request('status') === 'low_stock' ? 'selected' : '' }}>⚠️ Low Stock Only</option>
                    <option value="out_of_stock" {{ request('status') === 'out_of_stock' ? 'selected' : '' }}>❌ Out of Stock</option>
                    <option value="in_stock" {{ request('status') === 'in_stock' ? 'selected' : '' }}>✅ Healthy Stock</option>
                </select>

                <select 
                    name="category_id" 
                    class="px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-bold text-slate-700 focus:outline-hidden focus:ring-2 focus:ring-electric-500"
                    onchange="this.form.submit()"
                >
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>

                <button type="submit" class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-2xl transition">
                    Filter
                </button>

                @if(request()->hasAny(['search', 'status', 'category_id']))
                    <a href="{{ route('admin.inventory.index') }}" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs rounded-2xl transition flex items-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Stock Ledger Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <table class="w-full text-xs text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-black text-[10px]">
                <tr>
                    <th class="py-4 px-6">Product & SKU</th>
                    <th class="py-4 px-4">Category</th>
                    <th class="py-4 px-4">Price</th>
                    <th class="py-4 px-4">Stock Level</th>
                    <th class="py-4 px-4">Threshold</th>
                    <th class="py-4 px-4">Status</th>
                    <th class="py-4 px-6 text-right">Quick Stock Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($products as $prod)
                    @php
                        $isOutOfStock = $prod->stock_quantity <= 0;
                        $isLowStock = !$isOutOfStock && $prod->stock_quantity <= ($prod->low_stock_threshold ?? 5);
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition {{ $isOutOfStock ? 'bg-rose-50/20' : ($isLowStock ? 'bg-amber-50/20' : '') }}">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 overflow-hidden flex-shrink-0 flex items-center justify-center">
                                    @if($prod->primaryImage)
                                        <img loading="lazy" src="{{ asset('storage/' . $prod->primaryImage->image_path) }}" class="w-full h-full object-cover">
                                    @else
                                        <i data-lucide="package" class="w-5 h-5 text-slate-400"></i>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <a href="{{ route('shop.index') }}/{{ $prod->slug }}" target="_blank" class="font-bold text-slate-900 hover:text-electric-600 transition truncate block">
                                        {{ $prod->name }}
                                    </a>
                                    <span class="inline-block font-mono text-[10px] text-slate-500 uppercase">
                                        SKU: {{ $prod->sku ?? 'N/A' }}
                                    </span>
                                </div>
                            </div>
                        </td>

                        <td class="py-4 px-4 text-slate-600 font-medium">
                            {{ $prod->category->name ?? 'General' }}
                        </td>

                        <td class="py-4 px-4 font-black text-slate-900">
                            ৳{{ number_format($prod->final_price, 0) }}
                        </td>

                        <td class="py-4 px-4">
                            <div class="flex items-center gap-2">
                                <span class="font-black text-sm {{ $isOutOfStock ? 'text-rose-600' : ($isLowStock ? 'text-amber-600' : 'text-slate-900') }}">
                                    {{ $prod->stock_quantity }}
                                </span>
                                <span class="text-[10px] text-slate-400">units</span>
                            </div>
                        </td>

                        <td class="py-4 px-4 text-slate-600 font-bold">
                            {{ $prod->low_stock_threshold ?? 5 }} units
                        </td>

                        <td class="py-4 px-4">
                            @if($isOutOfStock)
                                <span class="px-2.5 py-1 bg-rose-100 text-rose-800 rounded-lg text-[10px] font-black uppercase tracking-wider inline-flex items-center gap-1">
                                    <i data-lucide="alert-circle" class="w-3 h-3"></i> Out of Stock
                                </span>
                            @elseif($isLowStock)
                                <span class="px-2.5 py-1 bg-amber-100 text-amber-800 rounded-lg text-[10px] font-black uppercase tracking-wider inline-flex items-center gap-1">
                                    <i data-lucide="alert-triangle" class="w-3 h-3"></i> Low Stock
                                </span>
                            @else
                                <span class="px-2.5 py-1 bg-emerald-100 text-emerald-800 rounded-lg text-[10px] font-black uppercase tracking-wider inline-flex items-center gap-1">
                                    <i data-lucide="check" class="w-3 h-3"></i> In Stock
                                </span>
                            @endif
                        </td>

                        <td class="py-4 px-6 text-right">
                            <button 
                                type="button"
                                @click="activeProduct = { id: {{ $prod->id }}, name: '{{ addslashes($prod->name) }}', stock: {{ $prod->stock_quantity }}, threshold: {{ $prod->low_stock_threshold ?? 5 }} }; adjustModal = true; adjustType = 'add'; adjustQty = 10; lowStockThreshold = {{ $prod->low_stock_threshold ?? 5 }};"
                                class="px-3 py-1.5 bg-slate-900 hover:bg-electric-600 text-white font-bold text-[11px] rounded-xl transition inline-flex items-center gap-1 shadow-xs"
                            >
                                <i data-lucide="sliders" class="w-3.5 h-3.5"></i>
                                <span>Adjust Stock</span>
                            </button>
                            <a href="{{ route('admin.inventory.history', $prod->id) }}" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-[11px] rounded-xl transition inline-flex items-center gap-1 shadow-xs ml-1">
                                <i data-lucide="history" class="w-3.5 h-3.5"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-slate-400">
                            <i data-lucide="box" class="w-8 h-8 mx-auto text-slate-300 mb-2"></i>
                            <p class="font-bold">No products match current stock criteria.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="p-4 border-t border-slate-200">
            {{ $products->links() }}
        </div>
    </div>

    <!-- Stock Adjustment Modal -->
    <div 
        x-show="adjustModal" 
        x-cloak 
        class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/60 backdrop-blur-xs flex items-center justify-center p-4"
    >
        <div 
            @click.outside="adjustModal = false"
            class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl border border-slate-100 space-y-6"
        >
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h3 class="font-black text-slate-900 text-base">Adjust Product Stock</h3>
                    <p class="text-xs text-slate-500 truncate max-w-xs" x-text="activeProduct?.name"></p>
                </div>
                <button @click="adjustModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form :action="'{{ url('admin/inventory') }}/' + (activeProduct ? activeProduct.id : '') + '/adjust'" method="POST" class="space-y-4">
                @csrf

                <div class="bg-slate-50 p-3.5 rounded-2xl flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-600">Current Warehouse Stock:</span>
                    <span class="text-sm font-black text-slate-900" x-text="(activeProduct?.stock ?? 0) + ' units'"></span>
                </div>

                <div>
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1.5">Action Type</label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="cursor-pointer border rounded-xl p-2 text-center font-bold text-xs transition" :class="adjustType === 'purchase' ? 'border-electric-600 bg-electric-50 text-electric-700' : 'border-slate-200 text-slate-600 hover:bg-slate-50'">
                            <input type="radio" name="adjustment_type" value="purchase" x-model="adjustType" class="hidden">
                            <span>🛒 Purchase Entry (+)</span>
                        </label>
                        <label class="cursor-pointer border rounded-xl p-2 text-center font-bold text-xs transition" :class="adjustType === 'sale' ? 'border-rose-600 bg-rose-50 text-rose-700' : 'border-slate-200 text-slate-600 hover:bg-slate-50'">
                            <input type="radio" name="adjustment_type" value="sale" x-model="adjustType" class="hidden">
                            <span>💸 Sales Deduct (-)</span>
                        </label>
                        <label class="cursor-pointer border rounded-xl p-2 text-center font-bold text-xs transition" :class="adjustType === 'return' ? 'border-emerald-600 bg-emerald-50 text-emerald-700' : 'border-slate-200 text-slate-600 hover:bg-slate-50'">
                            <input type="radio" name="adjustment_type" value="return" x-model="adjustType" class="hidden">
                            <span>↩️ Return Add (+)</span>
                        </label>
                        <label class="cursor-pointer border rounded-xl p-2 text-center font-bold text-xs transition" :class="adjustType === 'damage' ? 'border-orange-600 bg-orange-50 text-orange-700' : 'border-slate-200 text-slate-600 hover:bg-slate-50'">
                            <input type="radio" name="adjustment_type" value="damage" x-model="adjustType" class="hidden">
                            <span>💥 Damaged Stock (-)</span>
                        </label>
                        <label class="cursor-pointer border rounded-xl p-2 text-center font-bold text-xs transition" :class="adjustType === 'reserve' ? 'border-amber-600 bg-amber-50 text-amber-700' : 'border-slate-200 text-slate-600 hover:bg-slate-50'">
                            <input type="radio" name="adjustment_type" value="reserve" x-model="adjustType" class="hidden">
                            <span>🔒 Reserve Stock</span>
                        </label>
                        <label class="cursor-pointer border rounded-xl p-2 text-center font-bold text-xs transition" :class="adjustType === 'manual' ? 'border-slate-900 bg-slate-900 text-white' : 'border-slate-200 text-slate-600 hover:bg-slate-50'">
                            <input type="radio" name="adjustment_type" value="manual" x-model="adjustType" class="hidden">
                            <span>⚙️ Manual Sync</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1">
                        Quantity
                    </label>
                    <input 
                        type="number" 
                        name="quantity" 
                        x-model="adjustQty" 
                        min="1" 
                        required 
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-900 focus:ring-2 focus:ring-electric-500"
                    >
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1">Ref Number</label>
                        <input type="text" name="reference_number" placeholder="PO-1234, etc." class="w-full px-3.5 py-2bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-electric-500">
                    </div>
                    <div>
                        <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1">Notes</label>
                        <input type="text" name="notes" placeholder="Reason..." class="w-full px-3.5 py-2bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-electric-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1">Low Stock Warning Threshold</label>
                    <input 
                        type="number" 
                        name="low_stock_threshold" 
                        x-model="lowStockThreshold" 
                        min="1" 
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-900 focus:ring-2 focus:ring-electric-500"
                    >
                    <p class="text-[10px] text-slate-400 mt-1">Alert fires when stock drops to or below this count.</p>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2 border-t border-slate-100">
                    <button type="button" @click="adjustModal = false" class="px-4 py-2.5 rounded-xl font-bold text-xs text-slate-600 hover:bg-slate-100 transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl font-bold text-xs text-white bg-electric-600 hover:bg-electric-700 shadow-md transition">
                        Save Stock Adjustment
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
