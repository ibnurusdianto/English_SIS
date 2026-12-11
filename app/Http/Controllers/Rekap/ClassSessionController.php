<?php

namespace App\Http\Controllers\Rekap;

use App\Enums\AttendanceStatus;
use App\Enums\ClassSessionStatus;
use App\Enums\DeliveryMode;
use App\Enums\EnrollmentStatus;
use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Http\Requests\Rekap\BulkAttendanceRequest;
use App\Http\Requests\Rekap\GenerateClassSessionsRequest;
use App\Http\Requests\Rekap\StoreClassSessionRequest;
use App\Http\Requests\Rekap\UpdateClassSessionRequest;
use App\Models\Classroom;
use App\Models\ClassSession;
use App\Models\Schedule;
use App\Models\Tutor;
use App\Services\AttendanceService;
use App\Services\ClassSessionService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ClassSessionController extends Controller
{
    public function __construct(
        private readonly ClassSessionService $sessionService,
        private readonly AttendanceService $attendanceService,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', ClassSession::class);

        $user = $request->user();
        $filters = $request->only(['search', 'class_id', 'status', 'start_date', 'end_date']);

        $isTutor = $user->hasRole(RoleName::Tutor->value);
        $tutorId = $user->tutor?->id;

        if ($isTutor) {
            $filters['tutor_id'] = $tutorId;
        }

        $sessions = ClassSession::query()
            ->with(['classroom.level', 'tutor.user'])
            ->withCount(['attendances'])
            ->when($isTutor, function ($q) use ($tutorId): void {
                $q->where(function ($sub) use ($tutorId): void {
                    $sub->where('tutor_id', $tutorId)
                        ->orWhereHas('classroom', fn ($cq) => $cq->where('tutor_id', $tutorId));
                });
            })
            ->filter($filters)
            ->orderByDesc('session_date')
            ->orderByDesc('start_time')
            ->paginate(15)
            ->withQueryString();

        $classes = Classroom::query()
            ->active()
            ->with('level')
            ->when($isTutor, fn ($q) => $q->where('tutor_id', $tutorId))
            ->orderBy('name')
            ->get();

        $schedules = Schedule::query()
            ->active()
            ->with('classroom')
            ->when($isTutor, fn ($q) => $q->where(function ($sub) use ($tutorId): void {
                $sub->where('tutor_id', $tutorId)->orWhereHas('classroom', fn ($cq) => $cq->where('tutor_id', $tutorId));
            }))
            ->orderBy('day_of_week')
            ->get();

        return view('rekap.sessions.index', [
            'sessions' => $sessions,
            'classes' => $classes,
            'schedules' => $schedules,
            'statuses' => ClassSessionStatus::cases(),
            'filters' => $filters,
        ]);
    }

    public function create(Request $request): View
    {
        Gate::authorize('viewAny', ClassSession::class);

        $user = $request->user();
        $isTutor = $user->hasRole(RoleName::Tutor->value);
        $tutorId = $user->tutor?->id;

        return view('rekap.sessions.create', [
            'classes' => Classroom::query()
                ->active()
                ->with(['level', 'tutor.user'])
                ->when($isTutor, fn ($q) => $q->where('tutor_id', $tutorId))
                ->orderBy('name')
                ->get(),
            'tutors' => Tutor::query()->active()->with('user')->get(),
            'modes' => DeliveryMode::cases(),
            'statuses' => ClassSessionStatus::cases(),
        ]);
    }

    public function store(StoreClassSessionRequest $request): RedirectResponse
    {

        $user = $request->user();
        $session = $this->sessionService->createManual($request->validated(), $user);

        return redirect()
            ->route('rekap.sessions.attendance', $session)
            ->with('success', 'Sesi pertemuan berhasil dibuat.');
    }

    public function generate(GenerateClassSessionsRequest $request): RedirectResponse
    {

        $user = $request->user();
        $data = $request->validated();
        $schedule = Schedule::query()->findOrFail($data['schedule_id']);

        $count = $this->sessionService->generateFromSchedule(
            $schedule,
            $data['start_date'],
            $data['end_date'],
            $user
        );

        return redirect()
            ->route('rekap.sessions.index')
            ->with('success', "Berhasil membuat {$count} sesi pertemuan dari jadwal.");
    }

    public function edit(ClassSession $classSession): View
    {
        Gate::authorize('update', $classSession);

        return view('rekap.sessions.edit', [
            'session' => $classSession->load(['classroom.level', 'tutor.user']),
            'tutors' => Tutor::query()->active()->with('user')->get(),
            'modes' => DeliveryMode::cases(),
            'statuses' => ClassSessionStatus::cases(),
        ]);
    }

    public function update(UpdateClassSessionRequest $request, ClassSession $classSession): RedirectResponse
    {
        $classSession->update($request->validated());

        return redirect()
            ->route('rekap.sessions.index')
            ->with('success', 'Sesi pertemuan berhasil diperbarui.');
    }

    public function destroy(ClassSession $classSession): RedirectResponse
    {
        Gate::authorize('delete', $classSession);

        $classSession->delete();

        return redirect()
            ->route('rekap.sessions.index')
            ->with('success', 'Sesi pertemuan berhasil dihapus.');
    }

    public function attendance(ClassSession $classSession): View
    {
        Gate::authorize('recordAttendance', $classSession);

        $classSession->load(['classroom.level', 'tutor.user']);

        $enrollments = $classSession->classroom
            ->enrollments()
            ->with(['student.user', 'student.level'])
            ->where('status', EnrollmentStatus::Active->value)
            ->get()
            ->sortBy('student.student_code');

        $existingAttendances = $classSession->attendances()
            ->get()
            ->keyBy('student_id');

        return view('rekap.sessions.attendance', [
            'session' => $classSession,
            'enrollments' => $enrollments,
            'existingAttendances' => $existingAttendances,
            'attendanceStatuses' => AttendanceStatus::cases(),
        ]);
    }

    public function storeAttendance(BulkAttendanceRequest $request, ClassSession $classSession): RedirectResponse
    {

        $user = $request->user();
        $data = $request->validated();

        $this->attendanceService->bulkRecord($classSession, $data['attendances'], $user);

        return redirect()
            ->route('rekap.sessions.attendance', $classSession)
            ->with('success', 'Absensi kelas berhasil disimpan.');
    }
}
