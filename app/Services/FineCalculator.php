<?php

namespace App\Services;

use App\Enums\FineStatus;
use App\Enums\LoanStatus;
use App\Models\Fine;
use App\Models\Holiday;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FineCalculator
{
    public function __construct(
        private readonly LibrarySettingService $settings,
    ) {}

    public function calculateDaysLate(Carbon $dueDate, ?Carbon $asOfDate = null, ?bool $excludeHolidays = null): int
    {
        $due = $dueDate->copy()->timezone('Asia/Jakarta')->startOfDay();
        $asOf = ($asOfDate?->copy() ?? now('Asia/Jakarta'))->timezone('Asia/Jakarta')->startOfDay();

        if ($asOf->lessThanOrEqualTo($due)) {
            return 0;
        }

        $totalCalendarDays = (int) $due->diffInDays($asOf);
        $shouldExclude = $excludeHolidays ?? $this->settings->fineExcludeHolidays();

        if (! $shouldExclude) {
            return $totalCalendarDays;
        }

        $holidayCount = Holiday::query()
            ->whereDate('holiday_date', '>', $due->toDateString())
            ->whereDate('holiday_date', '<=', $asOf->toDateString())
            ->count();

        return max(0, $totalCalendarDays - $holidayCount);
    }

    public function calculateAmount(int $daysLate, ?int $ratePerDay = null, ?int $bookPrice = null, ?int $maxCap = null): int
    {
        if ($daysLate <= 0) {
            return 0;
        }

        $rate = max(0, $ratePerDay ?? $this->settings->fineRatePerDay());
        $raw = $daysLate * $rate;

        $caps = [];
        $settingCap = $maxCap ?? $this->settings->fineMaxCap();
        if ($settingCap > 0) {
            $caps[] = $settingCap;
        }
        if ($bookPrice !== null && $bookPrice > 0) {
            $caps[] = $bookPrice;
        }

        if ($caps === []) {
            return $raw;
        }

        return min($raw, min($caps));
    }

    public function createOrFinalizeOnReturn(Loan $loan, bool $markAsLost = false, ?Carbon $returnDate = null): ?Fine
    {
        $loan->loadMissing(['book', 'fine']);
        $asOf = ($returnDate?->copy() ?? now('Asia/Jakarta'))->timezone('Asia/Jakarta')->startOfDay();

        if ($markAsLost) {
            $replacementAmount = max(0, (int) ($loan->book?->price ?? 50000));

            if ($loan->fine && $loan->fine->isSettled()) {
                return $loan->fine;
            }

            return Fine::query()->updateOrCreate(
                ['loan_id' => $loan->id],
                [
                    'member_id' => $loan->member_id,
                    'days_late' => $this->calculateDaysLate($loan->due_date, $asOf),
                    'rate_per_day' => $this->settings->fineRatePerDay(),
                    'amount' => $replacementAmount,
                    'status' => FineStatus::Unpaid->value,
                ],
            );
        }

        $daysLate = $this->calculateDaysLate($loan->due_date, $asOf);
        if ($daysLate <= 0) {
            if ($loan->fine && $loan->fine->status === FineStatus::Running) {
                $loan->fine->delete();
            }

            return null;
        }

        if ($loan->fine && $loan->fine->isSettled()) {
            return $loan->fine;
        }

        $rate = $this->settings->fineRatePerDay();
        $amount = $this->calculateAmount($daysLate, $rate, $loan->book?->price);

        if ($amount <= 0) {
            if ($loan->fine && $loan->fine->status === FineStatus::Running) {
                $loan->fine->delete();
            }

            return null;
        }

        return Fine::query()->updateOrCreate(
            ['loan_id' => $loan->id],
            [
                'member_id' => $loan->member_id,
                'days_late' => $daysLate,
                'rate_per_day' => $rate,
                'amount' => $amount,
                'status' => FineStatus::Unpaid->value,
            ],
        );
    }

    public function syncRunningFines(?Carbon $asOfDate = null): int
    {
        $asOf = ($asOfDate?->copy() ?? now('Asia/Jakarta'))->timezone('Asia/Jakarta')->startOfDay();
        $rate = $this->settings->fineRatePerDay();
        $updatedCount = 0;

        $overdueLoans = Loan::query()
            ->with(['book', 'fine'])
            ->whereIn('status', [LoanStatus::Borrowed->value, LoanStatus::Overdue->value])
            ->whereDate('due_date', '<', $asOf->toDateString())
            ->get();

        foreach ($overdueLoans as $loan) {
            if ($loan->fine && $loan->fine->isSettled()) {
                continue;
            }

            if ($loan->status === LoanStatus::Borrowed) {
                $loan->update(['status' => LoanStatus::Overdue->value]);
            }

            $daysLate = $this->calculateDaysLate($loan->due_date, $asOf);
            if ($daysLate <= 0) {
                continue;
            }

            $amount = $this->calculateAmount($daysLate, $rate, $loan->book?->price);
            if ($amount <= 0) {
                continue;
            }

            Fine::query()->updateOrCreate(
                ['loan_id' => $loan->id],
                [
                    'member_id' => $loan->member_id,
                    'days_late' => $daysLate,
                    'rate_per_day' => $rate,
                    'amount' => $amount,
                    'status' => FineStatus::Running->value,
                ],
            );

            $updatedCount++;
        }

        return $updatedCount;
    }

    public function pay(Fine $fine, User $actor): Fine
    {
        return DB::transaction(function () use ($fine, $actor): Fine {

            $locked = Fine::query()->lockForUpdate()->findOrFail($fine->id);

            if ($locked->isSettled()) {
                throw ValidationException::withMessages([
                    'fine' => 'Denda ini sudah berstatus lunas atau dihapuskan.',
                ]);
            }

            $locked->update([
                'status' => FineStatus::Paid->value,
                'paid_at' => now('Asia/Jakarta'),
            ]);

            activity()
                ->causedBy($actor)
                ->performedOn($locked)
                ->withProperties(['amount' => $locked->amount, 'member_id' => $locked->member_id])
                ->log("Pembayaran denda perpustakaan sebesar Rp {$locked->amount}");

            return $locked->fresh(['loan.book', 'member.user']);
        });
    }

    public function waive(Fine $fine, User $actor, string $reason): Fine
    {
        return DB::transaction(function () use ($fine, $actor, $reason): Fine {

            $locked = Fine::query()->lockForUpdate()->findOrFail($fine->id);

            if ($locked->isSettled()) {
                throw ValidationException::withMessages([
                    'fine' => 'Denda ini sudah berstatus lunas atau dihapuskan.',
                ]);
            }

            $locked->update([
                'status' => FineStatus::Waived->value,
                'waived_by' => $actor->id,
                'waived_reason' => trim($reason),
            ]);

            activity()
                ->causedBy($actor)
                ->performedOn($locked)
                ->withProperties(['amount' => $locked->amount, 'reason' => trim($reason)])
                ->log("Penghapusan denda perpustakaan: {$reason}");

            return $locked->fresh(['loan.book', 'member.user', 'waivedByUser']);
        });
    }
}
