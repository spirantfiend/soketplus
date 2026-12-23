@extends('layouts.admin')

@section('title', 'Return Request Details')

@section('content')
<div class="px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.returns.index') }}" class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-500 hover:text-electric-600 transition shadow-xs">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <h1 class="text-2xl font-black text-slate-900">Return Details <span class="text-slate-400">#RET-{{ str_pad($return->id, 5, '0', STR_PAD_LEFT) }}</span></h1>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs space-y-6">
                <h2 class="text-lg font-black text-slate-900">Items to Return</h2>
                <div class="divide-y divide-slate-100">
                    @foreach($return->items as $item)
                        <div class="py-4 flex gap-4">
                            <img src="{{ $item->orderItem->product->primaryImage ? asset($item->orderItem->product->primaryImage->image_path) : asset('images/products/switch.svg') }}" class="w-16 h-16 rounded-xl border border-slate-200 p-1 object-contain">
                            <div>
                                <div class="font-bold text-slate-900">{{ $item->orderItem->product_name }}</div>
                                <div class="text-sm text-slate-500">Return Qty: <strong class="text-electric-600">{{ $item->quantity }}</strong> / {{ $item->orderItem->quantity }}</div>
                                @if($item->reason)
                                    <div class="mt-1 text-xs text-rose-600 font-medium">Item Reason: {{ $item->reason }}</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs space-y-4">
                <h2 class="text-lg font-black text-slate-900">Customer Notes</h2>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <div class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Primary Reason</div>
                        <div class="font-bold text-slate-900">{{ $return->reason }}</div>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Additional Notes</div>
                        <div class="text-slate-700 italic">{{ $return->customer_notes ?: 'No notes provided.' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-slate-900 p-6 rounded-3xl text-white shadow-xs">
                <h2 class="text-lg font-black mb-4">Update Return Status</h2>
                
                <form action="{{ route('admin.returns.status', $return->id) }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <div>
                        <label class="block text-xs font-bold text-slate-400 mb-1">Status</label>
                        <select name="status" class="w-full text-sm p-3 bg-slate-800 border-slate-700 text-white rounded-xl">
                            <option value="requested" {{ $return->status === 'requested' ? 'selected' : '' }}>Requested</option>
                            <option value="approved" {{ $return->status === 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="processing" {{ $return->status === 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="completed" {{ $return->status === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="rejected" {{ $return->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-400 mb-1">Refund Resolution</label>
                        <select name="refund_type" class="w-full text-sm p-3 bg-slate-800 border-slate-700 text-white rounded-xl">
                            <option value="">Pending / Not Applicable</option>
                            <option value="full" {{ $return->refund_type === 'full' ? 'selected' : '' }}>Full Refund</option>
                            <option value="partial" {{ $return->refund_type === 'partial' ? 'selected' : '' }}>Partial Refund</option>
                            <option value="store_credit" {{ $return->refund_type === 'store_credit' ? 'selected' : '' }}>Store Credit Ready</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-400 mb-1">Refund Amount (৳)</label>
                        <input type="number" step="0.01" name="refund_amount" value="{{ $return->refund_amount }}" class="w-full text-sm p-3 bg-slate-800 border-slate-700 text-white rounded-xl" placeholder="e.g. 500.00">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-400 mb-1">Admin Internal Notes</label>
                        <textarea name="admin_notes" rows="3" class="w-full text-sm p-3 bg-slate-800 border-slate-700 text-white rounded-xl">{{ $return->admin_notes }}</textarea>
                    </div>

                    <button type="submit" class="w-full py-3 bg-electric-600 hover:bg-electric-500 text-white font-bold rounded-xl transition">
                        Update Status
                    </button>
                </form>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs">
                <h2 class="text-sm font-black text-slate-900 mb-4">Original Order Reference</h2>
                <div class="space-y-2 text-sm text-slate-600">
                    <div class="flex justify-between">
                        <span>Order Number:</span>
                        <a href="{{ route('admin.orders.show', $return->order->id) }}" class="font-bold text-electric-600 hover:underline">{{ $return->order->order_number }}</a>
                    </div>
                    <div class="flex justify-between">
                        <span>Customer:</span>
                        <strong class="text-slate-900">{{ $return->user->name }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Order Total:</span>
                        <strong class="text-slate-900">৳{{ number_format($return->order->grand_total, 2) }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
