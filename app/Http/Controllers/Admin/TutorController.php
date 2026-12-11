<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTutorRequest;
use App\Http\Requests\Admin\UpdateTutorRequest;
use App\Models\Tutor;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class TutorController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Tutor::class);

        $filters = $request->only(['search', 'is_active']);

        $tutors = Tutor::query()
            ->with(['user'])
            ->withCount(['classes'])
            ->filter($filters)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.tutors.index', [
            'tutors' => $tutors,
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Tutor::class);

        return view('admin.tutors.create');
    }

    public function store(StoreTutorRequest $request): RedirectResponse
    {
        Gate::authorize('create', Tutor::class);

        $data = $request->validated();
        $isActive = $request->boolean('is_active', true);

        DB::transaction(function () use ($data, $isActive): void {
            $user = User::query()->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'is_active' => $isActive,
            ]);
            $user->assignRole(RoleName::Tutor->value);

            Tutor::query()->create([
                'user_id' => $user->id,
                'employee_code' => $data['employee_code'],
                'phone' => $data['phone'] ?? null,
                'specialization' => $data['specialization'] ?? null,
                'bio' => $data['bio'] ?? null,
                'is_active' => $isActive,
            ]);
        });

        return redirect()
            ->route('admin.tutors.index')
            ->with('success', 'Data tutor dan akun login berhasil dibuat.');
    }

    public function edit(Tutor $tutor): View
    {
        Gate::authorize('update', $tutor);

        return view('admin.tutors.edit', [
            'tutor' => $tutor->load('user'),
        ]);
    }

    public function update(UpdateTutorRequest $request, Tutor $tutor): RedirectResponse
    {
        Gate::authorize('update', $tutor);

        $data = $request->validated();
        $isActive = $request->boolean('is_active');

        DB::transaction(function () use ($tutor, $data, $isActive): void {
            $userAttributes = [
                'name' => $data['name'],
                'email' => $data['email'],
                'is_active' => $isActive,
            ];

            if (! empty($data['password'])) {
                $userAttributes['password'] = $data['password'];
            }

            $tutor->user->update($userAttributes);

            $tutor->update([
                'employee_code' => $data['employee_code'],
                'phone' => $data['phone'] ?? null,
                'specialization' => $data['specialization'] ?? null,
                'bio' => $data['bio'] ?? null,
                'is_active' => $isActive,
            ]);
        });

        return redirect()
            ->route('admin.tutors.index')
            ->with('success', 'Data tutor berhasil diperbarui.');
    }

    public function destroy(Tutor $tutor): RedirectResponse
    {
        if (! Gate::allows('delete', $tutor)) {
            return back()->with('error', 'Tutor tidak dapat dihapus karena masih mengampu kelas.');
        }

        DB::transaction(function () use ($tutor): void {
            $user = $tutor->user;
            $tutor->delete();
            $user->delete();
        });

        return redirect()
            ->route('admin.tutors.index')
            ->with('success', 'Data tutor berhasil dihapus.');
    }
}
