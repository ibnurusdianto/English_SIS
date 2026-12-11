<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ClassroomStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreClassroomRequest;
use App\Http\Requests\Admin\UpdateClassroomRequest;
use App\Models\Classroom;
use App\Models\Level;
use App\Models\Tutor;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ClassroomController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Classroom::class);

        $filters = $request->only(['search', 'level_id', 'tutor_id', 'academic_year', 'status']);

        $classes = Classroom::query()
            ->with(['level', 'tutor.user'])
            ->withCount(['activeEnrollments'])
            ->filter($filters)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.classes.index', [
            'classes' => $classes,
            'levels' => Level::query()->active()->get(),
            'tutors' => Tutor::query()->active()->with('user')->get(),
            'statuses' => ClassroomStatus::cases(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Classroom::class);

        return view('admin.classes.create', [
            'levels' => Level::query()->active()->get(),
            'tutors' => Tutor::query()->active()->with('user')->get(),
            'statuses' => ClassroomStatus::cases(),
        ]);
    }

    public function store(StoreClassroomRequest $request): RedirectResponse
    {
        Gate::authorize('create', Classroom::class);

        $classroom = Classroom::query()->create($request->validated());

        return redirect()
            ->route('admin.classes.show', $classroom)
            ->with('success', 'Kelas berhasil dibuat.');
    }

    public function show(Classroom $classroom): View
    {
        Gate::authorize('view', $classroom);

        $classroom->load([
            'level',
            'tutor.user',
            'enrollments.student.user',
            'enrollments.student.level',
        ]);

        return view('admin.classes.show', [
            'classroom' => $classroom,
        ]);
    }

    public function edit(Classroom $classroom): View
    {
        Gate::authorize('update', $classroom);

        return view('admin.classes.edit', [
            'classroom' => $classroom,
            'levels' => Level::query()->active()->get(),
            'tutors' => Tutor::query()->active()->with('user')->get(),
            'statuses' => ClassroomStatus::cases(),
        ]);
    }

    public function update(UpdateClassroomRequest $request, Classroom $classroom): RedirectResponse
    {
        Gate::authorize('update', $classroom);

        $classroom->update($request->validated());

        return redirect()
            ->route('admin.classes.show', $classroom)
            ->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(Classroom $classroom): RedirectResponse
    {
        if (! Gate::allows('delete', $classroom)) {
            return back()->with('error', 'Kelas tidak dapat dihapus karena sudah memiliki data pendaftaran siswa.');
        }

        $classroom->delete();

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Kelas berhasil dihapus.');
    }
}
