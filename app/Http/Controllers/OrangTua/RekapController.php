<?php

namespace App\Http\Controllers\OrangTua;

use App\Enums\EnrollmentStatus;
use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\ReportCard;
use App\Models\Schedule;
use App\Models\Student;
use App\Services\AttendanceService;
use App\Services\GradeService;
use App\Services\ScheduleService;
use App\Services\SkillScoreService;
use App\Support\FeatureFlag;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class RekapController extends Controller
{
    public function show(
        Request $request,
        Student $student,
        ScheduleService $scheduleService,
        AttendanceService $attendanceService,
        GradeService $gradeService,
        SkillScoreService $skillScoreService,
    ): View {
        Gate::authorize('view', $student);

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

        $invoices = FeatureFlag::enabled('billing_payments') && FeatureFlag::enabled('guardian_portal_extended')
            ? Invoice::query()
                ->with(['classroom', 'payments'])
                ->where('student_id', $student->id)
                ->orderByDesc('due_date')
                ->get()
            : collect();

        $reportCards = FeatureFlag::enabled('periodic_report_cards') && FeatureFlag::enabled('guardian_portal_extended')
            ? ReportCard::query()
                ->with('classroom')
                ->where('student_id', $student->id)
                ->where('status', 'published')
                ->orderByDesc('published_at')
                ->get()
            : collect();

        return view('orangtua.children.rekap', [
            'student' => $student->load(['user', 'level']),
            'schedules' => $schedules,
            'calendarEvents' => $scheduleService->toCalendarEvents($schedules),
            'attendanceRecap' => $attendanceRecap,
            'gradeStats' => $gradeStats,
            'radar' => $skillScoreService->radarDataForStudent($student),
            'invoices' => $invoices,
            'reportCards' => $reportCards,
            'filters' => $request->only(['start_date', 'end_date']),
        ]);
    }
}
