@extends('layouts.admin')

@section('page_title', 'Product Catalog & Inventory Management')

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Products Directory</h2>
            <p class="text-xs text-slate-500">Manage electrical switchgear, modular switches, prices, and warehouse inventory.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.products.export') }}" class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-xs rounded-xl transition flex items-center gap-2 shadow-xs">
                <i data-lucide="download" class="w-4 h-4"></i>
                <span>Export</span>
            </a>
            <a href="{{ route('admin.products.import.form') }}" class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-xs rounded-xl transition flex items-center gap-2 shadow-xs">
                <i data-lucide="upload" class="w-4 h-4"></i>
                <span>Import</span>
            </a>
            <a href="{{ route('admin.products.create') }}" class="px-5 py-2.5 bg-electric-600 hover:bg-electric-700 text-white font-bold text-xs rounded-xl transition flex items-center gap-2 shadow-md">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Add New Product</span>
            </a>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="bg-white p-4 rounded-3xl border border-slate-200 shadow-xs">
        <form action="{{ route('admin.products.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-5 gap-3 text-xs">
            <input 
                type="text" 
                name="q" 
                value="{{ request('q') }}" 
                placeholder="Search name, SKU, model..."
                class="p-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500"
            >

            <select name="category_id" class="p-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>

            <select name="brand_id" class="p-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500">
                <option value="">All Brands</option>
                @foreach($brands as $b)
                    <option value="{{ $b->id }}" {{ request('brand_id') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                @endforeach
            </select>

            <select name="status" class="p-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500">
                <option value="">All Statuses & Badges</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active Only</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Draft / Inactive</option>
                <option value="best_seller" {{ request('status') === 'best_seller' ? 'selected' : '' }}>Best Sellers</option>
                <option value="new_arrival" {{ request('status') === 'new_arrival' ? 'selected' : '' }}>New Arrivals</option>
            </select>

            <div class="flex items-center gap-2">
                <button type="submit" class="w-full py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl transition">
                    Filter
                </button>
                @if(request()->hasAny(['q', 'category_id', 'brand_id', 'status', 'low_stock']))
                    <a href="{{ route('admin.products.index') }}" class="p-2.5 text-rose-600 hover:bg-rose-50 rounded-xl transition font-bold" title="Clear Filters">
                        <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Products Table & Bulk Action Wrapper -->
    <form id="bulkForm" action="{{ route('admin.products.bulk-action') }}" method="POST">
        @csrf
        
        <!-- Bulk Action Toolbar (Hidden by default) -->
        <div class="flex items-center gap-4 mb-4 bg-white p-3 rounded-2xl border border-slate-200 shadow-xs hidden" id="bulkActionsBar">
            <span class="text-xs font-bold text-slate-600 px-2"><span id="selectedCount">0</span> selected</span>
            <select name="action" id="bulkActionSelect" class="text-xs p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-electric-500">
                <option value="">Choose bulk action...</option>
                <option value="publish">Publish</option>
                <option value="unpublish">Unpublish</option>
                <option value="feature">Feature</option>
                <option value="unfeature">Remove Feature</option>
                <option value="delete">Delete Selected</option>
                <option value="change_price">Change Retail Price</option>
                <option value="change_category">Change Category</option>
                <option value="change_stock">Change Stock Quantity</option>
            </select>
            <!-- Hidden inputs for prompt values -->
            <input type="hidden" name="price_modifier" id="priceModifier">
            <input type="hidden" name="bulk_category_id" id="bulkCategoryId">
            <input type="hidden" name="bulk_stock" id="bulkStock">

            <button type="button" onclick="executeBulkAction()" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-lg transition">Apply</button>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-black text-[10px]">
                        <tr>
                            <th class="py-4 pl-6 pr-2 w-10">
                                <input type="checkbox" id="selectAll" class="rounded border-slate-300 text-electric-600 focus:ring-electric-500">
                            </th>
                        <th class="py-4 px-6">Product Details</th>
                        <th class="py-4 px-4">Category / Brand</th>
                        <th class="py-4 px-4">Retail Price</th>
                        <th class="py-4 px-4">Stock Level</th>
                        <th class="py-4 px-4">Status</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($products as $prod)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 pl-6 pr-2">
                                <input type="checkbox" name="product_ids[]" value="{{ $prod->id }}" class="prod-checkbox rounded border-slate-300 text-electric-600 focus:ring-electric-500">
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <img loading="lazy" src="{{ $prod->primary_image_url }}" 
                                        alt="{{ $prod->name }}" 
                                        class="w-12 h-12 object-contain bg-slate-50 border border-slate-200 rounded-xl p-1 flex-shrink-0"
                                    >
                                    <div class="space-y-0.5">
                                        <a href="{{ route('shop.show', $prod->slug) }}" target="_blank" class="font-bold text-slate-900 hover:text-electric-600 line-clamp-1">
                                            {{ $prod->name }}
                                        </a>
                                        <div class="flex items-center gap-2 flex-wrap font-mono text-[10px] text-slate-400">
                                            <span>SKU: {{ $prod->sku }}</span>
                                            @if($prod->model_number)
                                                <span class="text-slate-300">•</span>
                                                <span class="text-slate-600">Model: {{ $prod->model_number }}</span>
                                            @endif
                                        </div>
                                        <div class="flex items-center gap-1 pt-0.5">
                                            @if($prod->is_best_seller)
                                                <span class="px-1.5 py-0.2 rounded bg-amber-50 text-amber-700 font-bold text-[9px] border border-amber-200">Best Seller</span>
                                            @endif
                                            @if($prod->is_new_arrival)
                                                <span class="px-1.5 py-0.2 rounded bg-indigo-50 text-indigo-700 font-bold text-[9px] border border-indigo-200">New Arrival</span>
                                            @endif
                                            @if($prod->is_deal)
                                                <span class="px-1.5 py-0.2 rounded bg-rose-50 text-rose-700 font-bold text-[9px] border border-rose-200">Deal</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4 text-slate-600 font-medium">
                                <div class="font-bold text-slate-800">{{ $prod->category->name }}</div>
                                @if($prod->subcategory)
                                    <div class="text-[10px] text-slate-500 font-normal">↳ {{ $prod->subcategory->name }}</div>
                                @endif
                                <div class="text-[10px] text-slate-400">{{ $prod->brand ? $prod->brand->name : 'Soket Plus' }}</div>
                            </td>
                            <td class="py-4 px-4 font-black text-slate-900">
                                ৳{{ number_format($prod->price, 2) }}
                                @if($prod->compare_at_price)
                                    <span class="block text-[10px] text-slate-400 line-through">৳{{ number_format($prod->compare_at_price, 2) }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                @if($prod->stock_quantity <= $prod->low_stock_threshold)
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-rose-100 text-rose-800">
                                        {{ $prod->stock_quantity }} Low
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        {{ $prod->stock_quantity }} In Stock
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $prod->is_active ? 'bg-blue-50 text-blue-700' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $prod->is_active ? 'Active' : 'Draft' }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <button type="submit" form="dup-form-{{ $prod->id }}" class="p-2 text-slate-600 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition" title="Duplicate Product">
                                        <i data-lucide="copy" class="w-4 h-4"></i>
                                    </button>
                                    <a href="{{ route('admin.products.edit', $prod->id) }}" class="p-2 text-slate-600 hover:text-electric-600 hover:bg-electric-50 rounded-lg transition" title="Edit Product">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </a>
                                    <button type="submit" form="del-form-{{ $prod->id }}" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Delete Product">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>

                                    <!-- Hidden forms for duplicate and delete to avoid nested form tags within bulkForm -->
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-200">
            {{ $products->links() }}
        </div>
    </div>
    </form>

    <!-- Hidden separate forms for row actions (HTML prohibits nested forms) -->
    @foreach($products as $prod)
        <form id="dup-form-{{ $prod->id }}" action="{{ route('admin.products.duplicate', $prod->id) }}" method="POST" class="hidden">
            @csrf
        </form>
        <form id="del-form-{{ $prod->id }}" action="{{ route('admin.products.destroy', $prod->id) }}" method="POST" class="hidden" onsubmit="return confirm('Delete this product?');">
            @csrf
            @method('DELETE')
        </form>
    @endforeach



</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.prod-checkbox');
        const bulkBar = document.getElementById('bulkActionsBar');
        const selectedCount = document.getElementById('selectedCount');

        function updateBulkBar() {
            const count = document.querySelectorAll('.prod-checkbox:checked').length;
            selectedCount.textContent = count;
            if (count > 0) {
                bulkBar.classList.remove('hidden');
                bulkBar.classList.add('flex');
            } else {
                bulkBar.classList.add('hidden');
                bulkBar.classList.remove('flex');
            }
        }

        selectAll.addEventListener('change', (e) => {
            checkboxes.forEach(cb => cb.checked = e.target.checked);
            updateBulkBar();
        });

        checkboxes.forEach(cb => {
            cb.addEventListener('change', () => {
                const count = document.querySelectorAll('.prod-checkbox:checked').length;
                selectAll.checked = count === checkboxes.length;
                updateBulkBar();
            });
        });
    });

    function executeBulkAction() {
        const action = document.getElementById('bulkActionSelect').value;
        if (!action) {
            alert('Please select an action.');
            return;
        }

        if (action === 'delete') {
            if(!confirm('Are you sure you want to delete the selected products?')) return;
        } else if (action === 'change_price') {
            const val = prompt('Enter new flat retail price (৳):');
            if(val === null || val === '') return;
            document.getElementById('priceModifier').value = val;
        } else if (action === 'change_category') {
            // Quick prompt for category ID, in real app could be a nice modal
            const val = prompt('Enter the ID of the new Category:');
            if(val === null || val === '') return;
            document.getElementById('bulkCategoryId').value = val;
        } else if (action === 'change_stock') {
            const val = prompt('Enter new stock quantity for selected products:');
            if(val === null || val === '') return;
            document.getElementById('bulkStock').value = val;
        }

        document.getElementById('bulkForm').submit();
    }
</script>
@endsection
