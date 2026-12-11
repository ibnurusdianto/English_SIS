<?php

namespace App\Notifications;

use App\Models\Loan;
use App\Services\Notifications\WhatsAppBroadcastChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class LoanDueReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Loan $loan,
        public readonly string $reminderType,
        public readonly string $messageText,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', WhatsAppBroadcastChannel::class];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'loan_id' => $this->loan->id,
            'loan_code' => $this->loan->loan_code,
            'book_title' => $this->loan->book?->title ?? '-',
            'due_date' => $this->loan->due_date?->toDateString(),
            'reminder_type' => $this->reminderType,
            'message' => $this->messageText,
        ];
    }

    public function toWhatsApp(object $notifiable): array
    {
        $recipient = $notifiable->guardian?->phone
            ?? $notifiable->tutor?->phone
            ?? $notifiable->email
            ?? '';

        return [
            'recipient' => (string) $recipient,
            'message' => $this->messageText,
            'context' => [
                'loan_id' => $this->loan->id,
                'reminder_type' => $this->reminderType,
            ],
        ];
    }
}
