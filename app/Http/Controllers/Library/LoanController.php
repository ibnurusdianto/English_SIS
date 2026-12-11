<?php

namespace App\Http\Controllers\Library;

use App\Enums\BookStatus;
use App\Enums\LoanStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Library\StoreLoanRequest;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use App\Services\LibrarySettingService;
use App\Services\LoanService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class LoanController extends Controller
{
    public function __construct(
        private readonly LoanService $loanService,
        private readonly LibrarySettingService $librarySettings,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Loan::class);

        $filters = $request->only(['search', 'status', 'start_date', 'end_date']);

        $loans = Loan::query()
            ->with(['book', 'member.user', 'processor'])
            ->filter($filters)
            ->latest('borrowed_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('library.loans.index', [
            'loans' => $loans,
            'statuses' => LoanStatus::cases(),
            'filters' => $filters,
        ]);
    }

    public function create(Request $request): View
    {
        Gate::authorize('manage', Loan::class);

        return view('library.loans.create', [
            'books' => Book::query()
                ->where('status', '!=', BookStatus::Lost->value)
                ->where('available_stock', '>', 0)
                ->orderBy('title')
                ->get(),
            'members' => Member::query()
                ->where('is_active', true)
                ->with('user')
                ->withCount('activeLoans')
                ->withSum('unpaidFines', 'amount')
                ->orderBy('member_code')
                ->get(),
            'defaultDurationDays' => $this->librarySettings->loanDurationDays(),
            'prefillMemberCode' => (string) $request->query('member_code', ''),
            'prefillBookCode' => (string) $request->query('book_code', ''),
        ]);
    }

    public function store(StoreLoanRequest $request): RedirectResponse
    {

        $user = $request->user();
        $data = $request->validated();

        $book = Book::query()->findOrFail($data['book_id']);
        $member = Member::query()->findOrFail($data['member_id']);

        $this->loanService->borrow($book, $member, $data, $user);

        return redirect()
            ->route('library.loans.index')
            ->with('success', 'Peminjaman buku berhasil dicatat.');
    }

    public function returnBook(Request $request, Loan $loan): RedirectResponse
    {
        Gate::authorize('manage', Loan::class);

        $markAsLost = $request->boolean('mark_lost');
        $this->loanService->returnLoan($loan, $markAsLost, $request->string('notes')->toString() ?: null);

        return back()->with('success', $markAsLost ? 'Buku ditandai hilang.' : 'Buku berhasil dikembalikan.');
    }

    public function renew(Loan $loan): RedirectResponse
    {
        Gate::authorize('manage', Loan::class);

        $this->loanService->renewLoan($loan);

        return back()->with('success', 'Masa peminjaman buku berhasil diperpanjang.');
    }
}
