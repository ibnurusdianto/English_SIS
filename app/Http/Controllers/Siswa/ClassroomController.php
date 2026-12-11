<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ClassroomController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user()?->student;
        abort_if($student === null, 403, 'Profil siswa belum tersedia.');

        $filters = $request->only(['search', 'status']);

        $enrollments = $student->enrollments()
            ->with(['classroom.level', 'classroom.tutor.user'])
            ->filter($filters)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('siswa.classes.index', [
            'enrollments' => $enrollments,
            'filters' => $filters,
        ]);
    }

    public function show(Classroom $classroom): View
    {
        Gate::authorize('view', $classroom);

        $classroom->load(['level', 'tutor.user']);

        return view('siswa.classes.show', [
            'classroom' => $classroom,
        ]);
    }
}
