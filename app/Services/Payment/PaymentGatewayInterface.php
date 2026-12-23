<?php

namespace App\Services\Payment;

use App\Models\Order;
use Illuminate\Http\Request;

interface PaymentGatewayInterface
{
    /**
     * Process the payment for the given order.
     * Returns a PaymentResponse containing status and redirect URL if any.
     */
    public function processPayment(Order $order): PaymentResponse;

    /**
     * Verify payment status using request data (e.g. callback/IPN).
     */
    public function verifyPayment(Request $request): PaymentResponse;
}
