<?php

namespace App\Http\Controllers\Library;

use App\Enums\AcquisitionStatus;
use App\Exports\AcquisitionsExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Library\StoreAcquisitionRequest;
use App\Http\Requests\Library\TransitionAcquisitionRequest;
use App\Models\Acquisition;
use App\Services\AcquisitionService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AcquisitionController extends Controller
{
    public function __construct(
        private readonly AcquisitionService $acquisitionService,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Acquisition::class);

        $filters = $request->only(['search', 'status', 'start_date', 'end_date']);

        $acquisitions = Acquisition::query()
            ->with(['requester', 'reviewer', 'book'])
            ->filter($filters)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('library.acquisitions.index', [
            'acquisitions' => $acquisitions,
            'statuses' => AcquisitionStatus::cases(),
            'filters' => $filters,
        ]);
    }

    public function requestForm(Request $request): View
    {
        Gate::authorize('create', Acquisition::class);

        $myRequests = Acquisition::query()
            ->where('requester_id', $request->user()?->id)
            ->latest()
            ->paginate(10);

        return view('library.acquisitions.request', [
            'myRequests' => $myRequests,
        ]);
    }

    public function store(StoreAcquisitionRequest $request): RedirectResponse
    {

        $requester = $request->user();
        $this->acquisitionService->create($request->validated(), $requester);

        $targetRoute = $requester->can('manage-library')
            ? 'library.acquisitions.index'
            : 'library.acquisitions.request';

        return redirect()
            ->route($targetRoute)
            ->with('success', 'Usulan pengadaan buku berhasil diajukan.');
    }

    public function transition(TransitionAcquisitionRequest $request, Acquisition $acquisition): RedirectResponse
    {
        Gate::authorize('transition', $acquisition);

        $reviewer = $request->user();
        $this->acquisitionService->transition($acquisition, $request->validated(), $reviewer);

        return back()->with('success', 'Status pengadaan buku berhasil diperbarui.');
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        Gate::authorize('viewAny', Acquisition::class);

        return Excel::download(
            new AcquisitionsExport($request->only(['search', 'status', 'start_date', 'end_date'])),
            'laporan-pengadaan-'.now('Asia/Jakarta')->format('Ymd-His').'.xlsx',
        );
    }

    public function exportPdf(Request $request): Response
    {
        Gate::authorize('viewAny', Acquisition::class);

        $filters = $request->only(['search', 'status', 'start_date', 'end_date']);
        $rows = Acquisition::query()->with(['requester', 'reviewer'])->filter($filters)->latest()->get();

        return Pdf::loadView('exports.acquisitions-pdf', [
            'acquisitions' => $rows,
            'filters' => $filters,
        ])->setPaper('a4', 'landscape')->download('laporan-pengadaan-'.now('Asia/Jakarta')->format('Ymd-His').'.pdf');
    }
}
