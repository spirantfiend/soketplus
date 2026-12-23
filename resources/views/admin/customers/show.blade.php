@extends('layouts.admin')

@section('page_title', 'Customer Profile: ' . $customer->name)

@section('content')
<div class="space-y-8">

    <!-- Header & Back Button -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.customers.index') }}" class="p-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
            </a>
            <div>
                <h2 class="text-xl font-black text-slate-900 tracking-tight">{{ $customer->name }}</h2>
                <p class="text-xs text-slate-500">Customer account record & lifetime transaction history</p>
            </div>
        </div>
    </div>

    <!-- Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Customer Info Card -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs space-y-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-slate-900 text-white font-black text-xl flex items-center justify-center">
                    {{ strtoupper(substr($customer->name, 0, 1)) }}
                </div>
                <div>
                    <h3 class="font-black text-slate-900 text-base">{{ $customer->name }}</h3>
                    <p class="text-xs text-slate-500">{{ $customer->email }}</p>
                    <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-slate-100 text-slate-600">
                        Customer #CUS-{{ str_pad($customer->id, 4, '0', STR_PAD_LEFT) }}
                    </span>
                </div>
            </div>

            <div class="border-t border-slate-100 pt-4 space-y-2 text-xs">
                <div class="flex justify-between">
                    <span class="text-slate-400">Account Registered:</span>
                    <span class="font-bold text-slate-800">{{ $customer->created_at->format('M d, Y h:i A') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Last Profile Update:</span>
                    <span class="font-bold text-slate-800">{{ $customer->updated_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>

        <!-- Metric Card 1: Orders -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-black uppercase tracking-wider text-slate-500">Total Orders</span>
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i data-lucide="package" class="w-5 h-5"></i>
                </div>
            </div>
            <div>
                <div class="text-3xl font-black text-slate-900 mt-4">{{ $customer->orders_count }}</div>
                <p class="text-xs text-slate-500 mt-1">Purchases placed from this account</p>
            </div>
        </div>

        <!-- Metric Card 2: Lifetime Value -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-black uppercase tracking-wider text-slate-500">Total Customer Spend</span>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="wallet" class="w-5 h-5"></i>
                </div>
            </div>
            <div>
                <div class="text-3xl font-black text-emerald-700 mt-4">৳{{ number_format($customer->total_spent ?? 0, 0) }}</div>
                <p class="text-xs text-slate-500 mt-1">Net gross order value delivered</p>
            </div>
        </div>
    </div>

    <!-- Order History Section -->
    <div class="space-y-4">
        <h3 class="text-base font-black text-slate-900 tracking-tight">Order History ({{ $customer->orders_count }})</h3>
        
        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
            <table class="w-full text-xs text-left border-collapse">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-black text-[10px]">
                    <tr>
                        <th class="py-4 px-6">Order #</th>
                        <th class="py-4 px-4">Date Placed</th>
                        <th class="py-4 px-4">Items Count</th>
                        <th class="py-4 px-4">Total Amount</th>
                        <th class="py-4 px-4">Payment</th>
                        <th class="py-4 px-4">Order Status</th>
                        <th class="py-4 px-6 text-right">Invoice</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($orders as $ord)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-6">
                                <a href="{{ route('admin.orders.show', $ord->id) }}" class="font-black text-slate-900 hover:text-electric-600 transition">
                                    {{ $ord->order_number }}
                                </a>
                            </td>
                            <td class="py-4 px-4 text-slate-600">
                                {{ $ord->created_at->format('M d, Y') }}
                            </td>
                            <td class="py-4 px-4 text-slate-700 font-bold">
                                {{ $ord->items->count() }} items
                            </td>
                            <td class="py-4 px-4 font-black text-slate-900">
                                ৳{{ number_format($ord->grand_total, 2) }}
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $ord->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ strtoupper($ord->payment_status) }}
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                @php
                                    $statusClasses = [
                                        'pending' => 'bg-amber-50 text-amber-800 border-amber-200',
                                        'processing' => 'bg-blue-50 text-blue-800 border-blue-200',
                                        'shipped' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
                                        'delivered' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                        'cancelled' => 'bg-rose-50 text-rose-800 border-rose-200',
                                    ];
                                @endphp
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider border {{ $statusClasses[$ord->status] ?? 'bg-slate-50 text-slate-700 border-slate-200' }}">
                                    {{ $ord->status }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <a href="{{ route('admin.orders.show', $ord->id) }}" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-[11px] rounded-xl transition inline-flex items-center gap-1">
                                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    <span>Details</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-slate-400">
                                <p class="font-bold">No orders placed by this customer yet.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="p-4 border-t border-slate-200">
                {{ $orders->links() }}
            </div>
        </div>
    </div>

    <!-- Product Reviews Submitted -->
    @if($reviews->count() > 0)
        <div class="space-y-4">
            <h3 class="text-base font-black text-slate-900 tracking-tight">Product Reviews by Customer ({{ $reviews->count() }})</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($reviews as $rev)
                    <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-xs text-slate-900 truncate max-w-xs">{{ $rev->product->name ?? 'Product' }}</span>
                            <div class="flex text-amber-400 text-xs">
                                @for($i = 1; $i <= 5; $i++)
                                    <i data-lucide="star" class="w-3.5 h-3.5 {{ $i <= $rev->rating ? 'fill-current' : 'text-slate-200' }}"></i>
                                @endfor
                            </div>
                        </div>
                        <p class="text-xs text-slate-600 line-clamp-3">"{{ $rev->comment }}"</p>
                        <div class="text-[10px] text-slate-400 flex items-center justify-between pt-2 border-t border-slate-100">
                            <span>{{ $rev->created_at->format('M d, Y') }}</span>
                            <span class="font-bold {{ $rev->status === 'approved' ? 'text-emerald-600' : 'text-amber-600' }}">
                                {{ ucfirst($rev->status) }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection
