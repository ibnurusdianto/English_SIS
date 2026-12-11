<?php

namespace App\Services;

use App\Enums\BookStatus;
use App\Enums\LoanStatus;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use App\Support\FeatureFlag;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class LoanPolicyService
{
    public function __construct(
        private readonly LibrarySettingService $settings,
    ) {}

    public function validateBorrow(Book $book, Member $member, Carbon $borrowedAt, Carbon $dueDate): void
    {
        if (! $member->is_active) {
            throw ValidationException::withMessages([
                'member_id' => 'Keanggotaan perpustakaan anggota ini sedang nonaktif.',
            ]);
        }

        if (
            FeatureFlag::enabled('library_fines')
            && $this->settings->blockBorrowOnUnpaidFine()
            && $member->unpaidFinesTotal() > 0
        ) {
            $formatted = number_format($member->unpaidFinesTotal(), 0, ',', '.');
            throw ValidationException::withMessages([
                'member_id' => "Anggota masih memiliki denda belum lunas sebesar Rp {$formatted}.",
            ]);
        }

        if ($book->trashed() || in_array($book->status, [BookStatus::Lost, BookStatus::Weeded], true)) {
            throw ValidationException::withMessages([
                'book_id' => 'Buku berstatus hilang atau sudah disusutkan sehingga tidak dapat dipinjam.',
            ]);
        }

        if ($book->available_stock < 1) {
            throw ValidationException::withMessages([
                'book_id' => 'Stok buku yang tersedia sudah habis.',
            ]);
        }

        $activeLoansCount = $member->activeLoans()->count();
        $maxLoans = $member->maxLoansLimit();

        if ($activeLoansCount >= $maxLoans) {
            throw ValidationException::withMessages([
                'member_id' => "Anggota telah mencapai batas maksimal pinjaman ({$maxLoans} buku).",
            ]);
        }

        $alreadyBorrowedSameBook = Loan::query()
            ->where('member_id', $member->id)
            ->where('book_id', $book->id)
            ->whereIn('status', [LoanStatus::Borrowed->value, LoanStatus::Overdue->value])
            ->exists();

        if ($alreadyBorrowedSameBook) {
            throw ValidationException::withMessages([
                'book_id' => 'Anggota masih meminjam buku yang sama dan belum mengembalikannya.',
            ]);
        }

        if ($dueDate->lessThan($borrowedAt)) {
            throw ValidationException::withMessages([
                'due_date' => 'Tanggal jatuh tempo tidak boleh sebelum tanggal pinjam.',
            ]);
        }

        $maxDurationDays = $this->settings->loanDurationDays();
        if ($borrowedAt->diffInDays($dueDate) > $maxDurationDays) {
            throw ValidationException::withMessages([
                'due_date' => "Durasi peminjaman melebihi batas maksimal ({$maxDurationDays} hari).",
            ]);
        }
    }

    public function validateRenew(Loan $loan): int
    {
        if (! in_array($loan->status, [LoanStatus::Borrowed, LoanStatus::Overdue], true)) {
            throw ValidationException::withMessages([
                'loan' => 'Hanya peminjaman aktif yang dapat diperpanjang.',
            ]);
        }

        $loan->loadMissing(['member', 'book']);

        if (
            FeatureFlag::enabled('library_fines')
            && $this->settings->blockBorrowOnUnpaidFine()
            && $loan->member !== null
            && $loan->member->unpaidFinesTotal() > 0
        ) {
            throw ValidationException::withMessages([
                'loan' => 'Perpanjangan ditolak karena anggota masih memiliki denda belum lunas.',
            ]);
        }

        if ($loan->book === null || $loan->book->trashed() || $loan->book->status === BookStatus::Weeded) {
            throw ValidationException::withMessages([
                'loan' => 'Buku sedang disusutkan sehingga tidak dapat diperpanjang.',
            ]);
        }

        $maxRenewals = $this->settings->maxRenewals();
        if ($loan->renewals_count >= $maxRenewals) {
            throw ValidationException::withMessages([
                'loan' => "Batas maksimal perpanjangan ({$maxRenewals}x) sudah tercapai.",
            ]);
        }

        return $this->settings->renewalDays();
    }
}
