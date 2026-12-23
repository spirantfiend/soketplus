<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Order Alert #{{ $order->order_number }}</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f8fafc; color: #1e293b; margin: 0; padding: 24px;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; padding: 24px;">
        <h2 style="color: #0f172a; margin-top: 0;">⚡ New Order Received #{{ $order->order_number }}</h2>
        <p style="font-size: 13px; color: #475569;">
            A new electrical order of <strong>৳{{ number_format($order->grand_total, 2) }}</strong> has been placed on the Soket Plus store.
        </p>

        <div style="background-color: #f8fafc; padding: 16px; border-radius: 12px; font-size: 12px; line-height: 1.6; margin: 16px 0;">
            <div><strong>Customer:</strong> {{ $order->customer_name }}</div>
            <div><strong>Phone:</strong> {{ $order->customer_phone }}</div>
            <div><strong>Email:</strong> {{ $order->customer_email }}</div>
            <div><strong>Address:</strong> {{ $order->address_line1 }}, {{ $order->city }}</div>
            <div><strong>Payment Method:</strong> {{ strtoupper($order->payment_method) }}</div>
            <div><strong>Total Items:</strong> {{ $order->items->sum('quantity') }} units</div>
            <div><strong>Total Amount:</strong> ৳{{ number_format($order->grand_total, 2) }}</div>
        </div>

        <div style="margin-top: 20px;">
            <a href="{{ route('admin.orders.show', $order->id) }}" style="background-color: #0f172a; color: #ffffff; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 12px; font-weight: bold; display: inline-block;">
                View Order in Admin Panel
            </a>
        </div>
    </div>
</body>
</html>
