<?php

namespace App\Services\Notifications;

use App\Contracts\NotificationChannel;
use App\Models\WhatsAppLog;
use App\Support\FeatureFlag;
use Illuminate\Notifications\Notification;

class WhatsAppBroadcastChannel
{
    public function __construct(
        private readonly NotificationChannel $channel,
    ) {}

    public function send(object $notifiable, Notification $notification): void
    {
        if (! FeatureFlag::enabled('whatsapp_notifications')) {
            return;
        }

        if (! method_exists($notification, 'toWhatsApp')) {
            return;
        }

        $payload = $notification->toWhatsApp($notifiable);

        if (($payload['recipient'] ?? '') === '') {
            return;
        }

        $ok = $this->channel->send(
            $payload['recipient'],
            $payload['message'],
            $payload['context'] ?? [],
        );

        WhatsAppLog::query()->create([
            'recipient' => $payload['recipient'],
            'message' => $payload['message'],
            'driver' => (string) config('library.whatsapp_driver', 'log'),
            'status' => $ok ? 'sent' : 'failed',
            'context' => $payload['context'] ?? [],
            'sent_at' => now('Asia/Jakarta'),
        ]);
    }
}
