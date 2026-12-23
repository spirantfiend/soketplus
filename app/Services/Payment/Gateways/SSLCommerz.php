<?php

namespace App\Services\Payment\Gateways;

use App\Models\Order;
use App\Services\Payment\PaymentGatewayInterface;
use App\Services\Payment\PaymentResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SSLCommerz implements PaymentGatewayInterface
{
    protected string $storeId;
    protected string $storePassword;
    protected string $apiUrl;

    public function __construct()
    {
        $this->storeId = config('services.sslcommerz.store_id');
        $this->storePassword = config('services.sslcommerz.store_password');
        $this->apiUrl = config('services.sslcommerz.sandbox')
            ? 'https://sandbox.sslcommerz.com/gwprocess/v3/api.php'
            : 'https://securepay.sslcommerz.com/gwprocess/v3/api.php';
    }

    public function processPayment(Order $order): PaymentResponse
    {
        $postData = [
            'store_id' => $this->storeId,
            'store_passwd' => $this->storePassword,
            'total_amount' => $order->grand_total,
            'currency' => 'BDT',
            'tran_id' => $order->order_number,
            'success_url' => route('payment.success', ['gateway' => 'sslcommerz']),
            'fail_url' => route('payment.fail', ['gateway' => 'sslcommerz']),
            'cancel_url' => route('payment.cancel', ['gateway' => 'sslcommerz']),
            'cus_name' => $order->customer_name,
            'cus_email' => $order->customer_email ?? 'customer@example.com',
            'cus_phone' => $order->customer_phone,
            'cus_add1' => $order->address_line1,
            'cus_city' => $order->city,
            'cus_country' => 'Bangladesh',
            'shipping_method' => 'NO',
            'product_name' => 'Electrical Products',
            'product_category' => 'General',
            'product_profile' => 'general',
        ];

        try {
            $response = Http::asForm()->post($this->apiUrl, $postData);
            $result = $response->json();

            if (isset($result['status']) && $result['status'] === 'SUCCESS') {
                return new PaymentResponse(
                    isSuccess: true,
                    status: 'pending',
                    redirectUrl: $result['GatewayPageURL']
                );
            }

            return new PaymentResponse(
                isSuccess: false,
                status: 'failed',
                message: $result['failedreason'] ?? 'Failed to connect with SSLCommerz'
            );
        } catch (\Exception $e) {
            return new PaymentResponse(
                isSuccess: false,
                status: 'failed',
                message: 'Payment gateway error: ' . $e->getMessage()
            );
        }
    }

    public function verifyPayment(Request $request): PaymentResponse
    {
        $status = $request->input('status');
        $tranId = $request->input('tran_id');

        if ($status === 'VALID' || $status === 'VALIDATED') {
            return new PaymentResponse(
                isSuccess: true,
                status: 'paid',
                transactionId: $tranId
            );
        }

        if ($status === 'FAILED') {
            return new PaymentResponse(
                isSuccess: false,
                status: 'failed',
                transactionId: $tranId
            );
        }

        if ($status === 'CANCELLED') {
            return new PaymentResponse(
                isSuccess: false,
                status: 'cancelled',
                transactionId: $tranId
            );
        }

        return new PaymentResponse(
            isSuccess: false,
            status: 'failed',
            transactionId: $tranId,
            message: 'Unknown status'
        );
    }
}
