<?php

namespace App\Http\Controllers\Library;

use App\Exports\GuestbookExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Library\StoreGuestbookEntryRequest;
use App\Models\GuestbookEntry;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class GuestbookController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', GuestbookEntry::class);

        $filters = $request->only(['search', 'start_date', 'end_date']);

        $entries = GuestbookEntry::query()
            ->with('recordedBy')
            ->filter($filters)
            ->latest('visited_at')
            ->paginate(15)
            ->withQueryString();

        $dailyRows = GuestbookEntry::query()
            ->where('visited_at', '>=', now('Asia/Jakarta')->subDays(13)->startOfDay())
            ->select(DB::raw('DATE(visited_at) as visit_day'), DB::raw('COUNT(*) as total'))
            ->groupBy('visit_day')
            ->orderBy('visit_day')
            ->get();

        return view('library.guestbook.index', [
            'entries' => $entries,
            'filters' => $filters,
            'chartLabels' => $dailyRows->pluck('visit_day')->toArray(),
            'chartValues' => $dailyRows->pluck('total')->map(fn ($v) => (int) $v)->toArray(),
        ]);
    }

    public function publicForm(Request $request): View
    {
        $a = random_int(1, 9);
        $b = random_int(1, 9);
        $request->session()->put('guestbook_captcha_answer', $a + $b);

        return view('library.guestbook.public', [
            'captchaQuestion' => "Berapa {$a} + {$b}?",
        ]);
    }

    public function store(StoreGuestbookEntryRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        GuestbookEntry::query()->create([
            'name' => strip_tags($validated['name']),
            'affiliation' => strip_tags($validated['affiliation']),
            'purpose' => strip_tags($validated['purpose']),
            'visited_at' => now('Asia/Jakarta'),
            'notes' => isset($validated['notes']) ? strip_tags($validated['notes']) : null,
            'recorded_by' => $request->user()?->id,
        ]);

        return back()->with('success', 'Data kunjungan perpustakaan berhasil dicatat.');
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        Gate::authorize('viewAny', GuestbookEntry::class);

        return Excel::download(
            new GuestbookExport($request->only(['search', 'start_date', 'end_date'])),
            'buku-tamu-perpustakaan-'.now('Asia/Jakarta')->format('Ymd-His').'.xlsx',
        );
    }
}
