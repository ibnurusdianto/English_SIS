<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Services\ScheduleService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request, ScheduleService $scheduleService): View
    {
        $tutor = $request->user()?->tutor;
        abort_if($tutor === null, 403, 'Profil tutor belum tersedia.');

        $schedules = Schedule::query()
            ->with(['classroom.level', 'tutor.user'])
            ->where('is_active', true)
            ->where(function ($q) use ($tutor): void {
                $q->where('tutor_id', $tutor->id)
                    ->orWhereHas('classroom', fn ($cq) => $cq->where('tutor_id', $tutor->id));
            })
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        return view('tutor.schedules.index', [
            'schedules' => $schedules,
            'calendarEvents' => $scheduleService->toCalendarEvents($schedules),
        ]);
    }
}
