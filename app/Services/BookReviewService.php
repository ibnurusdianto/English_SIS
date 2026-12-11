<?php

namespace App\Services;

use App\Enums\ReviewStatus;
use App\Models\Book;
use App\Models\BookReview;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookReviewService
{
    private const BLOCKED_WORDS = [
        'anjing', 'babi', 'bangsat', 'bajingan', 'goblok', 'tolol', 'bodoh',
        'fuck', 'shit', 'bitch', 'asshole', 'stupid', 'idiot',
    ];

    public function canUserReview(Book $book, User $user): bool
    {
        $memberId = $user->libraryMember?->id;
        if ($memberId === null) {
            return false;
        }

        return Loan::query()
            ->where('book_id', $book->id)
            ->where('member_id', $memberId)
            ->exists();
    }

    public function submit(Book $book, User $user, int $rating, ?string $comment = null): BookReview
    {
        if (! $this->canUserReview($book, $user)) {
            throw ValidationException::withMessages([
                'book_id' => 'Hanya anggota yang pernah meminjam buku ini yang dapat memberikan ulasan.',
            ]);
        }

        $alreadyReviewed = BookReview::query()
            ->where('book_id', $book->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($alreadyReviewed) {
            throw ValidationException::withMessages([
                'book_id' => 'Anda sudah pernah memberikan ulasan untuk buku ini.',
            ]);
        }

        $cleanComment = $comment !== null ? trim($comment) : null;
        if ($cleanComment === '') {
            $cleanComment = null;
        }

        if ($cleanComment !== null && $this->containsProfanity($cleanComment)) {
            throw ValidationException::withMessages([
                'comment' => 'Ulasan mengandung kata yang tidak pantas. Mohon gunakan bahasa yang sopan.',
            ]);
        }

        $user->loadMissing('student.level');
        $isElementaryStudent = $user->student?->level?->code === 'SD';
        if ($isElementaryStudent) {
            $cleanComment = null;
        }

        return BookReview::query()->create([
            'book_id' => $book->id,
            'user_id' => $user->id,
            'rating' => max(1, min(5, $rating)),
            'comment' => $cleanComment,
            'status' => ReviewStatus::Pending->value,
        ]);
    }

    public function moderate(BookReview $review, ReviewStatus $status, User $moderator): BookReview
    {
        return DB::transaction(function () use ($review, $status, $moderator): BookReview {
            $review->update([
                'status' => $status->value,
                'moderated_by' => $moderator->id,
                'moderated_at' => now('Asia/Jakarta'),
            ]);

            $this->recalculateBookRating($review->book);

            return $review->fresh(['book', 'user', 'moderator']);
        });
    }

    public function recalculateBookRating(Book $book): void
    {
        $stats = BookReview::query()
            ->where('book_id', $book->id)
            ->where('status', ReviewStatus::Approved->value)
            ->selectRaw('COUNT(*) as total_count, COALESCE(AVG(rating), 0) as avg_rating')
            ->first();

        $book->update([
            'rating_count' => (int) ($stats->total_count ?? 0),
            'rating_avg' => round((float) ($stats->avg_rating ?? 0), 2),
        ]);
    }

    private function containsProfanity(string $text): bool
    {
        $normalized = mb_strtolower($text);
        foreach (self::BLOCKED_WORDS as $word) {
            if (preg_match('/\b'.preg_quote($word, '/').'\b/u', $normalized) === 1) {
                return true;
            }
        }

        return false;
    }
}
