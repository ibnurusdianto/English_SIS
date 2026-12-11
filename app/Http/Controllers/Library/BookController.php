<?php

namespace App\Http\Controllers\Library;

use App\Enums\BookStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Library\StoreBookRequest;
use App\Http\Requests\Library\UpdateBookRequest;
use App\Models\Book;
use App\Services\BookService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookController extends Controller
{
    public function __construct(
        private readonly BookService $bookService,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('manage', Book::class);

        $filters = $request->only(['search', 'category', 'status', 'reading_level']);

        $books = Book::query()
            ->filter($filters)
            ->orderBy('title')
            ->paginate(15)
            ->withQueryString();

        $categories = Book::query()->distinct()->orderBy('category')->pluck('category');

        return view('library.books.index', [
            'books' => $books,
            'categories' => $categories,
            'statuses' => BookStatus::cases(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('manage', Book::class);

        return view('library.books.create', [
            'statuses' => BookStatus::cases(),
        ]);
    }

    public function store(StoreBookRequest $request): RedirectResponse
    {
        $book = $this->bookService->create($request->validated(), $request->file('cover'));

        return redirect()
            ->route('library.books.show', $book)
            ->with('success', 'Data buku berhasil ditambahkan.');
    }

    public function show(Book $book): View
    {
        Gate::authorize('view', $book);

        $book->load([
            'loans' => fn ($q) => $q->with('member.user')->latest('borrowed_at')->limit(15),
        ]);

        return view('library.books.show', [
            'book' => $book,
        ]);
    }

    public function edit(Book $book): View
    {
        Gate::authorize('manage', Book::class);

        return view('library.books.edit', [
            'book' => $book,
            'statuses' => BookStatus::cases(),
        ]);
    }

    public function update(UpdateBookRequest $request, Book $book): RedirectResponse
    {
        $this->bookService->update($book, $request->validated(), $request->file('cover'));

        return redirect()
            ->route('library.books.show', $book)
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        Gate::authorize('manage', Book::class);

        $this->bookService->delete($book);

        return redirect()
            ->route('library.books.index')
            ->with('success', 'Data buku berhasil dihapus.');
    }

    public function cover(Book $book): StreamedResponse
    {
        Gate::authorize('view', $book);

        abort_if(
            $book->cover_path === null || ! Storage::disk('local')->exists($book->cover_path),
            404,
            'Sampul buku tidak ditemukan.'
        );

        return Storage::disk('local')->response($book->cover_path);
    }
}
