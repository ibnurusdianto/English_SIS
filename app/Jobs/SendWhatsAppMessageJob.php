<?php

namespace App\Jobs;

use App\Contracts\NotificationChannel;
use App\Models\WhatsAppLog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendWhatsAppMessageJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $logId,
    ) {}

    public function handle(NotificationChannel $channel): void
    {
        $log = WhatsAppLog::query()->find($this->logId);
        if ($log === null) {
            return;
        }

        $ok = $channel->send($log->recipient, $log->message, $log->context ?? []);

        $log->update([
            'driver' => (string) config('library.whatsapp_driver', 'log'),
            'status' => $ok ? 'sent' : 'failed',
            'sent_at' => now(),
        ]);
    }
}
