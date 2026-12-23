@extends('layouts.admin')

@section('title', 'Returns & Refunds Management')

@section('content')
<div class="px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-black text-slate-900">Returns & Refunds</h1>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <table class="w-full text-left text-sm border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500 font-bold">
                    <th class="p-4">Return ID</th>
                    <th class="p-4">Order #</th>
                    <th class="p-4">Customer</th>
                    <th class="p-4">Reason</th>
                    <th class="p-4">Status</th>
                    <th class="p-4 text-right">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($returns as $return)
                    <tr class="hover:bg-slate-50 transition cursor-pointer" onclick="window.location='{{ route('admin.returns.show', $return->id) }}'">
                        <td class="p-4 font-bold text-slate-900">RET-{{ str_pad($return->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td class="p-4 font-mono text-electric-600 font-bold">{{ $return->order->order_number }}</td>
                        <td class="p-4 text-slate-700">{{ $return->user->name }}</td>
                        <td class="p-4 text-slate-500">{{ $return->reason }}</td>
                        <td class="p-4">
                            <span class="px-2.5 py-1 text-[10px] uppercase tracking-wider font-bold rounded-md
                                {{ $return->status === 'requested' ? 'bg-amber-100 text-amber-800' : '' }}
                                {{ $return->status === 'approved' ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $return->status === 'processing' ? 'bg-purple-100 text-purple-800' : '' }}
                                {{ $return->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                {{ $return->status === 'rejected' ? 'bg-rose-100 text-rose-800' : '' }}
                            ">
                                {{ $return->status }}
                            </span>
                        </td>
                        <td class="p-4 text-right text-slate-500 text-xs">{{ $return->created_at->format('M d, Y g:i A') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-slate-500">No return requests found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($returns->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50">
                {{ $returns->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
