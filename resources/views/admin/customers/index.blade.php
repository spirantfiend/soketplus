@extends('layouts.admin')

@section('page_title', 'Customers Directory')

@section('content')
<div class="space-y-8">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Registered Customers & Accounts</h2>
            <p class="text-xs text-slate-500">Track customer lifetime value, historical order metrics, and individual buying behavior.</p>
        </div>
    </div>

    <!-- Customer KPIs -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-slate-500 font-bold text-[11px] uppercase tracking-wider">Registered Users</span>
                <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i data-lucide="users" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 text-2xl font-black text-slate-900">{{ number_format($stats['total_customers']) }}</div>
            <p class="text-[10px] text-slate-400 mt-0.5">Total accounts created</p>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-slate-500 font-bold text-[11px] uppercase tracking-wider">Active Buyers</span>
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 text-2xl font-black text-emerald-700">{{ number_format($stats['ordering_customers']) }}</div>
            <p class="text-[10px] text-slate-400 mt-0.5">Placed at least 1 order</p>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-slate-500 font-bold text-[11px] uppercase tracking-wider">Member Revenue</span>
                <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <i data-lucide="badge-dollar-sign" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 text-2xl font-black text-indigo-700">৳{{ number_format($stats['total_customer_revenue'], 0) }}</div>
            <p class="text-[10px] text-slate-400 mt-0.5">From registered accounts</p>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-slate-500 font-bold text-[11px] uppercase tracking-wider">Guest Checkout Revenue</span>
                <div class="w-8 h-8 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center">
                    <i data-lucide="user-x" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 text-2xl font-black text-slate-800">৳{{ number_format($stats['guest_order_revenue'], 0) }}</div>
            <p class="text-[10px] text-slate-400 mt-0.5">Direct guest transactions</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-4 rounded-3xl border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('admin.customers.index') }}" class="flex flex-col md:flex-row gap-3">
            <div class="flex-1 relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Search by customer name or email..." 
                    class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-bold text-slate-900 focus:outline-hidden focus:ring-2 focus:ring-electric-500 focus:bg-white transition"
                >
            </div>

            <div class="flex flex-wrap sm:flex-nowrap gap-2">
                <select 
                    name="sort" 
                    class="px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-bold text-slate-700 focus:outline-hidden focus:ring-2 focus:ring-electric-500"
                    onchange="this.form.submit()"
                >
                    <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Newest Registered</option>
                    <option value="orders_desc" {{ request('sort') === 'orders_desc' ? 'selected' : '' }}>Most Orders</option>
                    <option value="spent_desc" {{ request('sort') === 'spent_desc' ? 'selected' : '' }}>Highest Spend (CLV)</option>
                </select>

                <button type="submit" class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-2xl transition">
                    Filter
                </button>

                @if(request()->hasAny(['search', 'sort']))
                    <a href="{{ route('admin.customers.index') }}" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs rounded-2xl transition flex items-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Customers Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <table class="w-full text-xs text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-black text-[10px]">
                <tr>
                    <th class="py-4 px-6">Customer</th>
                    <th class="py-4 px-4">Contact Email</th>
                    <th class="py-4 px-4">Completed Orders</th>
                    <th class="py-4 px-4">Lifetime Spend</th>
                    <th class="py-4 px-4">Joined Date</th>
                    <th class="py-4 px-6 text-right">Profile</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($customers as $c)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-slate-900 text-white font-black text-xs flex items-center justify-center">
                                    {{ strtoupper(substr($c->name, 0, 1)) }}
                                </div>
                                <div>
                                    <a href="{{ route('admin.customers.show', $c->id) }}" class="font-bold text-slate-900 hover:text-electric-600 transition">
                                        {{ $c->name }}
                                    </a>
                                    <div class="text-[10px] text-slate-400">ID: #CUS-{{ str_pad($c->id, 4, '0', STR_PAD_LEFT) }}</div>
                                </div>
                            </div>
                        </td>

                        <td class="py-4 px-4 font-medium text-slate-700">
                            {{ $c->email }}
                        </td>

                        <td class="py-4 px-4 font-bold text-slate-900">
                            @if($c->orders_count > 0)
                                <span class="px-2.5 py-1 bg-emerald-50 text-emerald-800 rounded-lg text-[11px] font-black">
                                    {{ $c->orders_count }} {{ Str::plural('order', $c->orders_count) }}
                                </span>
                            @else
                                <span class="text-slate-400 italic">0 orders</span>
                            @endif
                        </td>

                        <td class="py-4 px-4 font-black text-slate-900">
                            ৳{{ number_format($c->total_spent ?? 0, 0) }}
                        </td>

                        <td class="py-4 px-4 text-slate-500 font-medium">
                            {{ $c->created_at->format('M d, Y') }}
                        </td>

                        <td class="py-4 px-6 text-right">
                            <a 
                                href="{{ route('admin.customers.show', $c->id) }}" 
                                class="px-3 py-1.5 bg-slate-100 hover:bg-electric-600 hover:text-white text-slate-700 font-bold text-[11px] rounded-xl transition inline-flex items-center gap-1"
                            >
                                <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                <span>View History</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-slate-400">
                            <i data-lucide="users" class="w-8 h-8 mx-auto text-slate-300 mb-2"></i>
                            <p class="font-bold">No registered customer accounts found.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="p-4 border-t border-slate-200">
            {{ $customers->links() }}
        </div>
    </div>

</div>
@endsection
