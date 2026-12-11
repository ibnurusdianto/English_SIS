<?php

namespace App\Services;

use App\Enums\BookStatus;
use App\Enums\LoanStatus;
use App\Models\Book;
use App\Models\User;
use App\Models\Weeding;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class WeedingService
{
    public function record(array $data, User $officer): Weeding
    {
        return DB::transaction(function () use ($data, $officer): Weeding {

            $book = Book::query()->lockForUpdate()->findOrFail((int) $data['book_id']);

            $hasActiveLoans = $book->loans()
                ->whereIn('status', [LoanStatus::Borrowed->value, LoanStatus::Overdue->value])
                ->exists();

            if ($hasActiveLoans) {
                throw ValidationException::withMessages([
                    'book_id' => 'Buku tidak dapat disusutkan karena masih ada eksemplar yang sedang dipinjam.',
                ]);
            }

            $quantity = max(1, (int) $data['quantity']);
            if ($quantity > $book->available_stock) {
                throw ValidationException::withMessages([
                    'quantity' => "Jumlah penyusutan ({$quantity}) melebihi stok tersedia ({$book->available_stock}).",
                ]);
            }

            $newTotal = max(0, $book->total_stock - $quantity);
            $newAvailable = max(0, $book->available_stock - $quantity);

            $book->update([
                'total_stock' => $newTotal,
                'available_stock' => $newAvailable,
                'status' => $newTotal === 0 ? BookStatus::Weeded->value : $book->status->value,
            ]);

            if ($newTotal === 0) {
                $book->delete();
            }

            $batchCode = ! empty($data['batch_code'])
                ? (string) $data['batch_code']
                : 'WD-'.now('Asia/Jakarta')->format('Ymd').'-'.str_pad((string) (Weeding::query()->count() + 1), 3, '0', STR_PAD_LEFT);

            return Weeding::query()->create([
                'batch_code' => $batchCode,
                'book_id' => $book->id,
                'weeding_date' => $data['weeding_date'],
                'quantity' => $quantity,
                'reason' => $data['reason'],
                'condition_note' => $data['condition_note'],
                'action' => $data['action'],
                'officer_id' => $officer->id,
                'notes' => $data['notes'] ?? null,
            ]);
        });
    }
}
