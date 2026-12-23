<?php

namespace App\Services\Payment\Gateways;

use App\Models\Order;
use App\Services\Payment\PaymentGatewayInterface;
use App\Services\Payment\PaymentResponse;
use Illuminate\Http\Request;

class CashOnDelivery implements PaymentGatewayInterface
{
    public function processPayment(Order $order): PaymentResponse
    {
        // COD doesn't require redirection.
        return new PaymentResponse(
            isSuccess: true,
            status: 'pending',
            redirectUrl: route('checkout.success', $order->order_number),
            message: 'Order placed successfully with Cash on Delivery.'
        );
    }

    public function verifyPayment(Request $request): PaymentResponse
    {
        // Not applicable for COD
        return new PaymentResponse(
            isSuccess: true,
            status: 'pending'
        );
    }
}
