<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DayOfWeek;
use App\Enums\DeliveryMode;
use App\Http\Controllers\Controller;
use App\Http\Requests\Rekap\StoreScheduleRequest;
use App\Http\Requests\Rekap\UpdateScheduleRequest;
use App\Models\Classroom;
use App\Models\Schedule;
use App\Models\Tutor;
use App\Services\ScheduleService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ScheduleController extends Controller
{
    public function __construct(
        private readonly ScheduleService $scheduleService,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('create', Schedule::class);

        $filters = $request->only(['search', 'class_id', 'tutor_id', 'day_of_week', 'delivery_mode']);

        $schedulesQuery = Schedule::query()
            ->with(['classroom.level', 'classroom.tutor.user', 'tutor.user'])
            ->filter($filters)
            ->orderBy('day_of_week')
            ->orderBy('start_time');

        $allForCalendar = (clone $schedulesQuery)->where('is_active', true)->get();
        $schedules = $schedulesQuery->paginate(15)->withQueryString();

        return view('admin.schedules.index', [
            'schedules' => $schedules,
            'calendarEvents' => $this->scheduleService->toCalendarEvents($allForCalendar),
            'classes' => Classroom::query()->active()->with('level')->orderBy('name')->get(),
            'tutors' => Tutor::query()->active()->with('user')->get(),
            'days' => DayOfWeek::cases(),
            'modes' => DeliveryMode::cases(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Schedule::class);

        return view('admin.schedules.create', [
            'classes' => Classroom::query()->active()->with(['level', 'tutor.user'])->orderBy('name')->get(),
            'tutors' => Tutor::query()->active()->with('user')->get(),
            'days' => DayOfWeek::cases(),
            'modes' => DeliveryMode::cases(),
        ]);
    }

    public function store(StoreScheduleRequest $request): RedirectResponse
    {
        Gate::authorize('create', Schedule::class);

        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        $this->scheduleService->save($data);

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal belajar berhasil ditambahkan.');
    }

    public function edit(Schedule $schedule): View
    {
        Gate::authorize('update', $schedule);

        return view('admin.schedules.edit', [
            'schedule' => $schedule->load(['classroom', 'tutor.user']),
            'classes' => Classroom::query()->active()->with(['level', 'tutor.user'])->orderBy('name')->get(),
            'tutors' => Tutor::query()->active()->with('user')->get(),
            'days' => DayOfWeek::cases(),
            'modes' => DeliveryMode::cases(),
        ]);
    }

    public function update(UpdateScheduleRequest $request, Schedule $schedule): RedirectResponse
    {
        Gate::authorize('update', $schedule);

        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $this->scheduleService->save($data, $schedule);

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal belajar berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule): RedirectResponse
    {
        Gate::authorize('delete', $schedule);

        $schedule->delete();

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal belajar berhasil dihapus.');
    }
}
