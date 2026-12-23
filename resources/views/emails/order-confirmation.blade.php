<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Order Confirmation #{{ $order->order_number }}</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f8fafc; color: #1e293b; margin: 0; padding: 24px;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; overflow: hidden;">
        
        <!-- Header -->
        <div style="background-color: #0f172a; padding: 24px; text-align: center;">
            <h1 style="color: #ffffff; margin: 0; font-size: 20px; font-weight: 800; letter-spacing: 1px;">SOKET PLUS</h1>
            <p style="color: #f97316; margin: 4px 0 0 0; font-size: 11px; font-weight: 700; text-transform: uppercase;">Official Electrical Factory Store</p>
        </div>

        <div style="padding: 24px;">
            <h2 style="color: #0f172a; font-size: 18px; margin-top: 0;">Order Confirmed!</h2>
            <p style="font-size: 13px; line-height: 1.6; color: #475569;">
                Dear <strong>{{ $order->customer_name }}</strong>,<br>
                Thank you for choosing Soket Plus. We have registered your electrical supplies order <strong>#{{ $order->order_number }}</strong>.
            </p>

            <!-- Order Details Box -->
            <div style="background-color: #f1f5f9; padding: 16px; border-radius: 12px; margin: 20px 0; font-size: 12px;">
                <p style="margin: 4px 0;"><strong>Order Reference:</strong> {{ $order->order_number }}</p>
                <p style="margin: 4px 0;"><strong>Recipient:</strong> {{ $order->customer_name }} ({{ $order->customer_phone }})</p>
                <p style="margin: 4px 0;"><strong>Shipping Destination:</strong> {{ $order->address_line1 }}, {{ $order->city }}</p>
                <p style="margin: 4px 0;"><strong>Courier Method:</strong> {{ $order->courier_name ?: 'Standard District Dispatch' }}</p>
                <p style="margin: 4px 0;"><strong>Payment Method:</strong> {{ strtoupper($order->payment_method) }} ({{ ucfirst($order->payment_status) }})</p>
            </div>

            <!-- Items Table -->
            <table style="width: 100%; border-collapse: collapse; font-size: 12px; margin-bottom: 20px;">
                <thead>
                    <tr style="border-bottom: 2px solid #e2e8f0; text-align: left; color: #64748b;">
                        <th style="padding: 8px 0;">Product</th>
                        <th style="padding: 8px 0; text-align: center;">Qty</th>
                        <th style="padding: 8px 0; text-align: right;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 10px 0;">
                                <strong style="color: #0f172a;">{{ $item->product_name }}</strong>
                                @if($item->variant_name)
                                    <div style="color: #0284c7; font-size: 11px;">{{ $item->variant_name }}</div>
                                @endif
                            </td>
                            <td style="padding: 10px 0; text-align: center; color: #475569;">{{ $item->quantity }}</td>
                            <td style="padding: 10px 0; text-align: right; font-weight: bold; color: #0f172a;">৳{{ number_format($item->total_price, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2" style="padding: 6px 0; text-align: right; color: #64748b;">Subtotal:</td>
                        <td style="padding: 6px 0; text-align: right; font-weight: bold;">৳{{ number_format($order->subtotal, 2) }}</td>
                    </tr>
                    @if($order->discount_amount > 0)
                        <tr>
                            <td colspan="2" style="padding: 6px 0; text-align: right; color: #16a34a;">Discount:</td>
                            <td style="padding: 6px 0; text-align: right; color: #16a34a; font-weight: bold;">-৳{{ number_format($order->discount_amount, 2) }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td colspan="2" style="padding: 6px 0; text-align: right; color: #64748b;">Delivery Charge:</td>
                        <td style="padding: 6px 0; text-align: right; font-weight: bold;">৳{{ number_format($order->shipping_cost, 2) }}</td>
                    </tr>
                    <tr style="border-top: 2px solid #e2e8f0; font-size: 14px;">
                        <td colspan="2" style="padding: 10px 0; text-align: right; font-weight: 800; color: #0f172a;">Grand Total:</td>
                        <td style="padding: 10px 0; text-align: right; font-weight: 800; color: #0284c7;">৳{{ number_format($order->grand_total, 2) }}</td>
                    </tr>
                </tfoot>
            </table>

            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ route('orders.track') }}" style="background-color: #0284c7; color: #ffffff; text-decoration: none; padding: 12px 24px; border-radius: 8px; font-size: 12px; font-weight: bold; display: inline-block;">
                    Track Order Status
                </a>
            </div>

            <p style="font-size: 11px; color: #94a3b8; line-height: 1.5; border-top: 1px solid #f1f5f9; padding-top: 16px;">
                Have questions regarding electrical specifications or dispatch? Reach our Dhaka Hotline: <strong>+880 1408-992449</strong> (Wholesale: +880 9638-268150) or email <a href="mailto:sales@soketplus.com" style="color: #0284c7;">sales@soketplus.com</a>.
            </p>
        </div>
    </div>
</body>
</html>
