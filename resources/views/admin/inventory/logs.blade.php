@extends('layouts.admin')

@section('page_title', 'Global Inventory Log')

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Global Inventory Log</h2>
            <p class="text-xs text-slate-500">
                A complete audit trail of every stock adjustment across the entire warehouse.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.inventory.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition flex items-center gap-2">
                <i data-lucide="layers" class="w-4 h-4"></i>
                <span>Inventory Overview</span>
            </a>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white p-4 rounded-3xl border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('admin.inventory.logs') }}" class="flex flex-col md:flex-row gap-3">
            <div class="flex-1 relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Search by product name or SKU..." 
                    class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-bold text-slate-900 focus:outline-hidden focus:ring-2 focus:ring-electric-500 focus:bg-white transition"
                >
            </div>

            <div class="flex flex-wrap sm:flex-nowrap gap-2">
                <select 
                    name="type" 
                    class="px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-bold text-slate-700 focus:outline-hidden focus:ring-2 focus:ring-electric-500"
                    onchange="this.form.submit()"
                >
                    <option value="">All Reasons</option>
                    <option value="purchase" {{ request('type') === 'purchase' ? 'selected' : '' }}>Purchase</option>
                    <option value="sale" {{ request('type') === 'sale' ? 'selected' : '' }}>Sale</option>
                    <option value="return" {{ request('type') === 'return' ? 'selected' : '' }}>Return</option>
                    <option value="damage" {{ request('type') === 'damage' ? 'selected' : '' }}>Damage</option>
                    <option value="manual" {{ request('type') === 'manual' ? 'selected' : '' }}>Correction / Manual</option>
                    <option value="reserve" {{ request('type') === 'reserve' ? 'selected' : '' }}>Reserve</option>
                </select>

                <button type="submit" class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-2xl transition">
                    Filter
                </button>

                @if(request()->hasAny(['search', 'type']))
                    <a href="{{ route('admin.inventory.logs') }}" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs rounded-2xl transition flex items-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Ledger Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <table class="w-full text-xs text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-black text-[10px]">
                <tr>
                    <th class="py-4 px-6">Date / Time</th>
                    <th class="py-4 px-6">Product / SKU</th>
                    <th class="py-4 px-4">Reason (Type)</th>
                    <th class="py-4 px-4 text-center">Adjustment</th>
                    <th class="py-4 px-4 text-center">Prev ➝ New</th>
                    <th class="py-4 px-4">Admin / User</th>
                    <th class="py-4 px-6">Notes / Ref</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($logs as $mov)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="py-4 px-6 text-slate-600">
                            {{ $mov->created_at->format('M d, Y h:i A') }}
                        </td>
                        <td class="py-4 px-6">
                            <a href="{{ route('admin.products.edit', $mov->product_id) }}" class="font-bold text-slate-900 hover:text-electric-600 transition truncate block max-w-[200px]" title="{{ $mov->product->name ?? 'Unknown' }}">
                                {{ $mov->product->name ?? 'Unknown Product' }}
                            </a>
                            <span class="inline-block font-mono text-[10px] text-slate-500 uppercase">
                                {{ $mov->product->sku ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="py-4 px-4 font-bold uppercase text-[10px]">
                            @if($mov->type === 'purchase') <span class="text-electric-600">Purchase</span>
                            @elseif($mov->type === 'sale') <span class="text-rose-600">Sale</span>
                            @elseif($mov->type === 'return') <span class="text-emerald-600">Return</span>
                            @elseif($mov->type === 'damage') <span class="text-orange-600">Damage</span>
                            @elseif($mov->type === 'reserve') <span class="text-amber-600">Reserve</span>
                            @else <span class="text-slate-600">Correction (Manual)</span>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-center font-black text-sm">
                            @if($mov->quantity > 0)
                                <span class="text-emerald-600">+{{ $mov->quantity }}</span>
                            @elseif($mov->quantity < 0)
                                <span class="text-rose-600">{{ $mov->quantity }}</span>
                            @else
                                <span class="text-slate-400">0</span>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-center font-mono text-[11px] text-slate-600">
                            {{ $mov->previous_stock }} &rarr; <span class="font-bold text-slate-900">{{ $mov->new_stock }}</span>
                        </td>
                        <td class="py-4 px-4 text-slate-600">
                            {{ $mov->admin ? $mov->admin->name : 'System' }}
                        </td>
                        <td class="py-4 px-6 text-slate-500">
                            @if($mov->reference_number)
                                <div class="font-mono text-[10px] text-slate-400 mb-0.5">Ref: {{ $mov->reference_number }}</div>
                            @endif
                            <div class="italic max-w-[200px] truncate" title="{{ $mov->notes }}">
                                {{ $mov->notes ?? '-' }}
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-slate-400 font-bold">No global inventory logs found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4 border-t border-slate-200">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection
