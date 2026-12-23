<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Courier;
use App\Models\OrderDelivery;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('items');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('q')) {
            $term = trim($request->q);
            $query->where(function ($q) use ($term) {
                $q->where('order_number', 'like', "%{$term}%")
                  ->orWhere('customer_name', 'like', "%{$term}%")
                  ->orWhere('customer_phone', 'like', "%{$term}%")
                  ->orWhere('customer_email', 'like', "%{$term}%");
            });
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with('items.product.primaryImage', 'delivery.courier')->findOrFail($id);
        $couriers = Courier::where('is_active', true)->get();
        return view('admin.orders.show', compact('order', 'couriers'));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:' . implode(',', array_keys(Order::STATUSES)),
            'payment_status' => 'required|in:unpaid,paid,failed,cancelled,refunded,partially_refunded',
            'courier_id' => 'nullable|exists:couriers,id',
            'tracking_number' => 'nullable|string|max:100',
            'delivery_status' => 'nullable|string',
        ]);

        $originalStatus = $order->status;
        $originalPaymentStatus = $order->payment_status;

        if ($validated['status'] === 'delivered' && !$order->delivered_at) {
            $validated['delivered_at'] = now();
        }

        // Update Order
        $order->update([
            'status' => $validated['status'],
            'payment_status' => $validated['payment_status'],
            'tracking_number' => $validated['tracking_number'] ?? $order->tracking_number,
        ]);

        // Manage Delivery
        if (!empty($validated['courier_id']) || !empty($validated['tracking_number']) || !empty($validated['delivery_status'])) {
            $delivery = $order->delivery()->firstOrNew();
            $delivery->courier_id = $validated['courier_id'] ?? $delivery->courier_id;
            $delivery->tracking_number = $validated['tracking_number'] ?? $delivery->tracking_number;
            
            if (!empty($validated['delivery_status'])) {
                $delivery->status = $validated['delivery_status'];
            }
            
            if ($delivery->status === 'dispatched' && !$delivery->dispatched_at) {
                $delivery->dispatched_at = now();
            }
            
            if ($delivery->status === 'delivered' && !$delivery->delivered_at) {
                $delivery->delivered_at = now();
            }
            
            $delivery->save();
        }

        // --- Dispatch Notifications ---
        // Payment Status Change
        if ($validated['payment_status'] !== $originalPaymentStatus && $validated['payment_status'] === 'paid') {
            \App\Services\NotificationService::customerPaymentConfirmed($order);
        }

        if ($validated['payment_status'] !== $originalPaymentStatus && $validated['payment_status'] === 'refunded') {
            \App\Services\NotificationService::customerRefundProcessed($order);
        }

        // Order Status Change
        if ($validated['status'] !== $originalStatus) {
            switch ($validated['status']) {
                case 'confirmed':
                case 'processing':
                    \App\Services\NotificationService::customerOrderConfirmed($order);
                    break;
                case 'shipped':
                    \App\Services\NotificationService::customerOrderShipped($order);
                    break;
                case 'delivered':
                    \App\Services\NotificationService::customerOrderDelivered($order);
                    break;
                case 'cancelled':
                case 'failed':
                    \App\Services\NotificationService::customerOrderCancelled($order);
                    break;
            }
        }
        // Delivery Status Change
        if (isset($validated['delivery_status']) && isset($delivery) && $delivery->wasChanged('status')) {
             if ($validated['delivery_status'] === 'out_for_delivery') {
                 \App\Services\NotificationService::customerOutForDelivery($order);
             }
        }

        return back()->with('success', "Order #{$order->order_number} status updated.");
    }

    public function printInvoice($id)
    {
        $order = Order::with('items')->findOrFail($id);
        return view('admin.orders.invoice', compact('order'));
    }
}
