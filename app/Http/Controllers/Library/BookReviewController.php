<?php

namespace App\Http\Controllers\Library;

use App\Enums\ReviewStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Library\StoreBookReviewRequest;
use App\Models\Book;
use App\Models\BookReview;
use App\Services\BookReviewService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BookReviewController extends Controller
{
    public function __construct(
        private readonly BookReviewService $reviewService,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', BookReview::class);

        $filters = $request->only(['search', 'status']);

        $reviews = BookReview::query()
            ->with(['book', 'user', 'moderator'])
            ->filter($filters)
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('library.reviews.index', [
            'reviews' => $reviews,
            'statuses' => ReviewStatus::cases(),
            'filters' => $filters,
        ]);
    }

    public function store(StoreBookReviewRequest $request, Book $book): RedirectResponse
    {

        $user = $request->user();
        $validated = $request->validated();

        $this->reviewService->submit(
            $book,
            $user,
            (int) $validated['rating'],
            $validated['comment'] ?? null,
        );

        return back()->with('success', 'Terima kasih. Ulasan Anda dikirim dan menunggu moderasi petugas.');
    }

    public function approve(Request $request, BookReview $review): RedirectResponse
    {
        Gate::authorize('moderate', $review);

        $moderator = $request->user();
        $this->reviewService->moderate($review, ReviewStatus::Approved, $moderator);

        return back()->with('success', 'Ulasan disetujui dan rating buku diperbarui.');
    }

    public function reject(Request $request, BookReview $review): RedirectResponse
    {
        Gate::authorize('moderate', $review);

        $moderator = $request->user();
        $this->reviewService->moderate($review, ReviewStatus::Rejected, $moderator);

        return back()->with('success', 'Ulasan ditolak.');
    }
}
