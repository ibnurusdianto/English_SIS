<?php

namespace App\Services;

use App\Enums\BookStatus;
use App\Enums\LoanStatus;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use App\Support\FeatureFlag;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanService
{
    public function __construct(
        private readonly LoanPolicyService $loanPolicy,
        private readonly FineCalculator $fineCalculator,
        private readonly LibrarySettingService $settings,
    ) {}

    public function borrow(Book $book, Member $member, array $data, User $actor): Loan
    {
        return DB::transaction(function () use ($book, $member, $data, $actor): Loan {

            $lockedBook = Book::query()->lockForUpdate()->findOrFail($book->id);

            $lockedMember = Member::query()->lockForUpdate()->findOrFail($member->id);

            $borrowedAt = Carbon::parse($data['borrowed_at'] ?? now('Asia/Jakarta')->toDateString())->startOfDay();
            $maxDurationDays = $this->settings->loanDurationDays();
            $dueDate = ! empty($data['due_date'])
                ? Carbon::parse($data['due_date'])->startOfDay()
                : $borrowedAt->copy()->addDays($maxDurationDays);

            $this->loanPolicy->validateBorrow($lockedBook, $lockedMember, $borrowedAt, $dueDate);

            $newAvailable = $lockedBook->available_stock - 1;
            $lockedBook->update([
                'available_stock' => $newAvailable,
                'status' => $newAvailable === 0 ? BookStatus::Borrowed->value : BookStatus::Available->value,
            ]);

            return Loan::query()->create([
                'loan_code' => $this->generateLoanCode(),
                'book_id' => $lockedBook->id,
                'member_id' => $lockedMember->id,
                'borrowed_at' => $borrowedAt->toDateString(),
                'due_date' => $dueDate->toDateString(),
                'renewals_count' => 0,
                'status' => LoanStatus::Borrowed->value,
                'notes' => $data['notes'] ?? null,
                'processed_by' => $actor->id,
            ]);
        });
    }

    public function returnLoan(Loan $loan, bool $markAsLost = false, ?string $notes = null): Loan
    {
        return DB::transaction(function () use ($loan, $markAsLost, $notes): Loan {

            $lockedLoan = Loan::query()->lockForUpdate()->findOrFail($loan->id);

            if (! in_array($lockedLoan->status, [LoanStatus::Borrowed, LoanStatus::Overdue], true)) {
                throw ValidationException::withMessages([
                    'loan' => 'Peminjaman ini sudah diselesaikan sebelumnya.',
                ]);
            }

            $lockedBook = Book::query()->withTrashed()->lockForUpdate()->findOrFail($lockedLoan->book_id);
            $returnDate = now('Asia/Jakarta')->startOfDay();

            if ($markAsLost) {
                $newTotal = max(0, $lockedBook->total_stock - 1);
                $lockedBook->update([
                    'total_stock' => $newTotal,
                    'status' => $newTotal === 0 ? BookStatus::Lost->value : ($lockedBook->available_stock > 0 ? BookStatus::Available->value : BookStatus::Borrowed->value),
                ]);

                $lockedLoan->update([
                    'returned_at' => $returnDate->toDateString(),
                    'status' => LoanStatus::Lost->value,
                    'notes' => $notes ?? $lockedLoan->notes,
                ]);
            } else {
                $newAvailable = min($lockedBook->total_stock, $lockedBook->available_stock + 1);
                $lockedBook->update([
                    'available_stock' => $newAvailable,
                    'status' => $newAvailable > 0 ? BookStatus::Available->value : BookStatus::Borrowed->value,
                ]);

                $lockedLoan->update([
                    'returned_at' => $returnDate->toDateString(),
                    'status' => LoanStatus::Returned->value,
                    'notes' => $notes ?? $lockedLoan->notes,
                ]);
            }

            if (FeatureFlag::enabled('library_fines')) {
                $this->fineCalculator->createOrFinalizeOnReturn($lockedLoan, $markAsLost, $returnDate);
            }

            return $lockedLoan->fresh(['book', 'member.user', 'fine']);
        });
    }

    public function renewLoan(Loan $loan): Loan
    {
        return DB::transaction(function () use ($loan): Loan {

            $lockedLoan = Loan::query()->lockForUpdate()->findOrFail($loan->id);
            $renewalDays = $this->loanPolicy->validateRenew($lockedLoan);

            $baseDate = $lockedLoan->due_date->greaterThan(now('Asia/Jakarta')->startOfDay())
                ? $lockedLoan->due_date->copy()
                : now('Asia/Jakarta')->startOfDay();

            $lockedLoan->update([
                'due_date' => $baseDate->addDays($renewalDays)->toDateString(),
                'renewals_count' => $lockedLoan->renewals_count + 1,
                'status' => LoanStatus::Borrowed->value,
            ]);

            return $lockedLoan->fresh(['book', 'member.user']);
        });
    }

    private function generateLoanCode(): string
    {
        $prefix = 'LN-'.now('Asia/Jakarta')->format('Ym').'-';
        $nextNumber = Loan::query()->count() + 1;

        do {
            $code = $prefix.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (Loan::query()->where('loan_code', $code)->exists());

        return $code;
    }
}
