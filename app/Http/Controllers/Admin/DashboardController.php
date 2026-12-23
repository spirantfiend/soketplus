<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\QuoteRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->startOfDay();
        $thisMonth = now()->startOfMonth();

        // Orders & Sales Metrics
        $todaysSales = Order::where('payment_status', 'paid')->where('created_at', '>=', $today)->sum('grand_total');
        $todaysOrders = Order::where('created_at', '>=', $today)->count();
        $monthlySalesTotal = Order::where('payment_status', 'paid')->where('created_at', '>=', $thisMonth)->sum('grand_total');
        
        $totalSales = Order::where('payment_status', 'paid')->sum('grand_total');
        $totalOrdersCount = Order::count();
        
        $pendingOrdersCount = Order::where('status', 'pending')->count();
        $processingOrdersCount = Order::where('status', 'processing')->count();
        $deliveredOrdersCount = Order::where('status', 'delivered')->count();
        $cancelledOrdersCount = Order::where('status', 'cancelled')->count();

        // Customer Metrics
        $totalCustomersCount = User::count();
        $newCustomersCount = User::where('created_at', '>=', $thisMonth)->count(); // This month
        $recentCustomers = User::latest()->take(5)->get();

        // Product & Inventory Metrics
        $totalProductsCount = Product::where('is_active', true)->count();
        $lowStockCount = Product::where('stock_quantity', '<=', DB::raw('low_stock_threshold'))->where('stock_quantity', '>', 0)->count();
        $outOfStockCount = Product::where('stock_quantity', '<=', 0)->count();
        
        $lowStockProducts = Product::with(['category', 'brand'])
            ->where('stock_quantity', '<=', DB::raw('low_stock_threshold'))
            ->where('stock_quantity', '>', 0)
            ->orderBy('stock_quantity')
            ->take(5)
            ->get();
            
        $outOfStockProducts = Product::with(['category', 'brand'])
            ->where('stock_quantity', '<=', 0)
            ->take(5)
            ->get();

        // Quotes
        $quoteRequestsCount = QuoteRequest::where('status', 'pending')->count();

        $recentOrders = Order::with('items')->latest()->take(6)->get();

        // Monthly Sales Trend for Chart.js
        $monthlySales = Order::select(
            DB::raw('DATE_FORMAT(created_at, "%b %Y") as month_label'),
            DB::raw('SUM(grand_total) as total_revenue'),
            DB::raw('COUNT(id) as total_orders')
        )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month_label', DB::raw('YEAR(created_at)'), DB::raw('MONTH(created_at)'))
            ->orderBy(DB::raw('YEAR(created_at)'))
            ->orderBy(DB::raw('MONTH(created_at)'))
            ->get();

        $chartLabels = $monthlySales->pluck('month_label')->toArray();
        $chartRevenue = $monthlySales->pluck('total_revenue')->toArray();
        $chartOrders = $monthlySales->pluck('total_orders')->toArray();

        // Top Products (by sold quantity)
        $topProducts = \App\Models\OrderItem::select('product_name', DB::raw('SUM(quantity) as total_sold'))
            ->groupBy('product_name')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        // Top Categories
        $topCategories = \App\Models\Category::withCount('products')
            ->orderByDesc('products_count')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'todaysSales',
            'todaysOrders',
            'monthlySalesTotal',
            'totalSales',
            'totalOrdersCount',
            'pendingOrdersCount',
            'processingOrdersCount',
            'deliveredOrdersCount',
            'cancelledOrdersCount',
            'totalProductsCount',
            'lowStockCount',
            'outOfStockCount',
            'quoteRequestsCount',
            'totalCustomersCount',
            'newCustomersCount',
            'recentOrders',
            'recentCustomers',
            'lowStockProducts',
            'outOfStockProducts',
            'topProducts',
            'topCategories',
            'chartLabels',
            'chartRevenue',
            'chartOrders'
        ));
    }
}
