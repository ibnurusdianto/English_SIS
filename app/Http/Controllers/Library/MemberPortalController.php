<?php

namespace App\Http\Controllers\Library;

use App\Enums\BookStatus;
use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookReview;
use App\Models\Loan;
use App\Services\BookRecommendationService;
use App\Support\FeatureFlag;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class MemberPortalController extends Controller
{
    public function __construct(
        private readonly BookRecommendationService $recommendationService,
    ) {}

    public function catalog(Request $request): View
    {
        $filters = $request->only(['search', 'category', 'status', 'reading_level']);

        $books = Book::query()
            ->filter($filters)
            ->orderBy('title')
            ->paginate(12)
            ->withQueryString();

        $categories = Book::query()->distinct()->orderBy('category')->pluck('category');

        $user = $request->user();
        $user?->loadMissing(['student.level', 'libraryMember']);
        $borrowedBookIds = [];
        $myReviews = collect();

        if ($user !== null && FeatureFlag::enabled('library_reviews')) {
            $member = $user->libraryMember;
            if ($member !== null) {
                $borrowedBookIds = Loan::query()
                    ->where('member_id', $member->id)
                    ->pluck('book_id')
                    ->unique()
                    ->all();
            }

            $myReviews = BookReview::query()
                ->where('user_id', $user->id)
                ->get()
                ->keyBy('book_id');
        }

        $recommendations = FeatureFlag::enabled('library_recommendations')
            ? $this->recommendationService->forUser($user, 3)
            : collect();

        $isElementaryStudent = $user?->student?->level?->code === 'SD';

        return view('library.portal.catalog', [
            'books' => $books,
            'categories' => $categories,
            'statuses' => BookStatus::cases(),
            'filters' => $filters,
            'borrowedBookIds' => $borrowedBookIds,
            'myReviews' => $myReviews,
            'recommendations' => $recommendations,
            'isElementaryStudent' => $isElementaryStudent,
        ]);
    }

    public function recommendations(Request $request): View
    {

        $user = $request->user();

        return view('library.portal.recommendations', [
            'books' => $this->recommendationService->forUser($user, 12),
        ]);
    }

    public function myLoans(Request $request): View
    {

        $user = $request->user();
        $member = $user->libraryMember;

        $loans = $member !== null
            ? $member->loans()->with(['book', 'fine'])->latest('borrowed_at')->paginate(15)
            : collect();

        return view('library.portal.my-loans', [
            'member' => $member,
            'loans' => $loans,
            'unpaidFinesTotal' => $member?->unpaidFinesTotal() ?? 0,
        ]);
    }
}
