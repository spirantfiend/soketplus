@extends('layouts.admin')

@section('page_title', 'Courier API Configuration')

@section('content')
<div class="space-y-8" x-data="{ showCreateModal: false, editingCourier: null }">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Courier API Providers</h2>
            <p class="text-xs text-slate-500">Manage delivery partners and their API credentials for automated dispatching.</p>
        </div>
        <button 
            type="button" 
            @click="showCreateModal = true" 
            class="px-4 py-2.5 bg-electric-600 hover:bg-electric-700 text-white font-bold text-xs rounded-xl transition flex items-center gap-1.5 shadow-md"
        >
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Add Courier</span>
        </button>
    </div>

    <!-- Couriers Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <table class="w-full text-xs text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-black text-[10px]">
                <tr>
                    <th class="py-4 px-6">Courier Name</th>
                    <th class="py-4 px-4">API Code</th>
                    <th class="py-4 px-4">Credentials Status</th>
                    <th class="py-4 px-4">Status</th>
                    <th class="py-4 px-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($couriers as $courier)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6 font-bold text-slate-900">
                            {{ $courier->name }}
                        </td>
                        <td class="py-4 px-4 font-mono text-slate-600 text-[10px]">
                            {{ $courier->api_code }}
                        </td>
                        <td class="py-4 px-4">
                            @if($courier->api_key)
                                <span class="text-emerald-600 font-bold"><i data-lucide="check-circle" class="w-3 h-3 inline"></i> Configured</span>
                            @else
                                <span class="text-amber-600 font-bold"><i data-lucide="alert-circle" class="w-3 h-3 inline"></i> Missing Keys</span>
                            @endif
                        </td>
                        <td class="py-4 px-4">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $courier->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                {{ $courier->is_active ? 'Active' : 'Disabled' }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-2">
                                <button 
                                    type="button" 
                                    @click="editingCourier = {{ json_encode($courier) }}"
                                    class="p-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 transition"
                                    title="Edit Courier"
                                >
                                    <i data-lucide="edit-2" class="w-4 h-4"></i>
                                </button>
                                <form action="{{ route('admin.couriers.destroy', $courier) }}" method="POST" onsubmit="return confirm('Delete this courier provider?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg border border-rose-200 text-rose-500 hover:bg-rose-50 transition" title="Delete">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-slate-400">
                            No courier providers configured yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Create Modal -->
    <div x-show="showCreateModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-5 shadow-2xl border border-slate-100" @click.away="showCreateModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-sm font-black text-slate-900 flex items-center gap-2">
                    <i data-lucide="truck" class="w-4 h-4 text-electric-600"></i>
                    <span>Add Courier API</span>
                </h3>
                <button type="button" @click="showCreateModal = false" class="p-1 text-slate-400 hover:text-slate-700">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('admin.couriers.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Provider Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Steadfast Courier" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">API Code *</label>
                    <input type="text" name="api_code" required placeholder="e.g. steadfast, pathao" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500">
                    <p class="text-[10px] text-slate-500 mt-1">This connects to the internal API driver class.</p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">API Key (Optional)</label>
                    <input type="text" name="api_key" placeholder="Enter API Key" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500 font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">API Secret / Password (Optional)</label>
                    <input type="password" name="api_secret" placeholder="Enter Secret Key" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500 font-mono">
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="create_active" value="1" checked class="w-4 h-4 rounded text-electric-600">
                    <label for="create_active" class="text-xs font-bold text-slate-700">Active</label>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="showCreateModal = false" class="px-4 py-2 border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-electric-600 text-white rounded-xl text-xs font-bold hover:bg-electric-700">Save Courier</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div x-show="editingCourier" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-5 shadow-2xl border border-slate-100" @click.away="editingCourier = null">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-sm font-black text-slate-900 flex items-center gap-2">
                    <i data-lucide="edit-3" class="w-4 h-4 text-electric-600"></i>
                    <span>Edit Courier</span>
                </h3>
                <button type="button" @click="editingCourier = null" class="p-1 text-slate-400 hover:text-slate-700">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form :action="'{{ url('admin/couriers') }}/' + (editingCourier ? editingCourier.id : '')" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Provider Name *</label>
                    <input type="text" name="name" :value="editingCourier?.name" required class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">API Code *</label>
                    <input type="text" name="api_code" :value="editingCourier?.api_code" required class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">API Key (Optional)</label>
                    <input type="text" name="api_key" :value="editingCourier?.api_key" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500 font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">API Secret (Optional)</label>
                    <input type="password" name="api_secret" placeholder="Leave blank to keep unchanged" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500 font-mono">
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="edit_active" value="1" :checked="editingCourier?.is_active" class="w-4 h-4 rounded text-electric-600">
                    <label for="edit_active" class="text-xs font-bold text-slate-700">Active</label>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="editingCourier = null" class="px-4 py-2 border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-electric-600 text-white rounded-xl text-xs font-bold hover:bg-electric-700">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
