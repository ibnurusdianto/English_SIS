<?php

namespace App\Http\Controllers\Siswa;

use App\Enums\ClassSessionStatus;
use App\Enums\EnrollmentStatus;
use App\Http\Controllers\Controller;
use App\Models\ClassSession;
use App\Models\Invoice;
use App\Models\ReportCard;
use App\Models\Schedule;
use App\Services\AttendanceService;
use App\Services\GradeService;
use App\Services\ScheduleService;
use App\Support\FeatureFlag;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class RekapController extends Controller
{
    public function index(
        Request $request,
        ScheduleService $scheduleService,
        AttendanceService $attendanceService,
        GradeService $gradeService,
    ): View {
        $student = $request->user()?->student;
        abort_if($student === null, 403, 'Profil siswa belum tersedia.');

        $classIds = $student->enrollments()
            ->where('status', EnrollmentStatus::Active->value)
            ->pluck('class_id');

        $schedules = Schedule::query()
            ->with(['classroom.level', 'tutor.user'])
            ->where('is_active', true)
            ->whereIn('class_id', $classIds)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        $attendanceRecap = $attendanceService->recap([
            'student_id' => $student->id,
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
        ]);

        $gradeStats = $gradeService->studentStatistics($student);

        $liveSessions = FeatureFlag::enabled('live_virtual_links')
            ? ClassSession::query()
                ->with(['classroom', 'tutor.user'])
                ->whereIn('class_id', $classIds)
                ->whereNotNull('live_meeting_url')
                ->where('status', '!=', ClassSessionStatus::Cancelled->value)
                ->whereDate('session_date', '>=', now('Asia/Jakarta')->toDateString())
                ->orderBy('session_date')
                ->orderBy('start_time')
                ->limit(10)
                ->get()
            : collect();

        $invoices = FeatureFlag::enabled('billing_payments')
            ? Invoice::query()
                ->with(['classroom', 'payments'])
                ->where('student_id', $student->id)
                ->orderByDesc('due_date')
                ->get()
            : collect();

        $reportCards = FeatureFlag::enabled('periodic_report_cards')
            ? ReportCard::query()
                ->with('classroom')
                ->where('student_id', $student->id)
                ->where('status', 'published')
                ->orderByDesc('published_at')
                ->get()
            : collect();

        return view('siswa.rekap.index', [
            'student' => $student->load(['user', 'level']),
            'schedules' => $schedules,
            'calendarEvents' => $scheduleService->toCalendarEvents($schedules),
            'attendanceRecap' => $attendanceRecap,
            'gradeStats' => $gradeStats,
            'liveSessions' => $liveSessions,
            'invoices' => $invoices,
            'reportCards' => $reportCards,
            'filters' => $request->only(['start_date', 'end_date']),
        ]);
    }
}
