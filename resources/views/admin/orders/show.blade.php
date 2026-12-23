@extends('layouts.admin')

@section('page_title', 'Order #' . $order->order_number)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Header & Print Invoice -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <h2 class="text-xl font-black text-slate-900 tracking-tight">Order #{{ $order->order_number }}</h2>
                <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $order->status_badge_color }}">
                    {{ strtoupper($order->status) }}
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">Placed on {{ $order->created_at->format('M d, Y h:i A') }}</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.orders.invoice', $order->id) }}" target="_blank" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl transition flex items-center gap-1.5 shadow-md">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Print Official Invoice</span>
            </a>
            <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition">
                &larr; Back
            </a>
        </div>
    </div>

    <!-- Main Order Details Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- Left: Items & Customer Details (8 cols) -->
        <div class="lg:col-span-8 space-y-6">
            
            <!-- Items Table -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs space-y-4">
                <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 pb-2 border-b border-slate-100">Ordered Switchgear & Components</h3>
                
                <div class="divide-y divide-slate-100 text-xs">
                    @foreach($order->items as $item)
                        <div class="py-3.5 flex items-center justify-between gap-3 first:pt-0">
                            <div class="flex items-center gap-3">
                                <img loading="lazy" src="{{ $item->product ? $item->product->primary_image_url : asset('images/products/harmony-switch.svg') }}" 
                                    alt="{{ $item->product_name }}" 
                                    class="w-12 h-12 rounded-xl object-contain bg-slate-50 border border-slate-200 p-1 flex-shrink-0"
                                >
                                <div>
                                    <div class="font-bold text-slate-900">{{ $item->product_name }}</div>
                                    @if($item->variant_name)
                                        <div class="text-[11px] text-electric-600 font-semibold">{{ $item->variant_name }}</div>
                                    @endif
                                    <div class="text-[10px] text-slate-400 font-mono">SKU: {{ $item->sku }}</div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="font-bold text-slate-900">৳{{ number_format($item->total_price, 2) }}</div>
                                <div class="text-[10px] text-slate-400">{{ $item->quantity }} × ৳{{ number_format($item->unit_price, 2) }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Financial Calculation -->
                <div class="pt-4 border-t border-slate-100 space-y-1.5 text-xs text-right max-w-xs ml-auto">
                    <div class="flex justify-between text-slate-600">
                        <span>Items Subtotal:</span>
                        <span class="font-bold">৳{{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    @if($order->discount_amount > 0)
                        <div class="flex justify-between text-emerald-600 font-bold">
                            <span>Coupon Discount:</span>
                            <span>-৳{{ number_format($order->discount_amount, 2) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-slate-600">
                        <span>Shipping Delivery:</span>
                        <span class="font-bold">{{ $order->shipping_cost == 0 ? 'FREE' : '৳' . number_format($order->shipping_cost, 2) }}</span>
                    </div>
                    <div class="pt-2 border-t border-slate-200 flex justify-between items-baseline text-sm font-black text-slate-900">
                        <span>Grand Total:</span>
                        <span class="text-lg text-electric-600">৳{{ number_format($order->grand_total, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Recipient & Site Destination Card -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs space-y-4">
                <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 pb-2 border-b border-slate-100">Site Recipient Details</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <div class="text-slate-400 font-bold uppercase text-[10px]">Client / Engineer</div>
                        <div class="font-bold text-slate-800 text-sm mt-0.5">{{ $order->customer_name }}</div>
                        <div class="text-slate-500 mt-1">Phone: <strong class="text-slate-800">{{ $order->customer_phone }}</strong></div>
                        <div class="text-slate-500">Email: {{ $order->customer_email }}</div>
                    </div>

                    <div>
                        <div class="text-slate-400 font-bold uppercase text-[10px]">Installation / Site Address</div>
                        <div class="text-slate-700 font-medium mt-0.5">{{ $order->address_line1 }}</div>
                        @if($order->address_line2) <div class="text-slate-600">{{ $order->address_line2 }}</div> @endif
                        <div class="text-slate-600">{{ $order->city }} {{ $order->postal_code }}</div>
                        @if($order->order_notes)
                            <div class="mt-2 p-2.5 bg-amber-50 rounded-xl text-[11px] text-amber-900 border border-amber-200">
                                <strong>Site Gate Instructions:</strong> {{ $order->order_notes }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>

        <!-- Right: Status Updater & Logistics (4 cols) -->
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs space-y-4">
                <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 pb-2 border-b border-slate-100">Fulfillment Controls</h3>

                <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="space-y-4 text-xs">
                    @csrf

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Fulfillment State</label>
                        <select name="status" class="w-full p-2.5 border border-slate-300 rounded-xl font-bold">
                            @foreach(\App\Models\Order::STATUSES as $val => $label)
                                <option value="{{ $val }}" {{ $order->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Payment Status</label>
                        <select name="payment_status" class="w-full p-2.5 border border-slate-300 rounded-xl font-bold">
                            <option value="unpaid" {{ $order->payment_status === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                            <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Failed</option>
                            <option value="cancelled" {{ $order->payment_status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            <option value="partially_refunded" {{ $order->payment_status === 'partially_refunded' ? 'selected' : '' }}>Partially Refunded</option>
                            <option value="refunded" {{ $order->payment_status === 'refunded' ? 'selected' : '' }}>Refunded</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Courier Carrier</label>
                        <select name="courier_id" class="w-full p-2.5 border border-slate-300 rounded-xl font-bold">
                            <option value="">-- Select Courier --</option>
                            @foreach($couriers as $courier)
                                <option value="{{ $courier->id }}" {{ ($order->delivery && $order->delivery->courier_id == $courier->id) ? 'selected' : '' }}>
                                    {{ $courier->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Delivery Status</label>
                        <select name="delivery_status" class="w-full p-2.5 border border-slate-300 rounded-xl font-bold">
                            <option value="">-- Set Delivery Status --</option>
                            <option value="pending" {{ ($order->delivery && $order->delivery->status === 'pending') ? 'selected' : '' }}>Pending</option>
                            <option value="dispatched" {{ ($order->delivery && $order->delivery->status === 'dispatched') ? 'selected' : '' }}>Dispatched</option>
                            <option value="in_transit" {{ ($order->delivery && $order->delivery->status === 'in_transit') ? 'selected' : '' }}>In Transit</option>
                            <option value="delivered" {{ ($order->delivery && $order->delivery->status === 'delivered') ? 'selected' : '' }}>Delivered</option>
                            <option value="returned" {{ ($order->delivery && $order->delivery->status === 'returned') ? 'selected' : '' }}>Returned</option>
                            <option value="cancelled" {{ ($order->delivery && $order->delivery->status === 'cancelled') ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Tracking Number</label>
                        <input type="text" name="tracking_number" value="{{ old('tracking_number', $order->delivery->tracking_number ?? $order->tracking_number) }}" placeholder="e.g. STF-8921734" class="w-full p-2.5 font-mono border border-slate-300 rounded-xl">
                    </div>

                    @if($order->delivery)
                    <div class="mt-4 p-3 bg-slate-50 border border-slate-200 rounded-xl">
                        <h4 class="text-[10px] font-black uppercase text-slate-500 mb-2">Delivery Timestamps</h4>
                        <div class="space-y-1 text-[11px] text-slate-700">
                            <div class="flex justify-between">
                                <span>Dispatched:</span>
                                <strong>{{ $order->delivery->dispatched_at ? $order->delivery->dispatched_at->format('M d, Y H:i') : 'Not Yet' }}</strong>
                            </div>
                            <div class="flex justify-between">
                                <span>Delivered:</span>
                                <strong>{{ $order->delivery->delivered_at ? $order->delivery->delivered_at->format('M d, Y H:i') : 'Not Yet' }}</strong>
                            </div>
                            @if($order->delivery->courier_status)
                            <div class="flex justify-between pt-1 border-t border-slate-200 mt-1 text-electric-700">
                                <span>API Status:</span>
                                <strong>{{ $order->delivery->courier_status }}</strong>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <div class="pt-2">
                        <button type="submit" class="w-full py-3 bg-electric-600 hover:bg-electric-700 text-white rounded-xl font-bold uppercase tracking-wider transition shadow-md">
                            Update Order & Tracking
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

</div>
@endsection
