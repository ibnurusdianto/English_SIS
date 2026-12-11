<?php

namespace App\Console\Commands;

use App\Services\DueReminderService;
use App\Services\FineCalculator;
use App\Support\FeatureFlag;
use Illuminate\Console\Command;

class SendDueRemindersCommand extends Command
{
    protected $signature = 'library:send-due-reminders';

    protected $description = 'Sinkronisasi denda berjalan dan kirim pengingat jatuh tempo perpustakaan.';

    public function handle(DueReminderService $reminders, FineCalculator $fines): int
    {
        if (FeatureFlag::enabled('library_fines')) {
            $syncedFines = $fines->syncRunningFines();
            $this->info("Denda berjalan diperbarui: {$syncedFines} pinjaman.");
        }

        if (! FeatureFlag::enabled('library_due_reminders')) {
            $this->comment('Fitur pengingat jatuh tempo sedang nonaktif.');

            return self::SUCCESS;
        }

        $result = $reminders->dispatchReminders();
        $this->info("Pengingat terkirim: {$result['total']} (H-N: {$result['before_due']}, Terlambat: {$result['overdue']}).");

        return self::SUCCESS;
    }
}
