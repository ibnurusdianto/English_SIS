<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EnrollmentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreEnrollmentRequest;
use App\Http\Requests\Admin\UpdateEnrollmentRequest;
use App\Models\Classroom;
use App\Models\Enrollment;
use App\Models\Student;
use App\Services\EnrollmentService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class EnrollmentController extends Controller
{
    public function __construct(
        private readonly EnrollmentService $enrollmentService,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Enrollment::class);

        $filters = $request->only(['search', 'class_id', 'status']);

        $enrollments = Enrollment::query()
            ->with(['student.user', 'student.level', 'classroom.level'])
            ->filter($filters)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.enrollments.index', [
            'enrollments' => $enrollments,
            'classes' => Classroom::query()->active()->orderBy('name')->get(),
            'statuses' => EnrollmentStatus::cases(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Enrollment::class);

        return view('admin.enrollments.create', [
            'students' => Student::query()->active()->with(['user', 'level'])->orderBy('student_code')->get(),
            'classes' => Classroom::query()->active()->with('level')->withCount('activeEnrollments')->orderBy('name')->get(),
            'statuses' => EnrollmentStatus::cases(),
        ]);
    }

    public function store(StoreEnrollmentRequest $request): RedirectResponse
    {
        Gate::authorize('create', Enrollment::class);

        $data = $request->validated();
        $student = Student::query()->findOrFail($data['student_id']);
        $classroom = Classroom::query()->findOrFail($data['class_id']);

        $this->enrollmentService->enroll($student, $classroom, $data);

        return redirect()
            ->route('admin.enrollments.index')
            ->with('success', 'Siswa berhasil didaftarkan ke kelas.');
    }

    public function update(UpdateEnrollmentRequest $request, Enrollment $enrollment): RedirectResponse
    {
        Gate::authorize('update', $enrollment);

        $data = $request->validated();
        $this->enrollmentService->updateStatus($enrollment, $data['status'], $data['notes'] ?? null);

        return back()->with('success', 'Status pendaftaran berhasil diperbarui.');
    }

    public function destroy(Enrollment $enrollment): RedirectResponse
    {
        Gate::authorize('delete', $enrollment);

        $enrollment->delete();

        return back()->with('success', 'Data pendaftaran kelas berhasil dihapus.');
    }
}
