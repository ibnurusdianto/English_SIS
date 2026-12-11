<?php

namespace App\Http\Controllers\Rekap;

use App\Enums\EnrollmentStatus;
use App\Enums\GradeCategory;
use App\Enums\RoleName;
use App\Exports\GradesExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Rekap\BulkGradeRequest;
use App\Http\Requests\Rekap\StoreGradeComponentRequest;
use App\Http\Requests\Rekap\UpdateGradeComponentRequest;
use App\Models\Classroom;
use App\Models\GradeComponent;
use App\Models\Student;
use App\Services\GradeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class GradeController extends Controller
{
    public function __construct(
        private readonly GradeService $gradeService,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', GradeComponent::class);

        $user = $request->user();
        $isTutor = $user->hasRole(RoleName::Tutor->value);
        $tutorId = $user->tutor?->id;

        $filters = $request->only(['search', 'class_id', 'category']);

        $components = GradeComponent::query()
            ->with(['classroom.level'])
            ->withCount(['grades'])
            ->when($isTutor, fn ($q) => $q->whereHas('classroom', fn ($cq) => $cq->where('tutor_id', $tutorId)))
            ->filter($filters)
            ->orderBy('class_id')
            ->orderBy('sort_order')
            ->paginate(15)
            ->withQueryString();

        $classes = Classroom::query()
            ->active()
            ->with('level')
            ->when($isTutor, fn ($q) => $q->where('tutor_id', $tutorId))
            ->orderBy('name')
            ->get();

        $students = Student::query()
            ->active()
            ->with('user')
            ->when($isTutor, fn ($q) => $q->whereHas('classes', fn ($cq) => $cq->where('classes.tutor_id', $tutorId)))
            ->orderBy('student_code')
            ->get();

        return view('rekap.grades.index', [
            'components' => $components,
            'classes' => $classes,
            'students' => $students,
            'categories' => GradeCategory::cases(),
            'filters' => $filters,
        ]);
    }

    public function storeComponent(StoreGradeComponentRequest $request): RedirectResponse
    {
        $component = GradeComponent::query()->create($request->validated());

        return redirect()
            ->route('rekap.grades.scores', $component)
            ->with('success', 'Komponen nilai berhasil dibuat. Silakan input nilai siswa.');
    }

    public function updateComponent(UpdateGradeComponentRequest $request, GradeComponent $gradeComponent): RedirectResponse
    {
        $gradeComponent->update($request->validated());

        return back()->with('success', 'Komponen nilai berhasil diperbarui.');
    }

    public function destroyComponent(GradeComponent $gradeComponent): RedirectResponse
    {
        Gate::authorize('manage', $gradeComponent);

        $gradeComponent->delete();

        return redirect()
            ->route('rekap.grades.index')
            ->with('success', 'Komponen nilai berhasil dihapus.');
    }

    public function scores(GradeComponent $gradeComponent): View
    {
        Gate::authorize('manage', $gradeComponent);

        $gradeComponent->load(['classroom.level']);

        $enrollments = $gradeComponent->classroom
            ->enrollments()
            ->with(['student.user', 'student.level'])
            ->where('status', EnrollmentStatus::Active->value)
            ->get()
            ->sortBy('student.student_code');

        $existingGrades = $gradeComponent->grades()
            ->get()
            ->keyBy('student_id');

        return view('rekap.grades.scores', [
            'component' => $gradeComponent,
            'enrollments' => $enrollments,
            'existingGrades' => $existingGrades,
        ]);
    }

    public function storeScores(BulkGradeRequest $request, GradeComponent $gradeComponent): RedirectResponse
    {

        $user = $request->user();
        $data = $request->validated();

        $this->gradeService->bulkRecord($gradeComponent, $data['grades'], $user);

        return redirect()
            ->route('rekap.grades.scores', $gradeComponent)
            ->with('success', 'Nilai siswa berhasil disimpan.');
    }

    public function studentStats(Request $request, Student $student): View
    {
        Gate::authorize('view', $student);

        $classId = $request->filled('class_id') ? $request->integer('class_id') : null;
        $stats = $this->gradeService->studentStatistics($student, $classId);

        return view('rekap.grades.student-stats', [
            'student' => $student->load(['user', 'level', 'classes']),
            'stats' => $stats,
            'selectedClassId' => $classId,
        ]);
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {

        $user = $request->user();
        $filters = $request->only(['class_id', 'student_id']);
        if ($user->hasRole(RoleName::Tutor->value)) {
            $filters['tutor_id'] = $user->tutor?->id;
        }

        return Excel::download(
            new GradesExport($filters),
            'rekap-nilai-'.now()->format('Ymd-His').'.xlsx'
        );
    }

    public function exportPdf(Request $request): Response
    {

        $user = $request->user();
        $filters = $request->only(['class_id', 'student_id']);
        if ($user->hasRole(RoleName::Tutor->value)) {
            $filters['tutor_id'] = $user->tutor?->id;
        }

        $grades = (new GradesExport($filters))->query()->get();

        $pdf = Pdf::loadView('exports.grades-pdf', [
            'grades' => $grades,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('rekap-nilai-'.now()->format('Ymd-His').'.pdf');
    }
}
