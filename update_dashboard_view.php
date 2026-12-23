<?php

$content = file_get_contents('resources/views/admin/dashboard.blade.php');

$chartsHtml = <<<HTML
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
HTML;

$scriptsHtml = <<<HTML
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
                    const response = await fetch(`/admin/dashboard/charts?range=\${this.range}`);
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
HTML;

// Replace the Chart.js Dual Charts block
$startChart = strpos($content, '<!-- Chart.js Dual Charts -->');
$endChart = strpos($content, '<!-- Rankings: Top Products & Top Categories -->');
if ($startChart !== false && $endChart !== false) {
    $content = substr_replace($content, $chartsHtml . "\n\n    ", $startChart, $endChart - $startChart);
}

// Replace the Scripts block
$startScript = strpos($content, "@push('scripts')");
$endScript = strpos($content, "@endpush") + strlen("@endpush");
if ($startScript !== false && $endScript !== false) {
    $content = substr_replace($content, $scriptsHtml, $startScript, $endScript - $startScript);
}

file_put_contents('resources/views/admin/dashboard.blade.php', $content);
