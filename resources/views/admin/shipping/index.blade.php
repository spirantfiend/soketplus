@extends('layouts.admin')

@section('page_title', 'Shipping & Delivery Configuration')

@section('content')
<div class="space-y-8" x-data="{ showCreateModal: false, editingMethod: null }">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Shipping Zones & Logistics Rates</h2>
            <p class="text-xs text-slate-500">Configure courier dispatch rates (Steadfast, RedX, Pathao), delivery timeframes, and free shipping order thresholds.</p>
        </div>
        <button 
            type="button" 
            @click="showCreateModal = true" 
            class="px-4 py-2.5 bg-electric-600 hover:bg-electric-700 text-white font-bold text-xs rounded-xl transition flex items-center gap-1.5 shadow-md"
        >
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Add Delivery Method</span>
        </button>
    </div>

    <!-- Shipping Methods Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <table class="w-full text-xs text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-black text-[10px]">
                <tr>
                    <th class="py-4 px-6">Method Name</th>
                    <th class="py-4 px-4">Standard Rate</th>
                    <th class="py-4 px-4">Estimated Delivery</th>
                    <th class="py-4 px-4">Free Shipping On</th>
                    <th class="py-4 px-4">Status</th>
                    <th class="py-4 px-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($methods as $m)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6">
                            <div class="font-bold text-slate-900">{{ $m->name }}</div>
                            <div class="text-[10px] text-slate-400">{{ $m->description ?: 'No additional notes' }}</div>
                        </td>
                        <td class="py-4 px-4 font-black text-slate-900">
                            {{ $m->cost > 0 ? '৳' . number_format($m->cost, 2) : 'FREE' }}
                        </td>
                        <td class="py-4 px-4 font-medium text-slate-700">
                            {{ $m->estimated_delivery }}
                        </td>
                        <td class="py-4 px-4">
                            @if($m->min_order_free)
                                <span class="text-emerald-700 font-bold">Orders ≥ ৳{{ number_format($m->min_order_free, 0) }}</span>
                            @else
                                <span class="text-slate-400 italic">No Free Threshold</span>
                            @endif
                        </td>
                        <td class="py-4 px-4">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $m->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                {{ $m->is_active ? 'Active' : 'Disabled' }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-2">
                                <form action="{{ route('admin.shipping.toggle', $m->id) }}" method="POST">
                                    @csrf
                                    <button 
                                        type="submit" 
                                        title="{{ $m->is_active ? 'Disable method' : 'Enable method' }}" 
                                        class="p-1.5 rounded-lg border {{ $m->is_active ? 'border-amber-200 text-amber-600 hover:bg-amber-50' : 'border-emerald-200 text-emerald-600 hover:bg-emerald-50' }} transition"
                                    >
                                        <i data-lucide="{{ $m->is_active ? 'eye-off' : 'check' }}" class="w-4 h-4"></i>
                                    </button>
                                </form>
                                <button 
                                    type="button" 
                                    @click="editingMethod = {{ json_encode($m) }}"
                                    class="p-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 transition"
                                >
                                    <i data-lucide="edit-2" class="w-4 h-4"></i>
                                </button>
                                <form action="{{ route('admin.shipping.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Delete shipping method?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg border border-rose-200 text-rose-500 hover:bg-rose-50 transition">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-400">
                            No shipping methods configured yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Create Modal -->
    <div x-show="showCreateModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-5 shadow-2xl border border-slate-100" @click.away="showCreateModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-sm font-black text-slate-900 flex items-center gap-2">
                    <i data-lucide="truck" class="w-4 h-4 text-electric-600"></i>
                    <span>Add Delivery Method</span>
                </h3>
                <button type="button" @click="showCreateModal = false" class="p-1 text-slate-400 hover:text-slate-700">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('admin.shipping.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Method Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Inside Dhaka Standard Delivery" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Shipping Cost (৳) *</label>
                        <input type="number" step="0.01" name="cost" required placeholder="60.00" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Estimated Delivery *</label>
                        <input type="text" name="estimated_delivery" required placeholder="e.g. 24-48 Hours" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Free Shipping Threshold (৳, optional)</label>
                    <input type="number" step="0.01" name="min_order_free" placeholder="e.g. 3000 (leaves free for orders over ৳3000)" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Description / Courier Service</label>
                    <input type="text" name="description" placeholder="e.g. Steadfast / RedX courier delivery" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500">
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="create_active" value="1" checked class="w-4 h-4 rounded text-electric-600">
                    <label for="create_active" class="text-xs font-bold text-slate-700">Active and available for checkout immediately</label>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="showCreateModal = false" class="px-4 py-2 border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-electric-600 text-white rounded-xl text-xs font-bold hover:bg-electric-700">Create Method</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div x-show="editingMethod" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-5 shadow-2xl border border-slate-100" @click.away="editingMethod = null">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-sm font-black text-slate-900 flex items-center gap-2">
                    <i data-lucide="edit-3" class="w-4 h-4 text-electric-600"></i>
                    <span>Edit Delivery Method</span>
                </h3>
                <button type="button" @click="editingMethod = null" class="p-1 text-slate-400 hover:text-slate-700">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form :action="'{{ url('admin/shipping') }}/' + (editingMethod ? editingMethod.id : '')" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Method Name *</label>
                    <input type="text" name="name" :value="editingMethod?.name" required class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Shipping Cost (৳) *</label>
                        <input type="number" step="0.01" name="cost" :value="editingMethod?.cost" required class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Estimated Delivery *</label>
                        <input type="text" name="estimated_delivery" :value="editingMethod?.estimated_delivery" required class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Free Shipping Threshold (৳, optional)</label>
                    <input type="number" step="0.01" name="min_order_free" :value="editingMethod?.min_order_free" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Description / Courier Service</label>
                    <input type="text" name="description" :value="editingMethod?.description" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500">
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="edit_active" value="1" :checked="editingMethod?.is_active" class="w-4 h-4 rounded text-electric-600">
                    <label for="edit_active" class="text-xs font-bold text-slate-700">Active and available in customer checkout</label>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="editingMethod = null" class="px-4 py-2 border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-electric-600 text-white rounded-xl text-xs font-bold hover:bg-electric-700">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
