<?php

namespace App\Http\Controllers\Rekap;

use App\Enums\AttendanceStatus;
use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Http\Requests\Rekap\StoreTutorAttendanceRequest;
use App\Http\Requests\Rekap\StoreTutorSelfieGpsRequest;
use App\Models\ClassSession;
use App\Models\Tutor;
use App\Models\TutorAttendance;
use App\Services\TutorAttendanceService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TutorAttendanceController extends Controller
{
    public function __construct(
        private readonly TutorAttendanceService $tutorAttendanceService,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', TutorAttendance::class);

        $user = $request->user();
        $isTutor = $user->hasRole(RoleName::Tutor->value);
        $filters = $request->only(['tutor_id', 'mode', 'status', 'start_date', 'end_date']);

        if ($isTutor) {
            $filters['tutor_id'] = $user->tutor?->id;
        }

        $attendances = TutorAttendance::query()
            ->with(['tutor.user', 'classSession.classroom', 'recorder'])
            ->filter($filters)
            ->orderByDesc('attendance_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $tutorSessions = $isTutor && $user->tutor !== null
            ? ClassSession::query()
                ->with('classroom')
                ->where('tutor_id', $user->tutor->id)
                ->whereDate('session_date', '>=', now('Asia/Jakarta')->subDays(7)->toDateString())
                ->orderByDesc('session_date')
                ->limit(20)
                ->get()
            : collect();

        return view('rekap.tutor-attendances.index', [
            'attendances' => $attendances,
            'tutors' => Tutor::query()->active()->with('user')->get(),
            'sessions' => ClassSession::query()->with('classroom')->orderByDesc('session_date')->limit(50)->get(),
            'tutorSessions' => $tutorSessions,
            'statuses' => AttendanceStatus::cases(),
            'gpsSettings' => $this->tutorAttendanceService->gpsSettings(),
            'isTutor' => $isTutor,
            'filters' => $filters,
        ]);
    }

    public function storeManual(StoreTutorAttendanceRequest $request): RedirectResponse
    {

        $actor = $request->user();
        $this->tutorAttendanceService->recordManual($request->validated(), $actor);

        return back()->with('success', 'Absensi tutor manual berhasil dicatat.');
    }

    public function storeSelfieGps(StoreTutorSelfieGpsRequest $request): RedirectResponse
    {

        $actor = $request->user();
        $tutor = $actor->tutor;
        abort_if($tutor === null, 403, 'Profil tutor tidak ditemukan.');

        $attendance = $this->tutorAttendanceService->checkInSelfieGps(
            $tutor,
            $request->validated(),
            $request->file('selfie'),
            $actor
        );

        return back()->with(
            'success',
            "Presensi selfie & GPS tercatat (jarak {$attendance->distance_meters} m dari pusat lokasi)."
        );
    }

    public function selfie(TutorAttendance $tutorAttendance): StreamedResponse
    {
        Gate::authorize('viewSelfie', $tutorAttendance);

        abort_if(
            $tutorAttendance->selfie_path === null || ! Storage::disk('local')->exists($tutorAttendance->selfie_path),
            404,
            'Foto selfie tidak ditemukan.'
        );

        return Storage::disk('local')->response($tutorAttendance->selfie_path);
    }
}
