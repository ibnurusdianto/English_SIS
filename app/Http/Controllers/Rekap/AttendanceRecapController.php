<?php

namespace App\Http\Controllers\Rekap;

use App\Enums\RoleName;
use App\Exports\AttendanceRecapExport;
use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Level;
use App\Models\Student;
use App\Models\User;
use App\Services\AttendanceService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AttendanceRecapController extends Controller
{
    public function __construct(
        private readonly AttendanceService $attendanceService,
    ) {}

    public function index(Request $request): View
    {

        $user = $request->user();
        $filters = $this->scopedFilters($request, $user);

        $rows = $this->attendanceService->recap($filters);
        $isTutor = $user->hasRole(RoleName::Tutor->value);
        $tutorId = $user->tutor?->id;

        return view('rekap.attendances.recap', [
            'rows' => $rows,
            'classes' => Classroom::query()->active()->when($isTutor, fn ($q) => $q->where('tutor_id', $tutorId))->orderBy('name')->get(),
            'students' => Student::query()->active()->with('user')->orderBy('student_code')->get(),
            'levels' => Level::query()->active()->get(),
            'filters' => $filters,
        ]);
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {

        $user = $request->user();
        $rows = $this->attendanceService->recap($this->scopedFilters($request, $user));

        return Excel::download(
            new AttendanceRecapExport($rows),
            'rekap-absensi-'.now()->format('Ymd-His').'.xlsx'
        );
    }

    public function exportPdf(Request $request): Response
    {

        $user = $request->user();
        $filters = $this->scopedFilters($request, $user);
        $rows = $this->attendanceService->recap($filters);

        $pdf = Pdf::loadView('exports.attendance-recap-pdf', [
            'rows' => $rows,
            'filters' => $filters,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('rekap-absensi-'.now()->format('Ymd-His').'.pdf');
    }

    private function scopedFilters(Request $request, User $user): array
    {
        $filters = $request->only(['class_id', 'student_id', 'level_id', 'start_date', 'end_date']);

        if ($user->hasRole(RoleName::Tutor->value)) {
            $filters['tutor_id'] = $user->tutor?->id;
        }

        return $filters;
    }
}
