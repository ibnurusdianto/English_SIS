<?php

namespace App\Services;

use App\Enums\AcquisitionStatus;
use App\Enums\BookStatus;
use App\Models\Acquisition;
use App\Models\Book;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AcquisitionService
{
    public function create(array $data, User $requester): Acquisition
    {
        return Acquisition::query()->create([
            'title' => $data['title'],
            'author' => $data['author'],
            'isbn' => $data['isbn'] ?? null,
            'publisher' => $data['publisher'] ?? null,
            'category' => $data['category'] ?? 'Umum',
            'reading_level' => $data['reading_level'] ?? 'Umum',
            'quantity' => (int) ($data['quantity'] ?? 1),
            'estimated_price' => (int) ($data['estimated_price'] ?? 0),
            'requester_id' => $requester->id,
            'reason' => $data['reason'] ?? null,
            'status' => AcquisitionStatus::Requested->value,
        ]);
    }

    public function transition(Acquisition $acquisition, array $data, User $reviewer): Acquisition
    {
        return DB::transaction(function () use ($acquisition, $data, $reviewer): Acquisition {

            $locked = Acquisition::query()->lockForUpdate()->findOrFail($acquisition->id);
            $targetStatus = AcquisitionStatus::from($data['status']);

            if (! in_array($targetStatus, $locked->status->allowedTransitions(), true)) {
                throw ValidationException::withMessages([
                    'status' => "Transisi status dari {$locked->status->label()} ke {$targetStatus->label()} tidak diizinkan.",
                ]);
            }

            $updates = [
                'status' => $targetStatus->value,
                'reviewer_id' => $reviewer->id,
                'review_note' => $data['review_note'] ?? $locked->review_note,
                'supplier' => $data['supplier'] ?? $locked->supplier,
                'expected_date' => $data['expected_date'] ?? $locked->expected_date,
            ];

            if ($targetStatus === AcquisitionStatus::Received) {
                $book = null;
                if (! empty($locked->isbn)) {
                    $book = Book::query()->where('isbn', $locked->isbn)->lockForUpdate()->first();
                }

                if ($book !== null) {
                    $book->update([
                        'total_stock' => $book->total_stock + $locked->quantity,
                        'available_stock' => $book->available_stock + $locked->quantity,
                        'status' => BookStatus::Available->value,
                    ]);
                } else {
                    $book = Book::query()->create([
                        'code' => $this->generateBookCode(),
                        'title' => $locked->title,
                        'author' => $locked->author,
                        'category' => $locked->category,
                        'isbn' => $locked->isbn,
                        'publisher' => $locked->publisher,
                        'reading_level' => $locked->reading_level,
                        'total_stock' => $locked->quantity,
                        'available_stock' => $locked->quantity,
                        'price' => $locked->estimated_price > 0 ? $locked->estimated_price : 50000,
                        'status' => BookStatus::Available->value,
                        'description' => 'Ditambahkan otomatis melalui pengadaan koleksi.',
                    ]);
                }

                $updates['book_id'] = $book->id;
                $updates['received_at'] = now('Asia/Jakarta');
            }

            $locked->update($updates);

            return $locked->fresh(['requester', 'reviewer', 'book']);
        });
    }

    private function generateBookCode(): string
    {
        $prefix = 'BK-'.now('Asia/Jakarta')->format('Ym').'-';
        $nextNumber = Book::withTrashed()->count() + 1;

        do {
            $code = $prefix.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (Book::withTrashed()->where('code', $code)->exists());

        return $code;
    }
}
