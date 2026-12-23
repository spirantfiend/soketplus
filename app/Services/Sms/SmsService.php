<?php

namespace App\Services\Sms;

use App\Contracts\SmsProviderInterface;

class SmsService
{
    protected SmsProviderInterface $provider;

    public function __construct(SmsProviderInterface $provider)
    {
        $this->provider = $provider;
    }

    /**
     * Send order confirmation SMS
     */
    public function sendOrderConfirmation(string $phone, $order): bool
    {
        $message = "Soket Plus: Your order #{$order->order_number} has been confirmed. Total: ৳{$order->total_amount}.";
        return $this->provider->send($phone, $message);
    }

    /**
     * Send order shipped SMS
     */
    public function sendOrderShipped(string $phone, $order): bool
    {
        $message = "Soket Plus: Great news! Your order #{$order->order_number} has been shipped.";
        return $this->provider->send($phone, $message);
    }

    /**
     * Send delivery SMS
     */
    public function sendDelivery(string $phone, $order): bool
    {
        $message = "Soket Plus: Your order #{$order->order_number} has been delivered. Thank you for shopping with us!";
        return $this->provider->send($phone, $message);
    }

    /**
     * Send OTP SMS
     */
    public function sendOtp(string $phone, string $otp): bool
    {
        $message = "Soket Plus: Your verification code is {$otp}. Do not share this code with anyone.";
        return $this->provider->send($phone, $message);
    }
}
