<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Payment\PaymentGatewayFactory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function success(Request $request, $gatewayName)
    {
        try {
            $gateway = PaymentGatewayFactory::make($gatewayName);
            $response = $gateway->verifyPayment($request);
            
            $tranId = $response->transactionId ?? $request->input('tran_id');
            if ($tranId) {
                $order = Order::where('order_number', $tranId)->first();
                if ($order && $response->isSuccess) {
                    $order->update([
                        'payment_status' => 'paid',
                        'status' => 'processing',
                        'tracking_number' => $request->input('bank_tran_id')
                    ]);
                    return redirect()->route('checkout.success', $order->order_number)->with('success', 'Payment successful!');
                }
            }
        } catch (\Exception $e) {
            Log::error("Payment success handling failed: " . $e->getMessage());
        }

        return redirect()->route('home')->with('error', 'Payment could not be verified.');
    }

    public function fail(Request $request, $gatewayName)
    {
        $tranId = $request->input('tran_id');
        if ($tranId) {
            $order = Order::where('order_number', $tranId)->first();
            if ($order) {
                $order->update(['payment_status' => 'failed']);
                return redirect()->route('checkout.success', $order->order_number)->with('error', 'Payment failed.');
            }
        }
        return redirect()->route('home')->with('error', 'Payment failed.');
    }

    public function cancel(Request $request, $gatewayName)
    {
        $tranId = $request->input('tran_id');
        if ($tranId) {
            $order = Order::where('order_number', $tranId)->first();
            if ($order) {
                $order->update(['payment_status' => 'cancelled']);
                return redirect()->route('checkout.success', $order->order_number)->with('error', 'Payment cancelled.');
            }
        }
        return redirect()->route('home')->with('error', 'Payment cancelled.');
    }
}
