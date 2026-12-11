<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreGuardianRequest;
use App\Http\Requests\Admin\UpdateGuardianRequest;
use App\Models\Guardian;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class GuardianController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Guardian::class);

        $filters = $request->only(['search']);

        $guardians = Guardian::query()
            ->with(['user'])
            ->withCount(['students'])
            ->filter($filters)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.guardians.index', [
            'guardians' => $guardians,
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Guardian::class);

        return view('admin.guardians.create');
    }

    public function store(StoreGuardianRequest $request): RedirectResponse
    {
        Gate::authorize('create', Guardian::class);

        $data = $request->validated();
        $isActive = $request->boolean('is_active', true);

        DB::transaction(function () use ($data, $isActive): void {
            $user = User::query()->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'is_active' => $isActive,
            ]);
            $user->assignRole(RoleName::OrangTua->value);

            Guardian::query()->create([
                'user_id' => $user->id,
                'phone' => $data['phone'] ?? null,
                'occupation' => $data['occupation'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.guardians.index')
            ->with('success', 'Data orang tua dan akun login berhasil dibuat.');
    }

    public function edit(Guardian $guardian): View
    {
        Gate::authorize('update', $guardian);

        return view('admin.guardians.edit', [
            'guardian' => $guardian->load(['user', 'students.user']),
        ]);
    }

    public function update(UpdateGuardianRequest $request, Guardian $guardian): RedirectResponse
    {
        Gate::authorize('update', $guardian);

        $data = $request->validated();
        $isActive = $request->boolean('is_active');

        DB::transaction(function () use ($guardian, $data, $isActive): void {
            $userAttributes = [
                'name' => $data['name'],
                'email' => $data['email'],
                'is_active' => $isActive,
            ];

            if (! empty($data['password'])) {
                $userAttributes['password'] = $data['password'];
            }

            $guardian->user->update($userAttributes);

            $guardian->update([
                'phone' => $data['phone'] ?? null,
                'occupation' => $data['occupation'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.guardians.index')
            ->with('success', 'Data orang tua berhasil diperbarui.');
    }

    public function destroy(Guardian $guardian): RedirectResponse
    {
        Gate::authorize('delete', $guardian);

        DB::transaction(function () use ($guardian): void {
            $user = $guardian->user;
            $guardian->delete();
            $user->delete();
        });

        return redirect()
            ->route('admin.guardians.index')
            ->with('success', 'Data orang tua berhasil dihapus.');
    }
}
