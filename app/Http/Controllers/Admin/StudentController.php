<?php

namespace App\Http\Controllers\Admin;

use App\Enums\GuardianRelationship;
use App\Enums\StudentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStudentRequest;
use App\Http\Requests\Admin\UpdateStudentRequest;
use App\Models\Classroom;
use App\Models\Guardian;
use App\Models\Level;
use App\Models\Student;
use App\Services\StudentRegistrationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function __construct(
        private readonly StudentRegistrationService $registrationService,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Student::class);

        $filters = $request->only(['search', 'level_id', 'status']);

        $students = Student::query()
            ->with(['user', 'level', 'guardians.user'])
            ->withCount(['enrollments'])
            ->filter($filters)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.students.index', [
            'students' => $students,
            'levels' => Level::query()->active()->get(),
            'statuses' => StudentStatus::cases(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Student::class);

        return view('admin.students.create', [
            'levels' => Level::query()->active()->get(),
            'guardians' => Guardian::query()->with('user')->get(),
            'classes' => Classroom::query()->active()->with('level')->orderBy('name')->get(),
            'statuses' => StudentStatus::cases(),
            'relationships' => GuardianRelationship::cases(),
        ]);
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        Gate::authorize('create', Student::class);

        $student = $this->registrationService->register(
            $request->validated(),
            $request->file('avatar')
        );

        return redirect()
            ->route('admin.students.show', $student)
            ->with('success', 'Pendaftaran siswa berhasil. Akun siswa dan tautan orang tua telah dibuat.');
    }

    public function show(Student $student): View
    {
        Gate::authorize('view', $student);

        $student->load([
            'user',
            'level',
            'guardians.user',
            'enrollments.classroom.level',
            'enrollments.classroom.tutor.user',
        ]);

        return view('admin.students.show', [
            'student' => $student,
        ]);
    }

    public function edit(Student $student): View
    {
        Gate::authorize('update', $student);

        $student->load(['user', 'guardians']);

        return view('admin.students.edit', [
            'student' => $student,
            'levels' => Level::query()->active()->get(),
            'guardians' => Guardian::query()->with('user')->get(),
            'statuses' => StudentStatus::cases(),
            'relationships' => GuardianRelationship::cases(),
        ]);
    }

    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse
    {
        Gate::authorize('update', $student);

        $this->registrationService->update(
            $student,
            $request->validated(),
            $request->file('avatar')
        );

        return redirect()
            ->route('admin.students.show', $student)
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        Gate::authorize('delete', $student);

        DB::transaction(function () use ($student): void {
            $user = $student->user;
            if ($user->avatar_path !== null) {
                Storage::disk('local')->delete($user->avatar_path);
            }
            $student->delete();
            $user->delete();
        });

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}
