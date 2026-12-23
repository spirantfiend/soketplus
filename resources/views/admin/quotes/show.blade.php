@extends('layouts.admin')

@section('page_title', 'Contractor Inquiry Details')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Contractor Quote Inquiry</h2>
            <p class="text-xs text-slate-500">Submitted on {{ $quote->created_at->format('M d, Y h:i A') }}</p>
        </div>
        <a href="{{ route('admin.quotes.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition">
            &larr; Back to Quotes
        </a>
    </div>

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6 text-xs">
        
        <div class="grid grid-cols-2 gap-4 pb-4 border-b border-slate-100">
            <div>
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">Applicant / Contractor</span>
                <div class="font-bold text-slate-900 text-sm mt-0.5">{{ $quote->customer_name }}</div>
                <div class="text-electric-600 font-semibold">{{ $quote->company_name ?: 'Contractor / Electrical Firm' }}</div>
            </div>

            <div>
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">Direct Contact</span>
                <div class="font-bold text-slate-900 mt-0.5">Phone: {{ $quote->phone }}</div>
                <div class="text-slate-500">Email: {{ $quote->email }}</div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 pb-4 border-b border-slate-100">
            <div>
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">Target Supply / SKU</span>
                <div class="font-bold text-slate-900 mt-0.5">
                    {{ $quote->product ? $quote->product->name : 'General Switchboard Bill of Materials' }}
                </div>
            </div>

            <div>
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">Estimated Quantity</span>
                <div class="font-black text-slate-900 text-base mt-0.5">{{ $quote->estimated_quantity }} units</div>
            </div>
        </div>

        <div>
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">Project Requirements & Scope</span>
            <div class="mt-2 p-4 bg-slate-50 rounded-2xl border border-slate-100 whitespace-pre-line leading-relaxed text-slate-700">
                {{ $quote->project_details }}
            </div>
        </div>

        <!-- Admin Processing Form -->
        <form action="{{ route('admin.quotes.update-status', $quote->id) }}" method="POST" class="pt-4 border-t border-slate-100 space-y-4">
            @csrf

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Inquiry Status</label>
                    <select name="status" class="w-full p-2.5 border border-slate-300 rounded-xl font-bold">
                        <option value="pending" {{ $quote->status === 'pending' ? 'selected' : '' }}>Pending Verification</option>
                        <option value="contacted" {{ $quote->status === 'contacted' ? 'selected' : '' }}>Contacted Engineer</option>
                        <option value="quoted" {{ $quote->status === 'quoted' ? 'selected' : '' }}>Formal Quotation Sent</option>
                        <option value="converted" {{ $quote->status === 'converted' ? 'selected' : '' }}>Converted to Order</option>
                        <option value="closed" {{ $quote->status === 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Internal Notes</label>
                    <input type="text" name="admin_notes" value="{{ old('admin_notes', $quote->admin_notes) }}" placeholder="e.g. Offered 18% volume discount on Schneider Acti9" class="w-full p-2.5 border border-slate-300 rounded-xl">
                </div>
            </div>

            <div>
                <button type="submit" class="px-6 py-2.5 bg-electric-600 hover:bg-electric-700 text-white rounded-xl font-bold transition">
                    Update Inquiry Status
                </button>
            </div>
        </form>

    </div>

</div>
@endsection
