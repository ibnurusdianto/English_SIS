<?php

namespace App\Services;

use App\Enums\BookStatus;
use App\Enums\LoanStatus;
use App\Models\Book;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class BookService
{
    public function create(array $data, ?UploadedFile $cover = null): Book
    {
        $coverPath = $cover?->store('library/covers', 'local');
        $totalStock = (int) $data['total_stock'];
        $availableStock = isset($data['available_stock']) ? min($totalStock, (int) $data['available_stock']) : $totalStock;
        $status = $this->resolveStatus($data['status'] ?? null, $availableStock);

        return Book::query()->create([
            'code' => $data['code'],
            'title' => $data['title'],
            'author' => $data['author'],
            'category' => $data['category'],
            'isbn' => $data['isbn'] ?? null,
            'publisher' => $data['publisher'] ?? null,
            'published_year' => $data['published_year'] ?? null,
            'reading_level' => $data['reading_level'] ?? null,
            'total_stock' => $totalStock,
            'available_stock' => $status === BookStatus::Lost->value ? 0 : $availableStock,
            'price' => (int) ($data['price'] ?? 50000),
            'location' => $data['location'] ?? null,
            'cover_path' => $coverPath,
            'status' => $status,
            'description' => $data['description'] ?? null,
        ]);
    }

    public function update(Book $book, array $data, ?UploadedFile $cover = null): Book
    {
        return DB::transaction(function () use ($book, $data, $cover): Book {
            $activeLoansCount = $book->loans()
                ->whereIn('status', [LoanStatus::Borrowed->value, LoanStatus::Overdue->value])
                ->count();

            $newTotal = (int) $data['total_stock'];
            if ($newTotal < $activeLoansCount) {
                throw ValidationException::withMessages([
                    'total_stock' => "Total stok tidak boleh kurang dari jumlah buku yang sedang dipinjam ({$activeLoansCount}).",
                ]);
            }

            $availableStock = max(0, $newTotal - $activeLoansCount);
            $status = $this->resolveStatus($data['status'] ?? null, $availableStock);

            $attributes = [
                'code' => $data['code'],
                'title' => $data['title'],
                'author' => $data['author'],
                'category' => $data['category'],
                'isbn' => $data['isbn'] ?? null,
                'publisher' => $data['publisher'] ?? null,
                'published_year' => $data['published_year'] ?? null,
                'reading_level' => $data['reading_level'] ?? null,
                'total_stock' => $newTotal,
                'available_stock' => $status === BookStatus::Lost->value ? 0 : $availableStock,
                'price' => (int) ($data['price'] ?? $book->price ?? 50000),
                'location' => $data['location'] ?? null,
                'status' => $status,
                'description' => $data['description'] ?? null,
            ];

            if ($cover !== null) {
                if ($book->cover_path !== null) {
                    Storage::disk('local')->delete($book->cover_path);
                }
                $attributes['cover_path'] = $cover->store('library/covers', 'local');
            }

            $book->update($attributes);

            return $book->fresh();
        });
    }

    public function delete(Book $book): void
    {
        if ($book->loans()->exists()) {
            throw ValidationException::withMessages([
                'book' => 'Buku tidak dapat dihapus karena memiliki riwayat peminjaman.',
            ]);
        }

        if ($book->cover_path !== null) {
            Storage::disk('local')->delete($book->cover_path);
        }

        $book->delete();
    }

    private function resolveStatus(?string $requestedStatus, int $availableStock): string
    {
        if ($requestedStatus === BookStatus::Lost->value) {
            return BookStatus::Lost->value;
        }

        return $availableStock > 0 ? BookStatus::Available->value : BookStatus::Borrowed->value;
    }
}
