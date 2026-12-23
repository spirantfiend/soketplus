<?php

namespace App\Services\Sms;

use App\Contracts\SmsProviderInterface;
use Illuminate\Support\Facades\Log;

class LogSmsProvider implements SmsProviderInterface
{
    public function send(string $phone, string $message): bool
    {
        // For development or when no real provider is configured
        Log::info("SMS to {$phone}: {$message}");
        return true;
    }
}
