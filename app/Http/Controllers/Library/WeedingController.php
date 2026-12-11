<?php

namespace App\Http\Controllers\Library;

use App\Enums\BookStatus;
use App\Enums\LoanStatus;
use App\Enums\WeedingAction;
use App\Enums\WeedingReason;
use App\Http\Controllers\Controller;
use App\Http\Requests\Library\StoreWeedingRequest;
use App\Models\Book;
use App\Models\Weeding;
use App\Services\WeedingService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class WeedingController extends Controller
{
    public function __construct(
        private readonly WeedingService $weedingService,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Weeding::class);

        $filters = $request->only(['search', 'reason', 'batch_code']);

        $weedings = Weeding::query()
            ->with(['book', 'officer'])
            ->filter($filters)
            ->latest('weeding_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $books = Book::query()
            ->where('available_stock', '>', 0)
            ->orderBy('title')
            ->get();

        $candidates = Book::query()
            ->where('available_stock', '>', 0)
            ->whereDoesntHave('loans', fn ($q) => $q->whereIn('status', [LoanStatus::Borrowed->value, LoanStatus::Overdue->value]))
            ->where(function ($q): void {
                $q->where('published_year', '<=', now()->year - 10)
                    ->orWhere(fn ($r) => $r->where('rating_count', '>', 0)->where('rating_avg', '<', 2.5))
                    ->orWhere('status', BookStatus::Lost->value);
            })
            ->withCount('loans')
            ->orderBy('published_year')
            ->limit(15)
            ->get();

        return view('library.weedings.index', [
            'weedings' => $weedings,
            'books' => $books,
            'candidates' => $candidates,
            'reasons' => WeedingReason::cases(),
            'actions' => WeedingAction::cases(),
            'filters' => $filters,
        ]);
    }

    public function store(StoreWeedingRequest $request): RedirectResponse
    {

        $officer = $request->user();
        $this->weedingService->record($request->validated(), $officer);

        return redirect()
            ->route('library.weedings.index')
            ->with('success', 'Penyusutan koleksi berhasil dicatat.');
    }

    public function exportPdf(Request $request): Response
    {
        Gate::authorize('viewAny', Weeding::class);

        $filters = $request->only(['search', 'reason', 'batch_code']);
        $weedings = Weeding::query()
            ->with(['book', 'officer'])
            ->filter($filters)
            ->latest('weeding_date')
            ->get();

        return Pdf::loadView('exports.weedings-pdf', [
            'weedings' => $weedings,
            'filters' => $filters,
        ])->setPaper('a4', 'landscape')->download('berita-acara-penyusutan-'.now('Asia/Jakarta')->format('Ymd-His').'.pdf');
    }
}
