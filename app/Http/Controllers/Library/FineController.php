<?php

namespace App\Http\Controllers\Library;

use App\Enums\FineStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Library\StoreHolidayRequest;
use App\Http\Requests\Library\WaiveFineRequest;
use App\Models\Fine;
use App\Models\Holiday;
use App\Services\FineCalculator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class FineController extends Controller
{
    public function __construct(
        private readonly FineCalculator $fineCalculator,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Fine::class);

        $filters = $request->only(['search', 'status']);

        $fines = Fine::query()
            ->with(['loan.book', 'member.user', 'waivedByUser'])
            ->filter($filters)
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $holidays = Holiday::query()->orderBy('holiday_date')->limit(30)->get();

        $totals = [
            'unpaid' => (int) Fine::query()->whereIn('status', [FineStatus::Unpaid->value, FineStatus::Running->value])->sum('amount'),
            'paid' => (int) Fine::query()->where('status', FineStatus::Paid->value)->sum('amount'),
            'waived' => (int) Fine::query()->where('status', FineStatus::Waived->value)->sum('amount'),
        ];

        return view('library.fines.index', [
            'fines' => $fines,
            'statuses' => FineStatus::cases(),
            'filters' => $filters,
            'holidays' => $holidays,
            'totals' => $totals,
        ]);
    }

    public function syncRunning(): RedirectResponse
    {
        Gate::authorize('viewAny', Fine::class);

        $count = $this->fineCalculator->syncRunningFines();

        return back()->with('success', "Sinkronisasi denda berjalan selesai ({$count} pinjaman terlambat diperbarui).");
    }

    public function pay(Request $request, Fine $fine): RedirectResponse
    {
        Gate::authorize('pay', $fine);

        $actor = $request->user();
        $this->fineCalculator->pay($fine, $actor);

        return back()->with('success', 'Pembayaran denda berhasil dicatat (Lunas).');
    }

    public function waive(WaiveFineRequest $request, Fine $fine): RedirectResponse
    {
        Gate::authorize('waive', $fine);

        $actor = $request->user();
        $this->fineCalculator->waive($fine, $actor, $request->validated('waived_reason'));

        return back()->with('success', 'Denda berhasil dihapuskan dengan catatan alasan.');
    }

    public function storeHoliday(StoreHolidayRequest $request): RedirectResponse
    {
        Holiday::query()->create($request->validated());

        return back()->with('success', 'Hari libur perpustakaan berhasil ditambahkan.');
    }

    public function destroyHoliday(Holiday $holiday): RedirectResponse
    {
        Gate::authorize('manage-library');
        $holiday->delete();

        return back()->with('success', 'Hari libur berhasil dihapus.');
    }
}
