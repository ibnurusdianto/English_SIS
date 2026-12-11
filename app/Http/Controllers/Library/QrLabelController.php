<?php

namespace App\Http\Controllers\Library;

use App\Http\Controllers\Controller;
use App\Http\Requests\Library\PrintBookQrLabelsRequest;
use App\Models\Book;
use App\Services\QrLabelAndCardService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class QrLabelController extends Controller
{
    public function __construct(
        private readonly QrLabelAndCardService $qrService,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('manage', Book::class);

        $filters = $request->only(['search', 'category', 'code_from', 'code_to']);

        $books = Book::query()
            ->filter($filters)
            ->when($filters['code_from'] ?? null, fn ($q, string $from) => $q->where('code', '>=', $from))
            ->when($filters['code_to'] ?? null, fn ($q, string $to) => $q->where('code', '<=', $to))
            ->orderBy('code')
            ->paginate(30)
            ->withQueryString();

        $categories = Book::query()->distinct()->orderBy('category')->pluck('category');

        return view('library.qr-labels.index', [
            'books' => $books,
            'categories' => $categories,
            'filters' => $filters,
            'maxBatch' => (int) config('library.qr_batch_limit', 200),
        ]);
    }

    public function print(PrintBookQrLabelsRequest $request): Response
    {
        $validated = $request->validated();
        $books = Book::query()
            ->whereIn('id', $validated['book_ids'])
            ->orderBy('code')
            ->get();

        $labels = $this->qrService->prepareBookLabels($books, (int) $validated['copies']);
        $columns = $validated['layout'] === '4x10' ? 4 : 3;

        return Pdf::loadView('exports.book-qr-labels-pdf', [
            'labels' => $labels,
            'columns' => $columns,
            'layout' => $validated['layout'],
        ])->setPaper('a4', 'portrait')->download('label-qr-buku-'.now('Asia/Jakarta')->format('Ymd-His').'.pdf');
    }
}
