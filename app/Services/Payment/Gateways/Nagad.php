<?php

namespace App\Services\Payment\Gateways;

use App\Models\Order;
use App\Services\Payment\PaymentGatewayInterface;
use App\Services\Payment\PaymentResponse;
use Illuminate\Http\Request;

class Nagad implements PaymentGatewayInterface
{
    public function processPayment(Order $order): PaymentResponse
    {
        // Architecture prepared for direct Nagad API integration later.
        return new PaymentResponse(
            isSuccess: true,
            status: 'pending',
            redirectUrl: route('checkout.success', $order->order_number),
            message: 'Please complete Nagad manual payment.'
        );
    }

    public function verifyPayment(Request $request): PaymentResponse
    {
        // Future: verify via Nagad API
        return new PaymentResponse(
            isSuccess: true,
            status: 'paid'
        );
    }
}
