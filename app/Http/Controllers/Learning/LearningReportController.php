<?php

namespace App\Http\Controllers\Learning;

use App\Enums\RoleName;
use App\Exports\LearningPerformanceExport;
use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Course;
use App\Models\Level;
use App\Models\Student;
use App\Models\User;
use App\Services\LearningReportService;
use App\Services\SkillScoreService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LearningReportController extends Controller
{
    public function __construct(
        private readonly LearningReportService $reportService,
        private readonly SkillScoreService $skillScoreService,
    ) {}

    public function index(Request $request): View
    {

        $user = $request->user();
        $filters = $this->scopedFilters($request, $user);
        $isTutor = $user->hasRole(RoleName::Tutor->value);
        $tutorId = $user->tutor?->id;

        $rows = $this->reportService->performanceRows($filters);

        return view('learning.reports.index', [
            'rows' => $rows,
            'levels' => Level::query()->active()->get(),
            'classes' => Classroom::query()->active()->when($isTutor, fn ($q) => $q->where('tutor_id', $tutorId))->orderBy('name')->get(),
            'courses' => Course::query()->when($isTutor, fn ($q) => $q->whereHas('classroom', fn ($cq) => $cq->where('tutor_id', $tutorId)))->orderBy('title')->get(),
            'filters' => $filters,
        ]);
    }

    public function studentSkills(Request $request, Student $student): View
    {
        Gate::authorize('view', $student);

        $courseId = $request->filled('course_id') ? $request->integer('course_id') : null;
        $radar = $this->skillScoreService->radarDataForStudent($student, $courseId);

        $courses = Course::query()
            ->whereHas('classroom.enrollments', fn ($q) => $q->where('student_id', $student->id))
            ->orderBy('title')
            ->get();

        return view('learning.reports.student-skills', [
            'student' => $student->load(['user', 'level']),
            'radar' => $radar,
            'courses' => $courses,
            'selectedCourseId' => $courseId,
        ]);
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {

        $user = $request->user();
        $rows = $this->reportService->performanceRows($this->scopedFilters($request, $user));

        return Excel::download(
            new LearningPerformanceExport($rows),
            'laporan-pembelajaran-'.now()->format('Ymd-His').'.xlsx'
        );
    }

    public function exportPdf(Request $request): Response
    {

        $user = $request->user();
        $rows = $this->reportService->performanceRows($this->scopedFilters($request, $user));

        $pdf = Pdf::loadView('exports.learning-performance-pdf', [
            'rows' => $rows,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-pembelajaran-'.now()->format('Ymd-His').'.pdf');
    }

    private function scopedFilters(Request $request, User $user): array
    {
        $filters = $request->only(['search', 'level_id', 'class_id', 'course_id']);

        if ($user->hasRole(RoleName::Tutor->value)) {
            $filters['tutor_id'] = $user->tutor?->id;
        }

        return $filters;
    }
}
