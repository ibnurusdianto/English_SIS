<?php

namespace App\Http\Controllers\Rekap;

use App\Enums\AttendanceStatus;
use App\Enums\ClassSessionStatus;
use App\Enums\EnrollmentStatus;
use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Http\Requests\Rekap\ScanQrRfidRequest;
use App\Models\Attendance;
use App\Models\ClassSession;
use App\Models\Student;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrAttendanceController extends Controller
{
    public function index(Request $request, ?ClassSession $classSession = null): View
    {
        Gate::authorize('viewAny', ClassSession::class);

        $user = $request->user();
        $isTutor = $user->hasRole(RoleName::Tutor->value);
        $tutorId = $user->tutor?->id;

        $sessions = ClassSession::query()
            ->with(['classroom.level'])
            ->when($isTutor, fn ($q) => $q->where('tutor_id', $tutorId))
            ->orderByDesc('session_date')
            ->limit(30)
            ->get();

        $selectedSession = $classSession ?? ($request->filled('session_id')
            ? $sessions->firstWhere('id', $request->integer('session_id'))
            : $sessions->first());

        $enrollments = collect();
        $existingAttendances = collect();

        if ($selectedSession !== null) {
            Gate::authorize('recordAttendance', $selectedSession);
            $selectedSession->load(['classroom.level', 'tutor.user']);

            $enrollments = $selectedSession->classroom
                ->enrollments()
                ->with(['student.user', 'student.level'])
                ->where('status', EnrollmentStatus::Active->value)
                ->get()
                ->sortBy('student.student_code');

            $existingAttendances = $selectedSession->attendances()
                ->with(['student.user'])
                ->get()
                ->keyBy('student_id');
        }

        return view('rekap.qr-attendance.index', [
            'sessions' => $sessions,
            'selectedSession' => $selectedSession,
            'enrollments' => $enrollments,
            'existingAttendances' => $existingAttendances,
        ]);
    }

    public function scan(ScanQrRfidRequest $request, ClassSession $classSession): RedirectResponse|JsonResponse
    {

        $actor = $request->user();
        $code = trim($request->string('code')->toString());

        $student = Student::query()
            ->with('user')
            ->where(function ($q) use ($code): void {
                $q->where('qr_token', $code)
                    ->orWhere('rfid_code', $code)
                    ->orWhere('student_code', $code);
            })
            ->whereHas('enrollments', function ($q) use ($classSession): void {
                $q->where('class_id', $classSession->class_id)
                    ->where('status', EnrollmentStatus::Active->value);
            })
            ->first();

        if ($student === null) {
            $message = "Kode '{$code}' tidak cocok dengan siswa aktif pada kelas sesi ini.";
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $message], 422);
            }

            return back()->with('error', $message)->withInput();
        }

        Attendance::query()->updateOrCreate(
            [
                'class_session_id' => $classSession->id,
                'student_id' => $student->id,
            ],
            [
                'status' => AttendanceStatus::Hadir->value,
                'note' => 'Presensi QR/RFID',
                'recorded_by' => $actor->id,
                'recorded_at' => now('Asia/Jakarta'),
            ]
        );

        if ($classSession->status === ClassSessionStatus::Scheduled) {
            $classSession->update(['status' => ClassSessionStatus::Completed->value]);
        }

        $message = "Kehadiran {$student->user->name} ({$student->student_code}) berhasil dicatat.";
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $message, 'student_id' => $student->id]);
        }

        return redirect()
            ->route('rekap.qr-attendance.index', ['classSession' => $classSession->id])
            ->with('success', $message);
    }

    public function studentQrSvg(Student $student): Response
    {
        Gate::authorize('view', $student);

        $token = $student->ensureQrToken();
        $svg = QrCode::format('svg')->size(180)->margin(1)->generate($token);

        return response($svg, 200, ['Content-Type' => 'image/svg+xml']);
    }
}
