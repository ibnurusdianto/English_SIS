<?php

namespace App\Services;

use App\Enums\LoanStatus;
use App\Models\Loan;
use App\Models\ReminderLog;
use App\Notifications\LoanDueReminderNotification;
use App\Support\FeatureFlag;
use Illuminate\Support\Carbon;

class DueReminderService
{
    public function __construct(
        private readonly LibrarySettingService $settings,
    ) {}

    public function dispatchReminders(?Carbon $today = null): array
    {
        if (! FeatureFlag::enabled('library_due_reminders')) {
            return ['before_due' => 0, 'overdue' => 0, 'total' => 0];
        }

        $now = ($today?->copy() ?? now('Asia/Jakarta'))->timezone('Asia/Jakarta')->startOfDay();
        $daysBefore = $this->settings->reminderDaysBefore();
        $overdueInterval = $this->settings->reminderOverdueIntervalDays();

        $beforeDueDate = $now->copy()->addDays($daysBefore);

        $loans = Loan::query()
            ->with(['book', 'member.user', 'member.student.guardians.user', 'member.tutor'])
            ->whereIn('status', [LoanStatus::Borrowed->value, LoanStatus::Overdue->value])
            ->get();

        $beforeDueCount = 0;
        $overdueCount = 0;

        foreach ($loans as $loan) {
            $dueDate = $loan->due_date->copy()->startOfDay();

            if ($dueDate->greaterThanOrEqualTo($now) && $dueDate->lessThanOrEqualTo($beforeDueDate)) {
                $alreadySentTodayOrCycle = ReminderLog::query()
                    ->where('loan_id', $loan->id)
                    ->where('reminder_type', 'before_due')
                    ->whereDate('reminder_date', '>=', $now->copy()->subDays(max(1, $daysBefore))->toDateString())
                    ->exists();

                if (! $alreadySentTodayOrCycle && $this->sendForLoan($loan, 'before_due', $now)) {
                    $beforeDueCount++;
                }

                continue;
            }

            if ($dueDate->lessThan($now)) {
                $lastOverdue = ReminderLog::query()
                    ->where('loan_id', $loan->id)
                    ->where('reminder_type', 'overdue')
                    ->orderByDesc('reminder_date')
                    ->first();

                $shouldSendOverdue = $lastOverdue === null
                    || $lastOverdue->reminder_date->copy()->startOfDay()->diffInDays($now) >= $overdueInterval;

                if ($shouldSendOverdue && $this->sendForLoan($loan, 'overdue', $now)) {
                    $overdueCount++;
                }
            }
        }

        return [
            'before_due' => $beforeDueCount,
            'overdue' => $overdueCount,
            'total' => $beforeDueCount + $overdueCount,
        ];
    }

    public function sendForLoan(Loan $loan, string $reminderType, ?Carbon $date = null): bool
    {
        $now = ($date?->copy() ?? now('Asia/Jakarta'))->timezone('Asia/Jakarta')->startOfDay();

        $alreadyLogged = ReminderLog::query()
            ->where('loan_id', $loan->id)
            ->where('reminder_type', $reminderType)
            ->whereDate('reminder_date', $now->toDateString())
            ->exists();

        if ($alreadyLogged) {
            return false;
        }

        $loan->loadMissing(['book', 'member.user', 'member.student.guardians.user', 'member.tutor']);

        $bookTitle = $loan->book?->title ?? 'Buku';
        $dueText = $loan->due_date->format('d/m/Y');
        $message = $reminderType === 'overdue'
            ? "Pengingat Terlambat: Buku \"{$bookTitle}\" ({$loan->loan_code}) sudah melewati jatuh tempo ({$dueText}). Mohon segera dikembalikan ke perpustakaan."
            : "Pengingat Jatuh Tempo: Buku \"{$bookTitle}\" ({$loan->loan_code}) akan jatuh tempo pada {$dueText}.";

        $memberUser = $loan->member?->user;
        if ($memberUser !== null) {
            $memberUser->notify(new LoanDueReminderNotification($loan, $reminderType, $message));
        }

        if ($loan->member?->student !== null) {
            foreach ($loan->member->student->guardians as $guardian) {
                if ($guardian->user !== null) {
                    $guardian->user->notify(new LoanDueReminderNotification($loan, $reminderType, $message));
                }
            }
        }

        ReminderLog::query()->create([
            'loan_id' => $loan->id,
            'member_id' => $loan->member_id,
            'reminder_type' => $reminderType,
            'reminder_date' => $now->toDateString(),
            'channel' => 'database+whatsapp',
            'status' => 'sent',
            'message' => $message,
            'sent_at' => now('Asia/Jakarta'),
        ]);

        $loan->update(['reminder_sent_at' => now('Asia/Jakarta')]);

        return true;
    }
}
