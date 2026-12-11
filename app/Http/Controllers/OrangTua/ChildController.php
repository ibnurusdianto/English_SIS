<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ChildController extends Controller
{
    public function index(Request $request): View
    {
        $guardian = $request->user()?->guardian;
        abort_if($guardian === null, 403, 'Profil orang tua belum tersedia.');

        $search = $request->string('search')->toString();

        $children = $guardian->students()
            ->with(['user', 'level', 'enrollments.classroom.tutor.user'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('student_code', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->paginate(10)
            ->withQueryString();

        return view('orangtua.children.index', [
            'children' => $children,
            'search' => $search,
        ]);
    }

    public function show(Student $student): View
    {
        Gate::authorize('view', $student);

        $student->load([
            'user',
            'level',
            'enrollments.classroom.level',
            'enrollments.classroom.tutor.user',
        ]);

        return view('orangtua.children.show', [
            'student' => $student,
        ]);
    }
}
