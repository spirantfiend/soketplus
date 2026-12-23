<?php

namespace App\Services\Payment;

class PaymentResponse
{
    public bool $isSuccess;
    public string $status; // pending, processing, paid, failed, cancelled, refunded, partially_refunded
    public ?string $redirectUrl;
    public ?string $transactionId;
    public ?string $message;

    public function __construct(
        bool $isSuccess,
        string $status,
        ?string $redirectUrl = null,
        ?string $transactionId = null,
        ?string $message = null
    ) {
        $this->isSuccess = $isSuccess;
        $this->status = $status;
        $this->redirectUrl = $redirectUrl;
        $this->transactionId = $transactionId;
        $this->message = $message;
    }
}
