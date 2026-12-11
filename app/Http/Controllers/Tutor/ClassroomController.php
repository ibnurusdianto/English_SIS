<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ClassroomController extends Controller
{
    public function index(Request $request): View
    {
        $tutor = $request->user()?->tutor;
        abort_if($tutor === null, 403, 'Profil tutor belum tersedia.');

        $filters = $request->only(['search', 'status']);

        $classes = $tutor->classes()
            ->with(['level'])
            ->withCount(['activeEnrollments'])
            ->filter($filters)
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('tutor.classes.index', [
            'classes' => $classes,
            'filters' => $filters,
        ]);
    }

    public function show(Classroom $classroom): View
    {
        Gate::authorize('view', $classroom);

        $classroom->load([
            'level',
            'enrollments' => fn ($q) => $q->with(['student.user', 'student.level'])->latest(),
        ]);

        return view('tutor.classes.show', [
            'classroom' => $classroom,
        ]);
    }
}
