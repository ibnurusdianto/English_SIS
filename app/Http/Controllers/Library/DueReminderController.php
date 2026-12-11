<?php

namespace App\Http\Controllers\Library;

use App\Enums\LoanStatus;
use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\ReminderLog;
use App\Services\DueReminderService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class DueReminderController extends Controller
{
    public function __construct(
        private readonly DueReminderService $reminderService,
    ) {}

    public function index(): View
    {
        Gate::authorize('manage-library');

        $today = now('Asia/Jakarta')->toDateString();

        $dueTodayOrOverdue = Loan::query()
            ->with(['book', 'member.user'])
            ->whereIn('status', [LoanStatus::Borrowed->value, LoanStatus::Overdue->value])
            ->whereDate('due_date', '<=', $today)
            ->orderBy('due_date')
            ->paginate(15);

        $logs = ReminderLog::query()
            ->with(['loan.book', 'member.user'])
            ->latest('sent_at')
            ->limit(20)
            ->get();

        return view('library.reminders.index', [
            'loans' => $dueTodayOrOverdue,
            'logs' => $logs,
        ]);
    }

    public function runBatch(): RedirectResponse
    {
        Gate::authorize('manage-library');

        $result = $this->reminderService->dispatchReminders();

        return back()->with('success', "Proses pengingat selesai: {$result['total']} pengingat dikirim (H-N: {$result['before_due']}, Terlambat: {$result['overdue']}).");
    }

    public function sendManual(Loan $loan): RedirectResponse
    {
        Gate::authorize('manage-library');

        $type = $loan->due_date->lessThan(now('Asia/Jakarta')->startOfDay()) ? 'overdue' : 'before_due';
        $sent = $this->reminderService->sendForLoan($loan, $type);

        return back()->with(
            $sent ? 'success' : 'info',
            $sent ? 'Pengingat jatuh tempo berhasil dikirim ulang.' : 'Pengingat untuk hari ini sudah pernah dikirim.',
        );
    }
}
