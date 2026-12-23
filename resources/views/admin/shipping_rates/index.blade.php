@extends('layouts.admin')

@section('page_title', 'Rates for ' . $shippingZone->name)

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.shipping-zones.index') }}" class="text-xs font-bold text-electric-600 hover:text-electric-700 flex items-center gap-1">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        Back to Shipping Zones
    </a>
</div>

<div class="space-y-8" x-data="{ showCreateModal: false, editingRate: null }">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Shipping Rates: {{ $shippingZone->name }}</h2>
            <p class="text-xs text-slate-500">Configure weight or price-based rates for this zone.</p>
        </div>
        <button 
            type="button" 
            @click="showCreateModal = true" 
            class="px-4 py-2.5 bg-electric-600 hover:bg-electric-700 text-white font-bold text-xs rounded-xl transition flex items-center gap-1.5 shadow-md"
        >
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Add Rate</span>
        </button>
    </div>

    <!-- Rates Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <table class="w-full text-xs text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-black text-[10px]">
                <tr>
                    <th class="py-4 px-6">Method & Name</th>
                    <th class="py-4 px-4">Condition</th>
                    <th class="py-4 px-4">Rate (Cost)</th>
                    <th class="py-4 px-4">Free Shipping On</th>
                    <th class="py-4 px-4">Status</th>
                    <th class="py-4 px-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($rates as $rate)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6">
                            <div class="font-bold text-slate-900">{{ $rate->method->name }}</div>
                            <div class="text-[10px] text-slate-400">{{ $rate->name ?: 'Standard Rate' }}</div>
                        </td>
                        <td class="py-4 px-4 font-medium text-slate-700">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-50 text-indigo-700 uppercase">{{ $rate->condition_type }}</span>
                            <br>
                            {{ $rate->min_condition }} 
                            @if($rate->max_condition)
                                - {{ $rate->max_condition }}
                            @else
                                and up
                            @endif
                        </td>
                        <td class="py-4 px-4 font-black text-slate-900">
                            ৳{{ number_format($rate->rate, 2) }}
                        </td>
                        <td class="py-4 px-4">
                            @if($rate->free_shipping_threshold)
                                <span class="text-emerald-700 font-bold">Orders ≥ ৳{{ number_format($rate->free_shipping_threshold, 0) }}</span>
                            @else
                                <span class="text-slate-400 italic">No Free Threshold</span>
                            @endif
                        </td>
                        <td class="py-4 px-4">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $rate->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                {{ $rate->is_active ? 'Active' : 'Disabled' }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-2">
                                <button 
                                    type="button" 
                                    @click="editingRate = {{ json_encode($rate) }}"
                                    class="p-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 transition"
                                    title="Edit Rate"
                                >
                                    <i data-lucide="edit-2" class="w-4 h-4"></i>
                                </button>
                                <form action="{{ route('admin.shipping-zones.rates.destroy', [$shippingZone, $rate]) }}" method="POST" onsubmit="return confirm('Delete this rate?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg border border-rose-200 text-rose-500 hover:bg-rose-50 transition" title="Delete Rate">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-400">
                            No rates defined for this zone yet.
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
                    <i data-lucide="calculator" class="w-4 h-4 text-electric-600"></i>
                    <span>Add Shipping Rate</span>
                </h3>
                <button type="button" @click="showCreateModal = false" class="p-1 text-slate-400 hover:text-slate-700">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('admin.shipping-zones.rates.store', $shippingZone) }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Shipping Method *</label>
                        <select name="shipping_method_id" required class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500 bg-white">
                            @foreach($methods as $method)
                                <option value="{{ $method->id }}">{{ $method->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Rate Name (Optional)</label>
                        <input type="text" name="name" placeholder="e.g. 0-2kg" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Condition</label>
                        <select name="condition_type" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500 bg-white">
                            <option value="weight">Weight (kg)</option>
                            <option value="price">Price (৳)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Min (>=) *</label>
                        <input type="number" step="0.01" name="min_condition" value="0" required class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Max (<) (Optional)</label>
                        <input type="number" step="0.01" name="max_condition" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Cost (৳) *</label>
                        <input type="number" step="0.01" name="rate" required class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Free Shipping Min (৳)</label>
                        <input type="number" step="0.01" name="free_shipping_threshold" placeholder="e.g. 5000" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500">
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="create_active" value="1" checked class="w-4 h-4 rounded text-electric-600">
                    <label for="create_active" class="text-xs font-bold text-slate-700">Active</label>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="showCreateModal = false" class="px-4 py-2 border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-electric-600 text-white rounded-xl text-xs font-bold hover:bg-electric-700">Create Rate</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div x-show="editingRate" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-5 shadow-2xl border border-slate-100" @click.away="editingRate = null">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-sm font-black text-slate-900 flex items-center gap-2">
                    <i data-lucide="edit-3" class="w-4 h-4 text-electric-600"></i>
                    <span>Edit Shipping Rate</span>
                </h3>
                <button type="button" @click="editingRate = null" class="p-1 text-slate-400 hover:text-slate-700">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form :action="'{{ url('admin/shipping-zones/' . $shippingZone->id . '/rates') }}/' + (editingRate ? editingRate.id : '')" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Shipping Method *</label>
                        <select name="shipping_method_id" :value="editingRate?.shipping_method_id" required class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500 bg-white">
                            @foreach($methods as $method)
                                <option value="{{ $method->id }}">{{ $method->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Rate Name (Optional)</label>
                        <input type="text" name="name" :value="editingRate?.name" placeholder="e.g. 0-2kg" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Condition</label>
                        <select name="condition_type" :value="editingRate?.condition_type" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500 bg-white">
                            <option value="weight">Weight (kg)</option>
                            <option value="price">Price (৳)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Min (>=) *</label>
                        <input type="number" step="0.01" name="min_condition" :value="editingRate?.min_condition" required class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Max (<) (Optional)</label>
                        <input type="number" step="0.01" name="max_condition" :value="editingRate?.max_condition" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Cost (৳) *</label>
                        <input type="number" step="0.01" name="rate" :value="editingRate?.rate" required class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Free Shipping Min (৳)</label>
                        <input type="number" step="0.01" name="free_shipping_threshold" :value="editingRate?.free_shipping_threshold" placeholder="e.g. 5000" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500">
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="edit_active" value="1" :checked="editingRate?.is_active" class="w-4 h-4 rounded text-electric-600">
                    <label for="edit_active" class="text-xs font-bold text-slate-700">Active</label>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="editingRate = null" class="px-4 py-2 border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-electric-600 text-white rounded-xl text-xs font-bold hover:bg-electric-700">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
