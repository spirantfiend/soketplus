<?php

namespace App\Services\Payment\Gateways;

use App\Models\Order;
use App\Services\Payment\PaymentGatewayInterface;
use App\Services\Payment\PaymentResponse;
use Illuminate\Http\Request;

class BankTransfer implements PaymentGatewayInterface
{
    public function processPayment(Order $order): PaymentResponse
    {
        // Bank transfer doesn't require immediate redirection to a gateway.
        return new PaymentResponse(
            isSuccess: true,
            status: 'pending',
            redirectUrl: route('checkout.success', $order->order_number),
            message: 'Order placed. Please transfer the amount to the provided bank account.'
        );
    }

    public function verifyPayment(Request $request): PaymentResponse
    {
        // Manual verification by admin
        return new PaymentResponse(
            isSuccess: true,
            status: 'pending'
        );
    }
}
