@extends('layouts.admin')

@section('page_title', 'Administrative Overview')

@section('content')
<div class="space-y-8">

    <!-- KPI Metrics Grid (1st Row: Sales & Orders) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div class="space-y-1">
                <div class="text-[11px] font-black uppercase tracking-wider text-slate-400">Today's Sales</div>
                <div class="text-2xl font-black text-slate-900">৳{{ number_format($todaysSales, 2) }}</div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <i data-lucide="dollar-sign" class="w-6 h-6"></i>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div class="space-y-1">
                <div class="text-[11px] font-black uppercase tracking-wider text-slate-400">Today's Orders</div>
                <div class="text-2xl font-black text-slate-900">{{ $todaysOrders }}</div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-electric-50 text-electric-600 flex items-center justify-center">
                <i data-lucide="shopping-cart" class="w-6 h-6"></i>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div class="space-y-1">
                <div class="text-[11px] font-black uppercase tracking-wider text-slate-400">Monthly Sales</div>
                <div class="text-2xl font-black text-slate-900">৳{{ number_format($monthlySalesTotal, 2) }}</div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <i data-lucide="calendar" class="w-6 h-6"></i>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div class="space-y-1">
                <div class="text-[11px] font-black uppercase tracking-wider text-slate-400">Total Orders</div>
                <div class="text-2xl font-black text-slate-900">{{ $totalOrdersCount }}</div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-electric-50 text-electric-600 flex items-center justify-center">
                <i data-lucide="shopping-bag" class="w-6 h-6"></i>
            </div>
        </div>
    </div>

    <!-- KPI Metrics Grid (2nd Row: Order Statuses & Customers) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex flex-col justify-center">
            <div class="text-[11px] font-black uppercase tracking-wider text-slate-400 mb-2">Order Statuses</div>
            <div class="grid grid-cols-2 gap-2 text-xs font-bold">
                <div class="text-amber-600">{{ $pendingOrdersCount }} Pending</div>
                <div class="text-indigo-600">{{ $processingOrdersCount }} Processing</div>
                <div class="text-emerald-600">{{ $deliveredOrdersCount }} Delivered</div>
                <div class="text-rose-600">{{ $cancelledOrdersCount }} Cancelled</div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div class="space-y-1">
                <div class="text-[11px] font-black uppercase tracking-wider text-slate-400">Total Customers</div>
                <div class="text-2xl font-black text-slate-900">{{ $totalCustomersCount }}</div>
                <div class="text-[11px] text-emerald-600 font-bold">+{{ $newCustomersCount }} New This Month</div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                <i data-lucide="users" class="w-6 h-6"></i>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div class="space-y-1">
                <div class="text-[11px] font-black uppercase tracking-wider text-slate-400">Low Stock</div>
                <div class="text-2xl font-black text-amber-600">{{ $lowStockCount }}</div>
                <div class="text-[11px] text-slate-500 font-bold">Require Restock</div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <i data-lucide="alert-circle" class="w-6 h-6"></i>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div class="space-y-1">
                <div class="text-[11px] font-black uppercase tracking-wider text-slate-400">Out of Stock</div>
                <div class="text-2xl font-black text-rose-600">{{ $outOfStockCount }}</div>
                <div class="text-[11px] text-slate-500 font-bold">Currently Unavailable</div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center">
                <i data-lucide="x-circle" class="w-6 h-6"></i>
            </div>
        </div>
    </div>

        <!-- Dashboard Charts with Time Range Filter -->
    <div class="space-y-6" x-data="dashboardCharts()">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-black text-slate-900 tracking-tight">Analytics Overview</h2>
            <div class="flex bg-slate-100 p-1 rounded-xl">
                <template x-for="r in ['7D', '30D', '90D', '1Y']">
                    <button @click="setRange(r)" 
                        :class="range === r ? 'bg-white text-electric-600 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                        class="px-4 py-1.5 rounded-lg text-xs font-bold transition-all" x-text="r"></button>
                </template>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs lg:col-span-2 space-y-4">
                <h3 class="text-sm font-black uppercase tracking-wider text-slate-900">Revenue</h3>
                <div class="h-64 w-full relative">
                    <div x-show="loading" class="absolute inset-0 flex items-center justify-center bg-white/80 z-10">
                        <i data-lucide="loader-2" class="w-8 h-8 text-electric-600 animate-spin"></i>
                    </div>
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
            
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs space-y-4">
                <h3 class="text-sm font-black uppercase tracking-wider text-slate-900">Orders</h3>
                <div class="h-64 w-full relative">
                    <div x-show="loading" class="absolute inset-0 flex items-center justify-center bg-white/80 z-10">
                        <i data-lucide="loader-2" class="w-6 h-6 text-electric-600 animate-spin"></i>
                    </div>
                    <canvas id="orderChart"></canvas>
                </div>
            </div>
            
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs space-y-4">
                <h3 class="text-sm font-black uppercase tracking-wider text-slate-900">Customers</h3>
                <div class="h-64 w-full relative">
                    <div x-show="loading" class="absolute inset-0 flex items-center justify-center bg-white/80 z-10">
                        <i data-lucide="loader-2" class="w-6 h-6 text-electric-600 animate-spin"></i>
                    </div>
                    <canvas id="customerChart"></canvas>
                </div>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs space-y-4">
                <h3 class="text-sm font-black uppercase tracking-wider text-slate-900">Top Product Sales</h3>
                <div class="h-64 w-full relative">
                    <div x-show="loading" class="absolute inset-0 flex items-center justify-center bg-white/80 z-10">
                        <i data-lucide="loader-2" class="w-6 h-6 text-electric-600 animate-spin"></i>
                    </div>
                    <canvas id="productChart"></canvas>
                </div>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs space-y-4">
                <h3 class="text-sm font-black uppercase tracking-wider text-slate-900">Category Sales</h3>
                <div class="h-64 w-full relative">
                    <div x-show="loading" class="absolute inset-0 flex items-center justify-center bg-white/80 z-10">
                        <i data-lucide="loader-2" class="w-6 h-6 text-electric-600 animate-spin"></i>
                    </div>
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Rankings: Top Products & Top Categories -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
        <!-- Top Products -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-4">
            <h3 class="text-sm font-black uppercase tracking-wider text-slate-900 border-b border-slate-100 pb-3">Top Products</h3>
            <div class="divide-y divide-slate-100 text-xs">
                @forelse($topProducts as $tp)
                    <div class="py-3 flex justify-between items-center">
                        <span class="font-bold text-slate-800 line-clamp-1">{{ $tp->product_name }}</span>
                        <span class="px-2 py-1 bg-slate-100 text-slate-700 font-black rounded-lg">{{ $tp->total_sold }} Sold</span>
                    </div>
                @empty
                    <div class="text-slate-500 py-3 text-center">No sales data yet.</div>
                @endforelse
            </div>
        </div>
        <!-- Top Categories -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-4">
            <h3 class="text-sm font-black uppercase tracking-wider text-slate-900 border-b border-slate-100 pb-3">Top Categories</h3>
            <div class="divide-y divide-slate-100 text-xs">
                @forelse($topCategories as $tc)
                    <div class="py-3 flex justify-between items-center">
                        <span class="font-bold text-slate-800">{{ $tc->name }}</span>
                        <span class="text-slate-500">{{ $tc->products_count }} Products</span>
                    </div>
                @empty
                    <div class="text-slate-500 py-3 text-center">No category data.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Lists: Orders, Customers, Inventory Alerts -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        
        <!-- Recent Orders -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-sm font-black uppercase tracking-wider text-slate-900">Recent Orders</h3>
                <a href="{{ route('admin.orders.index') }}" class="text-[10px] font-bold text-electric-600 hover:underline">View All</a>
            </div>
            <div class="divide-y divide-slate-100 text-xs">
                @forelse($recentOrders as $order)
                    <div class="py-3 flex justify-between items-center">
                        <div>
                            <div class="font-bold text-slate-900">{{ $order->order_number }}</div>
                            <div class="text-slate-400">{{ $order->customer_name }}</div>
                        </div>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold border {{ $order->status_badge_color }}">{{ strtoupper($order->status) }}</span>
                    </div>
                @empty
                    <div class="text-slate-500 py-3 text-center">No orders found.</div>
                @endforelse
            </div>
        </div>

        <!-- Recent Customers -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-sm font-black uppercase tracking-wider text-slate-900">Recent Customers</h3>
                <a href="#" class="text-[10px] font-bold text-electric-600 hover:underline">View All</a>
            </div>
            <div class="divide-y divide-slate-100 text-xs">
                @forelse($recentCustomers as $customer)
                    <div class="py-3 flex justify-between items-center">
                        <div>
                            <div class="font-bold text-slate-900">{{ $customer->name }}</div>
                            <div class="text-slate-400">{{ $customer->email }}</div>
                        </div>
                        <div class="text-slate-400">{{ $customer->created_at->format('M d') }}</div>
                    </div>
                @empty
                    <div class="text-slate-500 py-3 text-center">No customers yet.</div>
                @endforelse
            </div>
        </div>

        <!-- Out of Stock / Low Stock -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-sm font-black uppercase tracking-wider text-rose-700">Inventory Alerts</h3>
                <a href="{{ route('admin.products.index') }}" class="text-[10px] font-bold text-rose-600 hover:underline">Manage</a>
            </div>
            <div class="divide-y divide-slate-100 text-xs">
                @foreach($outOfStockProducts as $prod)
                    <div class="py-3 flex justify-between items-center">
                        <span class="font-bold text-slate-900 line-clamp-1">{{ $prod->name }}</span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-black bg-rose-100 text-rose-800">OOS</span>
                    </div>
                @endforeach
                @foreach($lowStockProducts as $prod)
                    <div class="py-3 flex justify-between items-center">
                        <span class="font-bold text-slate-900 line-clamp-1">{{ $prod->name }}</span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-black bg-amber-100 text-amber-800">{{ $prod->stock_quantity }} Left</span>
                    </div>
                @endforeach
                @if($outOfStockProducts->isEmpty() && $lowStockProducts->isEmpty())
                    <div class="text-slate-500 py-3 text-center">Inventory is healthy.</div>
                @endif
            </div>
        </div>

    </div>

</div>

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('dashboardCharts', () => ({
            range: '30D',
            loading: true,
            charts: {},

            init() {
                this.fetchData();
            },

            setRange(r) {
                this.range = r;
                this.fetchData();
            },

            async fetchData() {
                this.loading = true;
                try {
                    const response = await fetch(`/admin/dashboard/charts?range=${this.range}`);
                    const data = await response.json();
                    
                    this.renderChart('revenueChart', 'bar', data.labels, [{
                        label: 'Revenue (৳)', data: data.revenue, backgroundColor: '#0047ba', borderRadius: 6
                    }]);
                    
                    this.renderChart('orderChart', 'line', data.labels, [{
                        label: 'Orders', data: data.orders, borderColor: '#10b981', backgroundColor: 'rgba(16, 185, 129, 0.1)', fill: true, tension: 0.3
                    }]);
                    
                    this.renderChart('customerChart', 'line', data.labels, [{
                        label: 'Customers', data: data.customers, borderColor: '#8b5cf6', backgroundColor: 'rgba(139, 92, 246, 0.1)', fill: true, tension: 0.3
                    }]);

                    this.renderChart('productChart', 'doughnut', data.products.labels, [{
                        data: data.products.data,
                        backgroundColor: ['#0047ba', '#10b981', '#8b5cf6', '#f59e0b', '#ef4444']
                    }], false);

                    this.renderChart('categoryChart', 'pie', data.categories.labels, [{
                        data: data.categories.data,
                        backgroundColor: ['#3b82f6', '#14b8a6', '#a855f7', '#f97316', '#ec4899']
                    }], false);
                    
                } catch (e) {
                    console.error('Failed to fetch chart data', e);
                } finally {
                    this.loading = false;
                }
            },

            renderChart(id, type, labels, datasets, showScales = true) {
                const ctx = document.getElementById(id);
                if (!ctx) return;
                
                if (this.charts[id]) {
                    this.charts[id].destroy();
                }
                
                const options = {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: !showScales, position: 'bottom', labels: { boxWidth: 12, font: { size: 10 } } }
                    }
                };
                
                if (showScales) {
                    options.scales = {
                        y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { font: { size: 10 } } },
                        x: { grid: { display: false }, ticks: { font: { size: 10 } } }
                    };
                }

                this.charts[id] = new Chart(ctx, {
                    type: type,
                    data: { labels, datasets },
                    options: options
                });
            }
        }));
    });
</script>
@endpush
@endsection
