<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Support\Facades\Notification;

class NotificationService
{
    /**
     * Notify all active admins.
     */
    public static function notifyAdmins($title, $message, $type = 'info', $url = null, $icon = null)
    {
        $admins = Admin::where('is_active', true)->get();
        Notification::send($admins, new SystemNotification($title, $message, $type, $url, $icon));
    }

    /**
     * Notify a specific user.
     */
    public static function notifyUser(User $user, $title, $message, $type = 'info', $url = null, $icon = null)
    {
        $user->notify(new SystemNotification($title, $message, $type, $url, $icon));
    }

    // --- ADMIN NOTIFICATIONS ---

    public static function adminNewOrder($order)
    {
        self::notifyAdmins(
            'New Order Received',
            "Order #{$order->order_number} has been placed.",
            'success',
            route('admin.orders.show', $order->id),
            'shopping-cart'
        );
    }

    public static function adminPaymentReceived($order)
    {
        self::notifyAdmins(
            'Payment Received',
            "Payment for Order #{$order->order_number} has been confirmed.",
            'success',
            route('admin.orders.show', $order->id),
            'dollar-sign'
        );
    }

    public static function adminLowStock($product)
    {
        self::notifyAdmins(
            'Low Stock Alert',
            "Product '{$product->name}' is running low on stock ({$product->stock_quantity} left).",
            'warning',
            route('admin.inventory.index'),
            'alert-triangle'
        );
    }

    public static function adminOutOfStock($product)
    {
        self::notifyAdmins(
            'Out of Stock Alert',
            "Product '{$product->name}' is now out of stock.",
            'error',
            route('admin.inventory.index'),
            'x-circle'
        );
    }

    public static function adminNewCustomer($customer)
    {
        self::notifyAdmins(
            'New Customer Registered',
            "{$customer->name} has joined Soket Plus.",
            'info',
            route('admin.customers.show', $customer->id),
            'user-plus'
        );
    }

    public static function adminNewReview($review)
    {
        self::notifyAdmins(
            'New Review Submitted',
            "A new review was submitted for a product.",
            'info',
            route('admin.reviews.index'),
            'star'
        );
    }

    public static function adminReturnRequest($order)
    {
        self::notifyAdmins(
            'Return Request',
            "Customer has requested a return for Order #{$order->order_number}.",
            'warning',
            route('admin.orders.show', $order->id),
            'rotate-ccw'
        );
    }

    public static function adminRefundRequest($order)
    {
        self::notifyAdmins(
            'Refund Request',
            "Customer has requested a refund for Order #{$order->order_number}.",
            'warning',
            route('admin.orders.show', $order->id),
            'dollar-sign'
        );
    }

    // --- CUSTOMER NOTIFICATIONS ---

    public static function customerOrderPlaced($order)
    {
        if ($order->user) {
            self::notifyUser(
                $order->user,
                'Order Placed Successfully',
                "Your order #{$order->order_number} has been placed and is awaiting confirmation.",
                'success',
                route('account.order.detail', $order->order_number),
                'shopping-bag'
            );
        }
        if ($order->customer_email) {
            \Illuminate\Support\Facades\Mail::to($order->customer_email)->send(new \App\Mail\OrderConfirmationMail());
        }
    }

    public static function customerOrderConfirmed($order)
    {
        if ($order->user) {
            self::notifyUser(
                $order->user,
                'Order Confirmed',
                "Your order #{$order->order_number} is confirmed and is being processed.",
                'info',
                route('account.order.detail', $order->order_number),
                'check-circle'
            );
        }
        if ($order->customer_email) {
            \Illuminate\Support\Facades\Mail::to($order->customer_email)->send(new \App\Mail\OrderProcessingMail());
        }
        if ($order->customer_phone) {
            app(\App\Services\Sms\SmsService::class)->sendOrderConfirmation($order->customer_phone, $order);
        }
    }

    public static function customerPaymentConfirmed($order)
    {
        if ($order->user) {
            self::notifyUser(
                $order->user,
                'Payment Confirmed',
                "We've received your payment for order #{$order->order_number}.",
                'success',
                route('account.order.detail', $order->order_number),
                'credit-card'
            );
        }
        if ($order->customer_email) {
            \Illuminate\Support\Facades\Mail::to($order->customer_email)->send(new \App\Mail\PaymentConfirmationMail());
        }
    }

    public static function customerOrderShipped($order)
    {
        if ($order->user) {
            self::notifyUser(
                $order->user,
                'Order Shipped',
                "Your order #{$order->order_number} has been shipped.",
                'info',
                route('account.order.detail', $order->order_number),
                'truck'
            );
        }
        if ($order->customer_email) {
            \Illuminate\Support\Facades\Mail::to($order->customer_email)->send(new \App\Mail\OrderShippedMail());
        }
        if ($order->customer_phone) {
            app(\App\Services\Sms\SmsService::class)->sendOrderShipped($order->customer_phone, $order);
        }
    }

    public static function customerOutForDelivery($order)
    {
        if ($order->user) {
            self::notifyUser(
                $order->user,
                'Out for Delivery',
                "Your order #{$order->order_number} is out for delivery today!",
                'info',
                route('account.order.detail', $order->order_number),
                'map-pin'
            );
        }
        if ($order->customer_email) {
            \Illuminate\Support\Facades\Mail::to($order->customer_email)->send(new \App\Mail\OutForDeliveryMail());
        }
    }

    public static function customerOrderDelivered($order)
    {
        if ($order->user) {
            self::notifyUser(
                $order->user,
                'Order Delivered',
                "Your order #{$order->order_number} has been delivered successfully.",
                'success',
                route('account.order.detail', $order->order_number),
                'package-check'
            );
        }
        if ($order->customer_email) {
            \Illuminate\Support\Facades\Mail::to($order->customer_email)->send(new \App\Mail\DeliveredMail());
        }
        if ($order->customer_phone) {
            app(\App\Services\Sms\SmsService::class)->sendDelivery($order->customer_phone, $order);
        }
    }

    public static function customerOrderCancelled($order)
    {
        if ($order->user) {
            self::notifyUser(
                $order->user,
                'Order Cancelled',
                "Your order #{$order->order_number} has been cancelled.",
                'error',
                route('account.order.detail', $order->order_number),
                'x-circle'
            );
        }
        if ($order->customer_email) {
            \Illuminate\Support\Facades\Mail::to($order->customer_email)->send(new \App\Mail\CancelledMail());
        }
    }

    public static function customerRefundProcessed($order)
    {
        if ($order->user) {
            self::notifyUser(
                $order->user,
                'Refund Processed',
                "A refund for order #{$order->order_number} has been processed.",
                'success',
                route('account.order.detail', $order->order_number),
                'refresh-cw'
            );
        }
        if ($order->customer_email) {
            \Illuminate\Support\Facades\Mail::to($order->customer_email)->send(new \App\Mail\RefundMail());
        }
    }
}
