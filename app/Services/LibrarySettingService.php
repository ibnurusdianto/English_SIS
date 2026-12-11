<?php

namespace App\Services;

use App\Models\Setting;

class LibrarySettingService
{
    public function fineRatePerDay(): int
    {
        return (int) (Setting::getValue('library_fine_rate_per_day') ?? config('library.fine_rate_per_day', 1000));
    }

    public function fineMaxCap(): int
    {
        return (int) (Setting::getValue('library_fine_max_cap') ?? config('library.fine_max_cap', 50000));
    }

    public function fineExcludeHolidays(): bool
    {
        $val = Setting::getValue('library_fine_exclude_holidays');

        return $val !== null ? filter_var($val, FILTER_VALIDATE_BOOLEAN) : (bool) config('library.fine_exclude_holidays', true);
    }

    public function blockBorrowOnUnpaidFine(): bool
    {
        $val = Setting::getValue('library_block_borrow_on_unpaid_fine');

        return $val !== null ? filter_var($val, FILTER_VALIDATE_BOOLEAN) : (bool) config('library.block_borrow_on_unpaid_fine', true);
    }

    public function loanDurationDays(): int
    {
        return max(1, (int) (Setting::getValue('library_loan_duration_days') ?? config('library.loan_duration_days', 7)));
    }

    public function maxActiveLoans(): int
    {
        return max(1, (int) (Setting::getValue('library_max_active_loans_per_member') ?? config('library.max_active_loans_per_member', 3)));
    }

    public function maxRenewals(): int
    {
        return max(0, (int) (Setting::getValue('library_max_renewals') ?? config('library.max_renewals', 2)));
    }

    public function renewalDays(): int
    {
        return max(1, (int) (Setting::getValue('library_renewal_days') ?? config('library.renewal_days', 7)));
    }

    public function reminderDaysBefore(): int
    {
        return max(0, (int) (Setting::getValue('library_reminder_days_before') ?? config('library.reminder_days_before', 2)));
    }

    public function reminderOverdueIntervalDays(): int
    {
        return max(1, (int) (Setting::getValue('library_reminder_overdue_interval_days') ?? config('library.reminder_overdue_interval_days', 3)));
    }

    public function reminderSendTime(): string
    {
        return (string) (Setting::getValue('library_reminder_send_time') ?? config('library.reminder_send_time', '08:00'));
    }

    public function all(): array
    {
        return [
            'library_fine_rate_per_day' => $this->fineRatePerDay(),
            'library_fine_max_cap' => $this->fineMaxCap(),
            'library_fine_exclude_holidays' => $this->fineExcludeHolidays(),
            'library_block_borrow_on_unpaid_fine' => $this->blockBorrowOnUnpaidFine(),
            'library_loan_duration_days' => $this->loanDurationDays(),
            'library_max_active_loans_per_member' => $this->maxActiveLoans(),
            'library_max_renewals' => $this->maxRenewals(),
            'library_renewal_days' => $this->renewalDays(),
            'library_reminder_days_before' => $this->reminderDaysBefore(),
            'library_reminder_overdue_interval_days' => $this->reminderOverdueIntervalDays(),
            'library_reminder_send_time' => $this->reminderSendTime(),
        ];
    }

    public function update(array $data): void
    {
        $definitions = [
            'library_fine_rate_per_day' => 'Tarif denda keterlambatan per hari (Rp)',
            'library_fine_max_cap' => 'Batas maksimal akumulasi denda keterlambatan (Rp)',
            'library_fine_exclude_holidays' => 'Kecualikan hari libur dari perhitungan keterlambatan',
            'library_block_borrow_on_unpaid_fine' => 'Blokir peminjaman baru jika ada denda belum lunas',
            'library_loan_duration_days' => 'Durasi peminjaman standar (hari)',
            'library_max_active_loans_per_member' => 'Maksimal peminjaman aktif per anggota',
            'library_max_renewals' => 'Batas maksimal perpanjangan per transaksi',
            'library_renewal_days' => 'Durasi penambahan hari saat perpanjangan',
            'library_reminder_days_before' => 'Kirim pengingat H-N sebelum jatuh tempo',
            'library_reminder_overdue_interval_days' => 'Interval kirim ulang pengingat terlambat (hari)',
            'library_reminder_send_time' => 'Jam eksekusi pengingat otomatis (HH:MM)',
        ];

        foreach ($definitions as $key => $description) {
            if (! array_key_exists($key, $data)) {
                continue;
            }

            $value = $data[$key];
            if (is_bool($value)) {
                $value = $value ? '1' : '0';
            }

            Setting::setValue($key, (string) $value, 'library', $description);
        }
    }
}
