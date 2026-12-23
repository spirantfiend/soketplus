<?php

namespace App\Services\Payment;

use App\Services\Payment\Gateways\BankTransfer;
use App\Services\Payment\Gateways\Bkash;
use App\Services\Payment\Gateways\CashOnDelivery;
use App\Services\Payment\Gateways\Nagad;
use App\Services\Payment\Gateways\SSLCommerz;
use InvalidArgumentException;

class PaymentGatewayFactory
{
    public static function make(string $method): PaymentGatewayInterface
    {
        return match ($method) {
            'cod' => new CashOnDelivery(),
            'sslcommerz', 'online_payment' => new SSLCommerz(),
            'bkash', 'bkash_manual' => new Bkash(),
            'nagad', 'nagad_manual' => new Nagad(),
            'bank_transfer' => new BankTransfer(),
            default => throw new InvalidArgumentException("Unsupported payment method: {$method}"),
        };
    }
}
