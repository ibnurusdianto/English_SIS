<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\ReportCard;
use App\Support\FeatureFlag;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function billing(Request $request): View
    {
        $guardian = $request->user()?->guardian;
        abort_if($guardian === null, 403, 'Profil orang tua belum tersedia.');

        $studentIds = $guardian->students()->pluck('students.id');

        $invoices = FeatureFlag::enabled('billing_payments')
            ? Invoice::query()
                ->with(['student.user', 'classroom', 'payments'])
                ->whereIn('student_id', $studentIds)
                ->orderByDesc('due_date')
                ->paginate(15)
            : collect();

        return view('orangtua.portal.billing', [
            'invoices' => $invoices,
        ]);
    }

    public function reportCards(Request $request): View
    {
        $guardian = $request->user()?->guardian;
        abort_if($guardian === null, 403, 'Profil orang tua belum tersedia.');

        $studentIds = $guardian->students()->pluck('students.id');

        $reportCards = FeatureFlag::enabled('periodic_report_cards')
            ? ReportCard::query()
                ->with(['student.user', 'student.level', 'classroom.tutor.user'])
                ->whereIn('student_id', $studentIds)
                ->where('status', 'published')
                ->orderByDesc('published_at')
                ->paginate(15)
            : collect();

        return view('orangtua.portal.report-cards', [
            'reportCards' => $reportCards,
        ]);
    }
}
