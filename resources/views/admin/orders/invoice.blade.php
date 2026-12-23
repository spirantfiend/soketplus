<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $order->order_number }} — Soket Plus</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased p-6 sm:p-10 text-xs">

    <!-- Top Action Bar -->
    <div class="max-w-4xl mx-auto mb-6 flex justify-between items-center no-print">
        <a href="{{ route('admin.orders.show', $order->id) }}" class="text-xs font-bold text-blue-600 hover:underline">
            &larr; Back to Order Management
        </a>
        <button onclick="window.print()" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg shadow-md transition">
            Print Invoice
        </button>
    </div>

    <!-- Official Invoice Document -->
    <div class="max-w-4xl mx-auto bg-white p-10 rounded-2xl shadow-sm border border-slate-200 space-y-8">
        
        <!-- Header: Logo & Store Meta -->
        <div class="flex justify-between items-start pb-8 border-b-2 border-slate-900">
            <div>
                <img loading="lazy" src="{{ asset('images/logo.png') }}" alt="Soket Plus" class="h-12 w-auto mb-2">
                <div class="font-bold text-slate-900 text-sm">SOKET PLUS</div>
                <div class="text-slate-500">Electrical & Electronics Solutions</div>
                <div class="text-slate-500">Plot 42, Electric Avenue, Commercial Hub, Dhaka 1212</div>
                <div class="text-slate-500">Tel: +880 1408-992449 (Wholesale: +880 9638-268150) | sales@soketplus.com</div>
            </div>

            <div class="text-right">
                <div class="text-3xl font-black text-slate-900 uppercase tracking-tight">INVOICE</div>
                <div class="font-mono text-sm font-bold text-blue-700 mt-1">#{{ $order->order_number }}</div>
                <div class="text-slate-500 mt-2">Date: {{ $order->created_at->format('M d, Y') }}</div>
                <div class="text-slate-500">Payment: <strong class="uppercase text-slate-800">{{ $order->payment_method }} ({{ $order->payment_status }})</strong></div>
            </div>
        </div>

        <!-- Billed To / Shipped To -->
        <div class="grid grid-cols-2 gap-8 text-xs">
            <div>
                <div class="font-bold uppercase tracking-wider text-slate-400 text-[10px] mb-1">Billing Address:</div>
                <div class="font-bold text-slate-900 text-sm">{{ $order->customer_name }}</div>
                @if($order->company_name)
                    <div class="font-bold text-blue-700">{{ $order->company_name }}</div>
                    @if($order->company_vat_number)
                        <div>BIN/VAT ID: <strong>{{ $order->company_vat_number }}</strong></div>
                    @endif
                @endif
                <div class="text-slate-600 mt-1">Phone: {{ $order->customer_phone }}</div>
                <div class="text-slate-600">Email: {{ $order->customer_email }}</div>
            </div>

            <div>
                <div class="font-bold uppercase tracking-wider text-slate-400 text-[10px] mb-1">Shipping Address:</div>
                <div class="text-slate-800 font-medium">{{ $order->address_line1 }}</div>
                @if($order->address_line2) <div class="text-slate-800">{{ $order->address_line2 }}</div> @endif
                <div class="text-slate-800">{{ $order->city }} {{ $order->postal_code }}</div>
                @if($order->tracking_number)
                    <div class="mt-2 text-[11px] text-slate-600 font-mono">Carrier Tracking: {{ $order->courier_name }} ({{ $order->tracking_number }})</div>
                @endif
            </div>
        </div>

        <!-- Itemized Table -->
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b-2 border-slate-900 text-[10px] font-black uppercase tracking-wider text-slate-600">
                    <th class="py-3 px-2">Product</th>
                    <th class="py-3 px-2">SKU</th>
                    <th class="py-3 px-2 text-right">Price</th>
                    <th class="py-3 px-2 text-center">Qty</th>
                    <th class="py-3 px-2 text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($order->items as $item)
                    <tr>
                        <td class="py-3.5 px-2">
                            <div class="font-bold text-slate-900">{{ $item->product_name }}</div>
                            @if($item->variant_name)
                                <div class="text-[10px] text-blue-600">{{ $item->variant_name }}</div>
                            @endif
                        </td>
                        <td class="py-3.5 px-2 font-mono text-[10px] text-slate-500">{{ $item->sku }}</td>
                        <td class="py-3.5 px-2 text-right">৳{{ number_format($item->unit_price, 2) }}</td>
                        <td class="py-3.5 px-2 text-center font-bold">{{ $item->quantity }}</td>
                        <td class="py-3.5 px-2 text-right font-bold text-slate-900">৳{{ number_format($item->total_price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals Calculation -->
        <div class="flex justify-end pt-4">
            <div class="w-64 space-y-2 text-xs">
                <div class="flex justify-between text-slate-600">
                    <span>Subtotal:</span>
                    <span class="font-bold text-slate-900">৳{{ number_format($order->subtotal, 2) }}</span>
                </div>
                @if($order->discount_amount > 0)
                    <div class="flex justify-between text-emerald-700 font-bold">
                        <span>Discount:</span>
                        <span>-৳{{ number_format($order->discount_amount, 2) }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-slate-600">
                    <span>Shipping:</span>
                    <span class="font-bold text-slate-900">{{ $order->shipping_cost == 0 ? 'FREE' : '৳' . number_format($order->shipping_cost, 2) }}</span>
                </div>
                <div class="flex justify-between text-slate-600">
                    <span>Tax:</span>
                    <span class="font-bold text-slate-900">৳{{ number_format($order->tax_amount ?? 0, 2) }}</span>
                </div>
                <div class="pt-3 border-t-2 border-slate-900 flex justify-between items-baseline text-sm font-black text-slate-900">
                    <span>Grand Total:</span>
                    <span class="text-xl text-blue-700">৳{{ number_format($order->grand_total, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Warranty / Return Note -->
        <div class="mt-8 p-4 bg-slate-50 border border-slate-200 rounded-xl text-[10px] text-slate-600 leading-relaxed">
            <div class="font-bold text-slate-800 mb-1 uppercase tracking-wider">Warranty & Return Policy Note</div>
            <ul class="list-disc list-inside space-y-1">
                <li>Original invoice is mandatory for claiming any warranty.</li>
                <li>Items can be returned within 7 days of delivery only if unused and in original packaging.</li>
                <li>Damages caused by improper installation or voltage fluctuations are not covered under warranty.</li>
            </ul>
        </div>

        <!-- Footer Signatures -->
        <div class="pt-16 grid grid-cols-2 gap-8 text-center text-xs text-slate-400">
            <div>
                <div class="border-t border-slate-300 w-48 mx-auto pt-1 text-slate-600">Customer Receiver Signature</div>
            </div>
            <div>
                <div class="border-t border-slate-300 w-48 mx-auto pt-1 text-slate-600">For Soket Plus Authorized Officer</div>
            </div>
        </div>

    </div>

</body>
</html>
