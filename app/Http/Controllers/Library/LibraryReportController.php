<?php

namespace App\Http\Controllers\Library;

use App\Enums\BookStatus;
use App\Enums\LoanStatus;
use App\Enums\MemberType;
use App\Exports\BooksExport;
use App\Exports\LoansExport;
use App\Exports\MembersExport;
use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LibraryReportController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()?->can('manage-library') ?? false, 403);

        $filters = $request->only(['search', 'category', 'status', 'member_type', 'start_date', 'end_date']);

        $books = Book::query()->filter($filters)->orderBy('title')->paginate(10, ['*'], 'books_page')->withQueryString();
        $members = Member::query()->with('user')->withCount(['activeLoans', 'loans'])->filter($filters)->orderBy('member_code')->paginate(10, ['*'], 'members_page')->withQueryString();
        $loans = Loan::query()->with(['book', 'member.user'])->filter($filters)->latest('borrowed_at')->paginate(10, ['*'], 'loans_page')->withQueryString();

        return view('library.reports.index', [
            'books' => $books,
            'members' => $members,
            'loans' => $loans,
            'categories' => Book::query()->distinct()->orderBy('category')->pluck('category'),
            'bookStatuses' => BookStatus::cases(),
            'memberTypes' => MemberType::cases(),
            'loanStatuses' => LoanStatus::cases(),
            'filters' => $filters,
        ]);
    }

    public function booksExcel(Request $request): BinaryFileResponse
    {
        abort_unless($request->user()?->can('manage-library') ?? false, 403);

        return Excel::download(
            new BooksExport($request->only(['search', 'category', 'status'])),
            'laporan-buku-'.now()->format('Ymd-His').'.xlsx'
        );
    }

    public function booksPdf(Request $request): Response
    {
        abort_unless($request->user()?->can('manage-library') ?? false, 403);

        $books = Book::query()->filter($request->only(['search', 'category', 'status']))->orderBy('title')->get();
        $pdf = Pdf::loadView('exports.library-books-pdf', ['books' => $books, 'generatedAt' => now()])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-buku-'.now()->format('Ymd-His').'.pdf');
    }

    public function membersExcel(Request $request): BinaryFileResponse
    {
        abort_unless($request->user()?->can('manage-library') ?? false, 403);

        return Excel::download(
            new MembersExport($request->only(['search', 'member_type'])),
            'laporan-anggota-'.now()->format('Ymd-His').'.xlsx'
        );
    }

    public function membersPdf(Request $request): Response
    {
        abort_unless($request->user()?->can('manage-library') ?? false, 403);

        $members = Member::query()->with('user')->withCount(['activeLoans', 'loans'])->filter($request->only(['search', 'member_type']))->orderBy('member_code')->get();
        $pdf = Pdf::loadView('exports.library-members-pdf', ['members' => $members, 'generatedAt' => now()])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-anggota-'.now()->format('Ymd-His').'.pdf');
    }

    public function loansExcel(Request $request): BinaryFileResponse
    {
        abort_unless($request->user()?->can('manage-library') ?? false, 403);

        return Excel::download(
            new LoansExport($request->only(['search', 'status', 'start_date', 'end_date'])),
            'laporan-peminjaman-'.now()->format('Ymd-His').'.xlsx'
        );
    }

    public function loansPdf(Request $request): Response
    {
        abort_unless($request->user()?->can('manage-library') ?? false, 403);

        $loans = Loan::query()->with(['book', 'member.user'])->filter($request->only(['search', 'status', 'start_date', 'end_date']))->latest('borrowed_at')->get();
        $pdf = Pdf::loadView('exports.library-loans-pdf', ['loans' => $loans, 'generatedAt' => now()])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-peminjaman-'.now()->format('Ymd-His').'.pdf');
    }
}
