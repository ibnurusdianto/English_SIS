<?php

namespace App\Http\Controllers\Learning;

use App\Enums\ClassSessionStatus;
use App\Enums\EnrollmentStatus;
use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Models\ClassSession;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class LiveClassController extends Controller
{
    public function index(Request $request): View
    {

        $user = $request->user();

        $query = ClassSession::query()
            ->with(['classroom.level', 'tutor.user'])
            ->where('status', '!=', ClassSessionStatus::Cancelled->value)
            ->whereDate('session_date', '>=', now('Asia/Jakarta')->subDays(1)->toDateString());

        if ($user->hasRole(RoleName::Tutor->value)) {
            $tutorId = $user->tutor?->id;
            $query->where('tutor_id', $tutorId);
        } elseif ($user->hasRole(RoleName::Siswa->value)) {
            $classIds = $user->student?->enrollments()
                ->where('status', EnrollmentStatus::Active->value)
                ->pluck('class_id') ?? collect();
            $query->whereIn('class_id', $classIds)->whereNotNull('live_meeting_url');
        } elseif ($user->hasRole(RoleName::OrangTua->value)) {
            $classIds = $user->guardian?->students()
                ->with(['enrollments' => fn ($q) => $q->where('status', EnrollmentStatus::Active->value)])
                ->get()
                ->pluck('enrollments')
                ->flatten()
                ->pluck('class_id') ?? collect();
            $query->whereIn('class_id', $classIds)->whereNotNull('live_meeting_url');
        }

        $sessions = $query->orderBy('session_date')->orderBy('start_time')->paginate(15);

        return view('learning.live-classes.index', [
            'sessions' => $sessions,
            'canManage' => $user->hasAnyRole([RoleName::Admin->value, RoleName::Tutor->value]),
        ]);
    }

    public function updateLink(Request $request, ClassSession $classSession): RedirectResponse
    {
        Gate::authorize('update', $classSession);

        $validated = $request->validate([
            'live_meeting_url' => ['nullable', 'url', 'max:500'],
        ]);

        $classSession->update([
            'live_meeting_url' => $validated['live_meeting_url'] ?? null,
        ]);

        return back()->with('success', 'Tautan kelas virtual berhasil diperbarui.');
    }
}
