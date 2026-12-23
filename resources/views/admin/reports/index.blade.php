@extends('layouts.admin')

@section('page_title', 'Sales & Financial Reports')

@section('content')
<div class="space-y-8">

    <!-- Header & Period Filter -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Financial Performance & Analytics</h2>
            <p class="text-xs text-slate-500">Analyze order volume, product turnover velocity, and payment method distribution.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <!-- Period Selector Form -->
            <form method="GET" action="{{ route('admin.reports.index') }}" class="flex items-center gap-2">
                <select 
                    name="period" 
                    onchange="this.form.submit()" 
                    class="px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 shadow-xs focus:ring-2 focus:ring-electric-500"
                >
                    <option value="today" {{ $period === 'today' ? 'selected' : '' }}>Today</option>
                    <option value="this_week" {{ $period === 'this_week' ? 'selected' : '' }}>This Week</option>
                    <option value="this_month" {{ $period === 'this_month' ? 'selected' : '' }}>This Month</option>
                    <option value="last_30_days" {{ $period === 'last_30_days' ? 'selected' : '' }}>Last 30 Days</option>
                    <option value="this_year" {{ $period === 'this_year' ? 'selected' : '' }}>This Year</option>
                    <option value="all" {{ $period === 'all' ? 'selected' : '' }}>All Time</option>
                </select>
            </form>

            <!-- CSV Export Button -->
            <a 
                href="{{ route('admin.reports.export', ['period' => $period]) }}" 
                class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center gap-1.5"
            >
                <i data-lucide="download" class="w-4 h-4"></i>
                <span>Export CSV Report</span>
            </a>
        </div>
    </div>

    <!-- KPI Metric Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-slate-500 font-bold text-[11px] uppercase tracking-wider">Gross Sales</span>
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="banknote" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 text-2xl font-black text-slate-900">৳{{ number_format($totalRevenue, 0) }}</div>
            <p class="text-[10px] text-slate-400 mt-0.5">Excludes cancelled orders</p>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-slate-500 font-bold text-[11px] uppercase tracking-wider">Total Orders</span>
                <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 text-2xl font-black text-blue-700">{{ number_format($totalOrders) }}</div>
            <p class="text-[10px] text-slate-400 mt-0.5">{{ $successfulOrders }} fulfilled/active</p>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-slate-500 font-bold text-[11px] uppercase tracking-wider">Avg Order Value (AOV)</span>
                <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <i data-lucide="trending-up" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 text-2xl font-black text-indigo-700">৳{{ number_format($aov, 0) }}</div>
            <p class="text-[10px] text-slate-400 mt-0.5">Per placed basket</p>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-slate-500 font-bold text-[11px] uppercase tracking-wider">Cancellation Rate</span>
                <div class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                    <i data-lucide="percent" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 text-2xl font-black text-rose-600">
                {{ $totalOrders > 0 ? number_format(($cancelledOrders / $totalOrders) * 100, 1) : 0 }}%
            </div>
            <p class="text-[10px] text-slate-400 mt-0.5">{{ $cancelledOrders }} cancelled orders</p>
        </div>
    </div>

    <!-- 2 Column Layout: Daily Trend & Payment Breakdown -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Daily Trend (Last 14 Days) -->
        <div class="lg:col-span-2 bg-white p-6 rounded-3xl border border-slate-200 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-black text-slate-900 text-sm">Recent Daily Revenue Trend</h3>
                <span class="text-[10px] font-bold text-slate-400">Past 14 Days</span>
            </div>

            @if($dailyTrend->count() > 0)
                <div class="space-y-3 pt-2">
                    @php
                        $maxDailyRev = max(1, $dailyTrend->max('revenue'));
                    @endphp
                    @foreach($dailyTrend as $day)
                        @php
                            $percentage = min(100, round(($day->revenue / $maxDailyRev) * 100));
                        @endphp
                        <div class="space-y-1">
                            <div class="flex items-center justify-between text-xs font-bold">
                                <span class="text-slate-600">{{ Carbon\Carbon::parse($day->date)->format('D, M d') }}</span>
                                <span class="text-slate-900">৳{{ number_format($day->revenue, 0) }} <span class="text-slate-400 font-normal">({{ $day->orders_count }} orders)</span></span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                <div class="bg-electric-600 h-2 rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="py-12 text-center text-slate-400">
                    <p class="font-bold text-xs">No orders recorded in the past 14 days yet.</p>
                </div>
            @endif
        </div>

        <!-- Payment Gateways & Status Breakdown -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs space-y-6">
            <div>
                <h3 class="font-black text-slate-900 text-sm border-b border-slate-100 pb-3">Payment Methods</h3>
                <div class="space-y-3 pt-3">
                    @forelse($paymentBreakdown as $pay)
                        <div class="flex items-center justify-between p-3 rounded-2xl bg-slate-50 border border-slate-100">
                            <div>
                                <span class="font-black text-xs text-slate-900 uppercase">{{ $pay->payment_method }}</span>
                                <div class="text-[10px] text-slate-400">{{ $pay->count }} transaction(s)</div>
                            </div>
                            <div class="font-black text-xs text-slate-900">
                                ৳{{ number_format($pay->volume, 0) }}
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 italic">No payments logged yet.</p>
                    @endforelse
                </div>
            </div>

            <div>
                <h3 class="font-black text-slate-900 text-sm border-b border-slate-100 pb-3">Fulfillment Statuses</h3>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    @foreach($statusBreakdown as $st)
                        <div class="p-2.5 rounded-xl border border-slate-100 bg-slate-50 text-center">
                            <span class="block text-[10px] font-black uppercase tracking-wider text-slate-500">{{ $st->status }}</span>
                            <span class="block font-black text-sm text-slate-900 mt-0.5">{{ $st->count }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>

    <!-- Top Selling Products Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-black text-slate-900 text-base">Best-Selling Electrical Products</h3>
            <span class="text-xs text-slate-400 font-bold">Ranked by volume in selected period</span>
        </div>

        <table class="w-full text-xs text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-black text-[10px]">
                <tr>
                    <th class="py-4 px-6">Rank</th>
                    <th class="py-4 px-4">Product Name</th>
                    <th class="py-4 px-4">SKU</th>
                    <th class="py-4 px-4 text-center">Units Sold</th>
                    <th class="py-4 px-6 text-right">Revenue Generated</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($topProducts as $idx => $tp)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6">
                            <span class="w-6 h-6 rounded-full {{ $idx < 3 ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600' }} font-black text-[10px] flex items-center justify-center">
                                #{{ $idx + 1 }}
                            </span>
                        </td>
                        <td class="py-4 px-4 font-bold text-slate-900">
                            {{ $tp->product_name }}
                        </td>
                        <td class="py-4 px-4 font-mono text-[11px] text-slate-500 uppercase">
                            {{ $tp->sku ?? 'N/A' }}
                        </td>
                        <td class="py-4 px-4 text-center">
                            <span class="px-2.5 py-1 bg-blue-50 text-blue-700 rounded-lg font-black text-xs">
                                {{ $tp->total_qty }} pcs
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right font-black text-slate-900">
                            ৳{{ number_format($tp->total_sales, 2) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-10 text-center text-slate-400">
                            <p class="font-bold">No sales data for products in this period.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
