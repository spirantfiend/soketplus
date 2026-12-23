@extends('layouts.admin')

@section('page_title', 'Order Fulfillment & Invoicing')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Orders Directory</h2>
            <p class="text-xs text-slate-500">Track and dispatch customer shipments, assign courier tracking, and generate invoices.</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white p-4 rounded-3xl border border-slate-200 shadow-xs">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
            <input 
                type="text" 
                name="q" 
                value="{{ request('q') }}" 
                placeholder="Search by order #, phone, customer..." 
                class="p-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500"
            >

            <select name="status" class="p-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500">
                <option value="">All Statuses</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                <option value="ready_to_ship" {{ request('status') == 'ready_to_ship' ? 'selected' : '' }}>Ready to Ship</option>
                <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped / In Transit</option>
                <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>

            <select name="payment_status" class="p-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500">
                <option value="">All Payment States</option>
                <option value="unpaid" {{ request('payment_status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                <option value="refunded" {{ request('payment_status') == 'refunded' ? 'selected' : '' }}>Refunded</option>
            </select>

            <div class="flex items-center gap-2">
                <button type="submit" class="w-full py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl transition">
                    Filter Orders
                </button>
                @if(request()->hasAny(['q', 'status', 'payment_status']))
                    <a href="{{ route('admin.orders.index') }}" class="p-2.5 text-rose-600 hover:bg-rose-50 rounded-xl transition font-bold" title="Reset Filters">
                        <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-black text-[10px]">
                    <tr>
                        <th class="py-4 px-6">Order #</th>
                        <th class="py-4 px-4">Recipient Customer</th>
                        <th class="py-4 px-4">Destination</th>
                        <th class="py-4 px-4">Total Amount</th>
                        <th class="py-4 px-4">Fulfillment Status</th>
                        <th class="py-4 px-4">Payment</th>
                        <th class="py-4 px-6 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-6 font-mono font-bold text-slate-900">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="text-electric-600 hover:underline">
                                    {{ $order->order_number }}
                                </a>
                                <div class="text-[10px] text-slate-400 font-sans font-normal">{{ $order->created_at->format('M d, h:i A') }}</div>
                            </td>
                            <td class="py-4 px-4">
                                <div class="font-bold text-slate-800">{{ $order->customer_name }}</div>
                                <div class="text-[11px] text-slate-400">{{ $order->customer_phone }}</div>
                            </td>
                            <td class="py-4 px-4 text-slate-600">
                                <div>{{ $order->city }}</div>
                                <div class="text-[10px] text-slate-400 truncate max-w-[150px]">{{ $order->address_line1 }}</div>
                            </td>
                            <td class="py-4 px-4 font-black text-slate-900">
                                ৳{{ number_format($order->grand_total, 2) }}
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $order->status_badge_color }}">
                                    {{ strtoupper($order->status) }}
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $order->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ strtoupper($order->payment_status) }}
                                </span>
                                <div class="text-[10px] text-slate-400 mt-0.5 uppercase">{{ $order->payment_method }}</div>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="px-3 py-1.5 bg-slate-100 hover:bg-electric-50 hover:text-electric-600 rounded-lg text-slate-700 font-bold transition">
                                    Manage
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-10 text-slate-500">No orders match the filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-200">
            {{ $orders->links() }}
        </div>
    </div>

</div>
@endsection
