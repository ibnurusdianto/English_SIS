<?php

namespace App\Http\Controllers\Rekap;

use App\Enums\BillType;
use App\Enums\InvoiceStatus;
use App\Enums\PaymentMethod;
use App\Http\Controllers\Controller;
use App\Http\Requests\Rekap\StoreInvoiceRequest;
use App\Http\Requests\Rekap\StorePaymentRequest;
use App\Models\Classroom;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Student;
use App\Services\BillingService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class BillingController extends Controller
{
    public function __construct(
        private readonly BillingService $billingService,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Invoice::class);

        $filters = $request->only(['search', 'student_id', 'bill_type', 'status']);

        $invoices = Invoice::query()
            ->with(['student.user', 'student.level', 'classroom'])
            ->filter($filters)
            ->orderByDesc('due_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $summary = [
            'total_billed' => (int) Invoice::query()->where('status', '!=', InvoiceStatus::Cancelled->value)->sum('amount'),
            'total_paid' => (int) Invoice::query()->where('status', '!=', InvoiceStatus::Cancelled->value)->sum('paid_amount'),
            'unpaid_count' => Invoice::query()->whereIn('status', [InvoiceStatus::Unpaid->value, InvoiceStatus::Partial->value, InvoiceStatus::Overdue->value])->count(),
        ];

        return view('rekap.billing.index', [
            'invoices' => $invoices,
            'students' => Student::query()->active()->with('user')->orderBy('student_code')->get(),
            'billTypes' => BillType::cases(),
            'statuses' => InvoiceStatus::cases(),
            'summary' => $summary,
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('manage', Invoice::class);

        return view('rekap.billing.create', [
            'students' => Student::query()->active()->with(['user', 'level'])->orderBy('student_code')->get(),
            'classes' => Classroom::query()->active()->with('level')->orderBy('name')->get(),
            'billTypes' => BillType::cases(),
        ]);
    }

    public function store(StoreInvoiceRequest $request): RedirectResponse
    {

        $actor = $request->user();
        $invoice = $this->billingService->createInvoice($request->validated(), $actor);

        return redirect()
            ->route('rekap.billing.show', $invoice)
            ->with('success', "Invoice {$invoice->invoice_number} berhasil dibuat.");
    }

    public function show(Invoice $invoice): View
    {
        Gate::authorize('view', $invoice);

        $invoice->load(['student.user', 'student.level', 'classroom', 'payments.receiver']);

        return view('rekap.billing.show', [
            'invoice' => $invoice,
            'paymentMethods' => PaymentMethod::cases(),
            'canManage' => auth()->user()?->can('manage', Invoice::class) ?? false,
        ]);
    }

    public function storePayment(StorePaymentRequest $request, Invoice $invoice): RedirectResponse
    {

        $actor = $request->user();
        $payment = $this->billingService->recordPayment($invoice, $request->validated(), $actor);

        return back()->with('success', "Pembayaran {$payment->receipt_number} berhasil dicatat.");
    }

    public function cancel(Request $request, Invoice $invoice): RedirectResponse
    {
        Gate::authorize('manage', Invoice::class);

        $actor = $request->user();

        $this->billingService->cancelInvoice($invoice, $actor);

        return back()->with('success', "Invoice {$invoice->invoice_number} dibatalkan.");
    }

    public function receiptPdf(Payment $payment): Response
    {
        $payment->loadMissing(['invoice.student.user', 'invoice.student.level', 'invoice.classroom', 'receiver']);
        Gate::authorize('view', $payment->invoice);

        $pdf = Pdf::loadView('exports.payment-receipt-pdf', [
            'payment' => $payment,
            'invoice' => $payment->invoice,
        ])->setPaper('a5', 'landscape');

        return $pdf->download("kuitansi-{$payment->receipt_number}.pdf");
    }

    public function arrears(Request $request): View
    {
        Gate::authorize('viewAny', Invoice::class);

        $arrears = Invoice::query()
            ->with(['student.user', 'student.level', 'classroom'])
            ->whereIn('status', [InvoiceStatus::Unpaid->value, InvoiceStatus::Partial->value, InvoiceStatus::Overdue->value])
            ->when($request->filled('search'), function ($q) use ($request): void {
                $s = $request->string('search')->toString();
                $q->where(function ($sub) use ($s): void {
                    $sub->where('invoice_number', 'like', "%{$s}%")
                        ->orWhereHas('student.user', fn ($u) => $u->where('name', 'like', "%{$s}%"));
                });
            })
            ->orderBy('due_date')
            ->paginate(20)
            ->withQueryString();

        return view('rekap.billing.arrears', [
            'arrears' => $arrears,
            'search' => $request->string('search')->toString(),
        ]);
    }

    public function arrearsPdf(): Response
    {
        Gate::authorize('viewAny', Invoice::class);

        $arrears = Invoice::query()
            ->with(['student.user', 'student.level'])
            ->whereIn('status', [InvoiceStatus::Unpaid->value, InvoiceStatus::Partial->value, InvoiceStatus::Overdue->value])
            ->orderBy('due_date')
            ->get();

        $pdf = Pdf::loadView('exports.arrears-pdf', [
            'arrears' => $arrears,
            'generatedAt' => now('Asia/Jakarta'),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('rekap-tunggakan-'.now('Asia/Jakarta')->format('Ymd').'.pdf');
    }
}
