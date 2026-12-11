<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ClassroomStatus;
use App\Enums\StudentStatus;
use App\Exports\ClassesExport;
use App\Exports\StudentsExport;
use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Level;
use App\Models\Student;
use App\Models\Tutor;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()?->can('view-reports') ?? false, 403);

        $filters = $request->only(['search', 'level_id', 'status', 'academic_year', 'tutor_id']);

        $students = Student::query()
            ->with(['user', 'level', 'guardians.user'])
            ->filter($filters)
            ->orderBy('student_code')
            ->paginate(10, ['*'], 'students_page')
            ->withQueryString();

        $classes = Classroom::query()
            ->with(['level', 'tutor.user'])
            ->withCount(['activeEnrollments'])
            ->filter($filters)
            ->orderBy('code')
            ->paginate(10, ['*'], 'classes_page')
            ->withQueryString();

        return view('admin.reports.index', [
            'students' => $students,
            'classes' => $classes,
            'levels' => Level::query()->active()->get(),
            'tutors' => Tutor::query()->active()->with('user')->get(),
            'studentStatuses' => StudentStatus::cases(),
            'classStatuses' => ClassroomStatus::cases(),
            'filters' => $filters,
        ]);
    }

    public function studentsExcel(Request $request): BinaryFileResponse
    {
        abort_unless($request->user()?->can('view-reports') ?? false, 403);

        $filters = $request->only(['search', 'level_id', 'status']);

        return Excel::download(
            new StudentsExport($filters),
            'laporan-siswa-'.now()->format('Ymd-His').'.xlsx'
        );
    }

    public function studentsPdf(Request $request): Response
    {
        abort_unless($request->user()?->can('view-reports') ?? false, 403);

        $filters = $request->only(['search', 'level_id', 'status']);
        $students = Student::query()
            ->with(['user', 'level', 'guardians.user'])
            ->filter($filters)
            ->orderBy('student_code')
            ->get();

        $pdf = Pdf::loadView('exports.students-pdf', [
            'students' => $students,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-siswa-'.now()->format('Ymd-His').'.pdf');
    }

    public function classesExcel(Request $request): BinaryFileResponse
    {
        abort_unless($request->user()?->can('view-reports') ?? false, 403);

        $filters = $request->only(['search', 'level_id', 'tutor_id', 'academic_year', 'status']);

        return Excel::download(
            new ClassesExport($filters),
            'laporan-kelas-'.now()->format('Ymd-His').'.xlsx'
        );
    }

    public function classesPdf(Request $request): Response
    {
        abort_unless($request->user()?->can('view-reports') ?? false, 403);

        $filters = $request->only(['search', 'level_id', 'tutor_id', 'academic_year', 'status']);
        $classes = Classroom::query()
            ->with(['level', 'tutor.user'])
            ->withCount(['activeEnrollments'])
            ->filter($filters)
            ->orderBy('code')
            ->get();

        $pdf = Pdf::loadView('exports.classes-pdf', [
            'classes' => $classes,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-kelas-'.now()->format('Ymd-His').'.pdf');
    }
}
