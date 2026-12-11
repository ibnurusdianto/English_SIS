<?php

namespace App\Http\Controllers\Library;

use App\Enums\BookStatus;
use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PublicCatalogController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim(strip_tags((string) $request->query('search', '')));
        $category = trim(strip_tags((string) $request->query('category', '')));
        $readingLevel = trim(strip_tags((string) $request->query('reading_level', '')));
        $availability = trim(strip_tags((string) $request->query('availability', '')));

        $books = Book::query()
            ->select([
                'id', 'code', 'title', 'author', 'category', 'reading_level',
                'total_stock', 'available_stock', 'cover_path', 'status',
                'rating_avg', 'rating_count',
            ])
            ->where('status', '!=', BookStatus::Lost->value)
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->when($readingLevel !== '', fn ($q) => $q->where('reading_level', $readingLevel))
            ->when($availability === 'tersedia', fn ($q) => $q->where('available_stock', '>', 0))
            ->when($availability === 'dipinjam', fn ($q) => $q->where('available_stock', '<=', 0))
            ->orderBy('title')
            ->paginate(12)
            ->withQueryString();

        $categories = Book::query()->distinct()->orderBy('category')->pluck('category');
        $levels = ['SD', 'SMP', 'SMA', 'Umum'];

        return view('public.catalog.index', [
            'books' => $books,
            'categories' => $categories,
            'levels' => $levels,
            'filters' => [
                'search' => $search,
                'category' => $category,
                'reading_level' => $readingLevel,
                'availability' => $availability,
            ],
        ]);
    }

    public function show(Book $book): View
    {
        abort_if($book->trashed() || $book->status === BookStatus::Lost, 404);

        $book->load(['approvedReviews' => fn ($q) => $q->with('user:id,name')->latest()]);

        $recommended = Book::query()
            ->select(['id', 'title', 'author', 'reading_level', 'available_stock', 'rating_avg', 'rating_count'])
            ->where('id', '!=', $book->id)
            ->where('reading_level', $book->reading_level)
            ->where('available_stock', '>', 0)
            ->orderByDesc('rating_avg')
            ->limit(4)
            ->get();

        return view('public.catalog.show', [
            'book' => $book,
            'recommended' => $recommended,
        ]);
    }

    public function cover(Book $book): BinaryFileResponse
    {
        abort_if($book->trashed() || $book->status === BookStatus::Lost || ! $book->cover_path, 404);
        abort_unless(Storage::disk('local')->exists($book->cover_path), 404);

        return response()->file(Storage::disk('local')->path($book->cover_path));
    }
}
