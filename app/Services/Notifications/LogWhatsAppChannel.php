<?php

namespace App\Services\Notifications;

use App\Contracts\NotificationChannel;
use Illuminate\Support\Facades\Log;

class LogWhatsAppChannel implements NotificationChannel
{
    public function send(string $recipient, string $message, array $context = []): bool
    {
        Log::info('[WhatsApp Log Driver]', [
            'recipient' => $recipient,
            'message' => $message,
            'context' => $context,
        ]);

        return true;
    }
}
