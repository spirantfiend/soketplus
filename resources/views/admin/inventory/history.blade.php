@extends('layouts.admin')

@section('page_title', 'Stock Ledger History')

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Stock Ledger History</h2>
            <p class="text-xs text-slate-500">
                Viewing movement log for: <strong class="text-slate-700">{{ $product->name }}</strong> (SKU: {{ $product->sku }})
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.inventory.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition flex items-center gap-2">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Back to Inventory</span>
            </a>
        </div>
    </div>

    <!-- Current Stock Snapshot -->
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs flex flex-col justify-center items-center">
            <span class="text-[10px] uppercase font-bold text-slate-500 mb-1">Physical Stock</span>
            <span class="text-3xl font-black text-slate-900">{{ $product->physical_stock }}</span>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs flex flex-col justify-center items-center">
            <span class="text-[10px] uppercase font-bold text-slate-500 mb-1">Reserved Stock</span>
            <span class="text-3xl font-black text-amber-600">{{ $product->reserved_stock }}</span>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs flex flex-col justify-center items-center bg-electric-50 border-electric-100">
            <span class="text-[10px] uppercase font-bold text-electric-600 mb-1">Available to Sell</span>
            <span class="text-3xl font-black text-electric-700">{{ $product->available_stock }}</span>
        </div>
    </div>

    <!-- Ledger Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <table class="w-full text-xs text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-black text-[10px]">
                <tr>
                    <th class="py-4 px-6">Date / Time</th>
                    <th class="py-4 px-4">Type</th>
                    <th class="py-4 px-4 text-center">Qty Change</th>
                    <th class="py-4 px-4 text-center">Previous ➝ New</th>
                    <th class="py-4 px-4">Ref #</th>
                    <th class="py-4 px-4">User</th>
                    <th class="py-4 px-6">Notes</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($movements as $mov)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="py-4 px-6 text-slate-600">
                            {{ $mov->created_at->format('M d, Y h:i A') }}
                        </td>
                        <td class="py-4 px-4 font-bold uppercase text-[10px]">
                            @if($mov->type === 'purchase') <span class="text-electric-600">Purchase</span>
                            @elseif($mov->type === 'sale') <span class="text-rose-600">Sale Deduct</span>
                            @elseif($mov->type === 'return') <span class="text-emerald-600">Return Add</span>
                            @elseif($mov->type === 'damage') <span class="text-orange-600">Damaged</span>
                            @elseif($mov->type === 'reserve') <span class="text-amber-600">Reserved</span>
                            @else <span class="text-slate-600">Manual</span>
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
                        <td class="py-4 px-4 text-slate-600 font-mono text-[10px]">
                            {{ $mov->reference_number ?? '-' }}
                        </td>
                        <td class="py-4 px-4 text-slate-600">
                            {{ $mov->admin ? $mov->admin->name : 'System' }}
                        </td>
                        <td class="py-4 px-6 text-slate-500 italic max-w-xs truncate" title="{{ $mov->notes }}">
                            {{ $mov->notes ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-slate-400 font-bold">No movement history for this product.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4 border-t border-slate-200">
            {{ $movements->links() }}
        </div>
    </div>
</div>
@endsection
