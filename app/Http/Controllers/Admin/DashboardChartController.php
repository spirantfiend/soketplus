<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardChartController extends Controller
{
    public function getChartData(Request $request)
    {
        $range = $request->get('range', '30D');

        switch ($range) {
            case '7D':
                $startDate = now()->subDays(7)->startOfDay();
                $groupByFormat = '%Y-%m-%d';
                $labelFormat = 'M d';
                break;
            case '30D':
                $startDate = now()->subDays(30)->startOfDay();
                $groupByFormat = '%Y-%m-%d';
                $labelFormat = 'M d';
                break;
            case '90D':
                $startDate = now()->subDays(90)->startOfDay();
                $groupByFormat = '%Y-%u'; // Week
                $labelFormat = 'Week W';
                break;
            case '1Y':
                $startDate = now()->subYear()->startOfMonth();
                $groupByFormat = '%Y-%m';
                $labelFormat = 'M Y';
                break;
            default:
                $startDate = now()->subDays(30)->startOfDay();
                $groupByFormat = '%Y-%m-%d';
                $labelFormat = 'M d';
                break;
        }

        // Revenue & Orders
        $salesData = Order::select(
            DB::raw("DATE_FORMAT(created_at, '$groupByFormat') as date_group"),
            DB::raw('SUM(grand_total) as revenue'),
            DB::raw('COUNT(id) as orders')
        )
            ->where('created_at', '>=', $startDate)
            ->where('payment_status', 'paid')
            ->groupBy('date_group')
            ->orderBy('date_group')
            ->get();

        // Customers
        $customersData = User::select(
            DB::raw("DATE_FORMAT(created_at, '$groupByFormat') as date_group"),
            DB::raw('COUNT(id) as customers')
        )
            ->where('created_at', '>=', $startDate)
            ->groupBy('date_group')
            ->orderBy('date_group')
            ->get();

        // Generate full date range to fill missing gaps
        $labels = [];
        $revenue = [];
        $orders = [];
        $customers = [];
        
        $salesDict = $salesData->keyBy('date_group');
        $customersDict = $customersData->keyBy('date_group');

        if ($range === '7D' || $range === '30D') {
            $days = $range === '7D' ? 7 : 30;
            for ($i = $days; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $key = $date->format('Y-m-d');
                $labels[] = $date->format('M d');
                
                $revenue[] = $salesDict->has($key) ? $salesDict[$key]->revenue : 0;
                $orders[] = $salesDict->has($key) ? $salesDict[$key]->orders : 0;
                $customers[] = $customersDict->has($key) ? $customersDict[$key]->customers : 0;
            }
        } elseif ($range === '90D') {
            // Roughly 12 weeks
            for ($i = 12; $i >= 0; $i--) {
                $date = now()->subWeeks($i);
                // MySQL %u is 00-53 (Monday start). PHP 'W' is ISO-8601 week. We will just use query results and sort them if easier.
                // Wait, MySQL DATE_FORMAT for weeks is complex to match with PHP.
                // Let's just use the returned query keys directly for 90D and 1Y to avoid complex date math.
            }
        }

        // Alternative safe mapping for all ranges:
        if ($range === '90D' || $range === '1Y') {
            // Just merge all distinct date_groups from the queries and sort them
            $allKeys = collect($salesDict->keys())->merge($customersDict->keys())->unique()->sort();
            foreach ($allKeys as $key) {
                // Formatting for label
                if ($range === '1Y') {
                    $labels[] = Carbon::createFromFormat('Y-m', $key)->format('M Y');
                } else {
                    $labels[] = 'Week ' . explode('-', $key)[1] . ', ' . explode('-', $key)[0];
                }
                
                $revenue[] = $salesDict->has($key) ? $salesDict[$key]->revenue : 0;
                $orders[] = $salesDict->has($key) ? $salesDict[$key]->orders : 0;
                $customers[] = $customersDict->has($key) ? $customersDict[$key]->customers : 0;
            }
        }

        // Top 5 Product Sales (Pie)
        $topProducts = OrderItem::select('product_name', DB::raw('SUM(quantity) as total_sold'))
            ->whereHas('order', function($q) use ($startDate) {
                $q->where('created_at', '>=', $startDate)->where('payment_status', 'paid');
            })
            ->groupBy('product_name')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        // Top 5 Category Sales (Doughnut)
        // OrderItem -> Product -> Category
        // To make it efficient, we can join products and categories
        $topCategories = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('category_product', 'products.id', '=', 'category_product.product_id')
            ->join('categories', 'category_product.category_id', '=', 'categories.id')
            ->where('orders.created_at', '>=', $startDate)
            ->where('orders.payment_status', 'paid')
            ->select('categories.name', DB::raw('SUM(order_items.quantity) as total_sold'))
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        return response()->json([
            'labels' => $labels,
            'revenue' => $revenue,
            'orders' => $orders,
            'customers' => $customers,
            'products' => [
                'labels' => $topProducts->pluck('product_name'),
                'data' => $topProducts->pluck('total_sold')
            ],
            'categories' => [
                'labels' => $topCategories->pluck('name'),
                'data' => $topCategories->pluck('total_sold')
            ]
        ]);
    }
}
