<?php

namespace App\Services\Payment\Gateways;

use App\Models\Order;
use App\Services\Payment\PaymentGatewayInterface;
use App\Services\Payment\PaymentResponse;
use Illuminate\Http\Request;

class Bkash implements PaymentGatewayInterface
{
    public function processPayment(Order $order): PaymentResponse
    {
        // Architecture prepared for direct bKash API integration later.
        // For now, it might just return a manual instruction URL or pending state.
        return new PaymentResponse(
            isSuccess: true,
            status: 'pending',
            redirectUrl: route('checkout.success', $order->order_number),
            message: 'Please complete bKash manual payment.'
        );
    }

    public function verifyPayment(Request $request): PaymentResponse
    {
        // Future: verify via bKash API / Execute Payment
        return new PaymentResponse(
            isSuccess: true,
            status: 'paid'
        );
    }
}
