<?php

namespace App\Services\Notifications;

use App\Contracts\NotificationChannel;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class HttpWhatsAppChannel implements NotificationChannel
{
    public function send(string $recipient, string $message, array $context = []): bool
    {
        $endpoint = (string) config('library.whatsapp_endpoint');
        if ($endpoint === '') {
            Log::warning('WHATSAPP_HTTP_ENDPOINT belum diatur; pesan dilewati.', ['recipient' => $recipient]);

            return false;
        }

        $token = (string) config('library.whatsapp_token');
        $response = Http::withToken($token)
            ->timeout(10)
            ->post($endpoint, [
                'to' => $recipient,
                'message' => $message,
                'context' => $context,
            ]);

        return $response->successful();
    }
}
