@extends('layouts.app')

@section('title', 'Request Return — Soket Plus')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Request Return for Order #{{ $order->order_number }}</h1>
        <a href="{{ route('account.orders') }}" class="text-xs font-bold text-slate-600 hover:text-electric-600">Back to Orders</a>
    </div>

    <form action="{{ route('account.order.return', $order->id) }}" method="POST" class="space-y-8">
        @csrf

        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-6">
            <h2 class="text-lg font-black text-slate-900 tracking-tight">Select Items to Return</h2>
            
            <div class="space-y-4">
                @foreach($order->items as $index => $item)
                    <div class="flex items-start gap-4 p-4 border border-slate-200 rounded-xl bg-slate-50">
                        <input type="checkbox" name="items[{{ $index }}][item_id]" value="{{ $item->id }}" class="mt-1.5 w-5 h-5 text-electric-600 border-slate-300 rounded focus:ring-electric-500">
                        
                        <div class="flex-1 space-y-3">
                            <div class="flex gap-4">
                                <img src="{{ $item->product->primaryImage ? asset($item->product->primaryImage->image_path) : asset('images/products/switch.svg') }}" class="w-16 h-16 rounded-lg object-contain bg-white border border-slate-200 p-1">
                                <div>
                                    <div class="font-bold text-slate-900 text-sm">{{ $item->product_name }}</div>
                                    <div class="text-xs text-slate-500">Purchased Qty: {{ $item->quantity }} | Price: ৳{{ number_format($item->unit_price, 2) }}</div>
                                </div>
                            </div>
                            
                            <div class="grid sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Return Qty *</label>
                                    <input type="number" name="items[{{ $index }}][quantity]" value="{{ $item->quantity }}" max="{{ $item->quantity }}" min="1" class="w-full text-xs p-2 border border-slate-300 rounded-lg">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Specific Item Reason (Optional)</label>
                                    <input type="text" name="items[{{ $index }}][reason]" placeholder="e.g. Broken switch" class="w-full text-xs p-2 border border-slate-300 rounded-lg">
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @error('items') <span class="text-xs text-rose-500 font-bold block">{{ $message }}</span> @enderror
        </div>

        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-6">
            <h2 class="text-lg font-black text-slate-900 tracking-tight">Return Details</h2>
            
            <div class="grid gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Primary Reason for Return *</label>
                    <select name="reason" required class="w-full text-xs p-3 border border-slate-300 rounded-xl">
                        <option value="">Select a reason...</option>
                        <option value="Wrong Product">Wrong Product</option>
                        <option value="Defective / Damaged">Defective / Damaged</option>
                        <option value="Not as Described">Not as Described</option>
                        <option value="Other">Other</option>
                    </select>
                    @error('reason') <span class="text-xs text-rose-500 font-bold block mt-1">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Additional Notes</label>
                    <textarea name="customer_notes" rows="3" placeholder="Please provide any additional details..." class="w-full text-xs p-3 border border-slate-300 rounded-xl"></textarea>
                </div>
            </div>
        </div>

        <button type="submit" class="w-full py-4 bg-electric-600 hover:bg-electric-700 text-white rounded-xl font-bold text-sm shadow-md transition">
            Submit Return Request
        </button>

    </form>
</div>
@endsection
