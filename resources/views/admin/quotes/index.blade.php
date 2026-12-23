@extends('layouts.admin')

@section('page_title', 'Contractor B2B Quote Requests')

@section('content')
<div class="space-y-6">

    <div>
        <h2 class="text-xl font-black text-slate-900 tracking-tight">Contractor Quotation Inquiries</h2>
        <p class="text-xs text-slate-500">Commercial projects, high-rise residential installations, and factory wholesale requests.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <table class="w-full text-xs text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-black text-[10px]">
                <tr>
                    <th class="py-4 px-6">Contractor / Company</th>
                    <th class="py-4 px-4">Contact</th>
                    <th class="py-4 px-4">Target Product / Sizing</th>
                    <th class="py-4 px-4">Est. Qty</th>
                    <th class="py-4 px-4">Status</th>
                    <th class="py-4 px-6 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($quotes as $q)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6">
                            <div class="font-bold text-slate-900">{{ $q->customer_name }}</div>
                            <div class="text-[11px] text-electric-600 font-semibold">{{ $q->company_name ?: 'Individual Contractor' }}</div>
                        </td>
                        <td class="py-4 px-4 text-slate-600">
                            <div>{{ $q->phone }}</div>
                            <div class="text-[10px] text-slate-400">{{ $q->email }}</div>
                        </td>
                        <td class="py-4 px-4">
                            @if($q->product)
                                <span class="font-bold text-slate-800 line-clamp-1">{{ $q->product->name }}</span>
                            @else
                                <span class="text-slate-400">General Project Inquiry</span>
                            @endif
                            <div class="text-[10px] text-slate-400">{{ $q->project_type }}</div>
                        </td>
                        <td class="py-4 px-4 font-black text-slate-900">
                            {{ $q->estimated_quantity }} units
                        </td>
                        <td class="py-4 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $q->status === 'pending' ? 'bg-amber-100 text-amber-800' : ($q->status === 'converted' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700') }}">
                                {{ strtoupper($q->status) }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <a href="{{ route('admin.quotes.show', $q->id) }}" class="px-3 py-1.5 bg-slate-100 hover:bg-electric-50 hover:text-electric-600 rounded-lg text-slate-700 font-bold transition">
                                Review
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-10 text-slate-500">No quotation requests logged yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4 border-t border-slate-200">
            {{ $quotes->links() }}
        </div>
    </div>

</div>
@endsection
