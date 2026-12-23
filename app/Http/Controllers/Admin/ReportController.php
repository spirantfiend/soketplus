<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'last_30_days');
        
        $startDate = match ($period) {
            'today' => Carbon::today(),
            'this_week' => Carbon::now()->startOfWeek(),
            'this_month' => Carbon::now()->startOfMonth(),
            'last_30_days' => Carbon::now()->subDays(30),
            'this_year' => Carbon::now()->startOfYear(),
            'all' => Carbon::create(2020, 1, 1),
            default => Carbon::now()->subDays(30),
        };

        $endDate = Carbon::now()->endOfDay();

        $ordersQuery = Order::whereBetween('created_at', [$startDate, $endDate]);

        // Key Metrics
        $totalRevenue = (clone $ordersQuery)->where('status', '!=', 'cancelled')->sum('grand_total');
        $totalOrders = (clone $ordersQuery)->count();
        $successfulOrders = (clone $ordersQuery)->whereIn('status', ['delivered', 'shipped', 'processing'])->count();
        $cancelledOrders = (clone $ordersQuery)->where('status', 'cancelled')->count();
        $aov = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

        // Top Selling Products
        $topProducts = OrderItem::whereHas('order', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate])
                  ->where('status', '!=', 'cancelled');
            })
            ->selectRaw('product_name, sku, SUM(quantity) as total_qty, SUM(total_price) as total_sales')
            ->groupBy('product_name', 'sku')
            ->orderByDesc('total_qty')
            ->take(8)
            ->get();

        // Payment Methods Breakdown
        $paymentBreakdown = (clone $ordersQuery)->where('status', '!=', 'cancelled')
            ->selectRaw('payment_method, COUNT(*) as count, SUM(grand_total) as volume')
            ->groupBy('payment_method')
            ->get();

        // Status Breakdown
        $statusBreakdown = (clone $ordersQuery)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get();

        // Daily Trend (last 14 days)
        $dailyTrend = Order::where('created_at', '>=', Carbon::now()->subDays(14)->startOfDay())
            ->where('status', '!=', 'cancelled')
            ->selectRaw('DATE(created_at) as date, COUNT(*) as orders_count, SUM(grand_total) as revenue')
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        return view('admin.reports.index', compact(
            'period',
            'startDate',
            'endDate',
            'totalRevenue',
            'totalOrders',
            'successfulOrders',
            'cancelledOrders',
            'aov',
            'topProducts',
            'paymentBreakdown',
            'statusBreakdown',
            'dailyTrend'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $period = $request->get('period', 'last_30_days');
        
        $startDate = match ($period) {
            'today' => Carbon::today(),
            'this_week' => Carbon::now()->startOfWeek(),
            'this_month' => Carbon::now()->startOfMonth(),
            'last_30_days' => Carbon::now()->subDays(30),
            'this_year' => Carbon::now()->startOfYear(),
            'all' => Carbon::create(2020, 1, 1),
            default => Carbon::now()->subDays(30),
        };

        $orders = Order::with('items')
            ->whereBetween('created_at', [$startDate, Carbon::now()->endOfDay()])
            ->latest()
            ->get();

        $filename = "soketplus-orders-report-" . date('Y-m-d-His') . ".csv";

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            
            // CSV Header with UTF-8 BOM
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($handle, [
                'Order Number',
                'Date',
                'Customer Name',
                'Customer Email',
                'Customer Phone',
                'City',
                'Address',
                'Payment Method',
                'Payment Status',
                'Order Status',
                'Subtotal (BDT)',
                'Shipping Cost (BDT)',
                'Discount (BDT)',
                'Grand Total (BDT)',
                'Items Summary'
            ]);

            foreach ($orders as $o) {
                $itemsSummary = $o->items->map(fn($it) => "{$it->product_name} (x{$it->quantity})")->implode(', ');
                fputcsv($handle, [
                    $o->order_number,
                    $o->created_at->format('Y-m-d H:i:s'),
                    $o->customer_name,
                    $o->customer_email,
                    $o->customer_phone,
                    $o->city,
                    $o->address_line1,
                    strtoupper($o->payment_method),
                    strtoupper($o->payment_status),
                    strtoupper($o->status),
                    $o->subtotal,
                    $o->shipping_cost,
                    $o->discount_amount,
                    $o->grand_total,
                    $itemsSummary,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
