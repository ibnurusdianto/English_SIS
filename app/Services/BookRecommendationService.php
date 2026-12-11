<?php

namespace App\Services;

use App\Enums\BookStatus;
use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Support\Collection;

class BookRecommendationService
{
    public function forUser(?User $user, int $limit = 6): Collection
    {
        $user?->loadMissing(['student.level', 'libraryMember']);
        $member = $user?->libraryMember;
        $levelCode = $user?->student?->level?->code;

        $borrowedBookIds = collect();
        $preferredCategories = collect();

        if ($member !== null) {
            $memberLoans = Loan::query()
                ->with('book')
                ->where('member_id', $member->id)
                ->get();

            $borrowedBookIds = $memberLoans->pluck('book_id')->unique();
            $preferredCategories = $memberLoans->pluck('book.category')->filter()->countBy()->sortDesc()->keys();
        }

        $candidates = Book::query()
            ->where('status', '!=', BookStatus::Lost->value)
            ->where('available_stock', '>', 0)
            ->when($borrowedBookIds->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $borrowedBookIds))
            ->orderByDesc('rating_avg')
            ->orderByDesc('rating_count')
            ->limit(40)
            ->get();

        return $candidates->sortByDesc(function (Book $book) use ($levelCode, $preferredCategories): float {
            $score = (float) $book->rating_avg * 10 + min(20, $book->rating_count);
            if ($levelCode !== null && str_contains(strtoupper((string) $book->reading_level), strtoupper($levelCode))) {
                $score += 30;
            }
            if ($preferredCategories->contains($book->category)) {
                $score += 20;
            }

            return $score;
        })->take($limit)->values();
    }
}
