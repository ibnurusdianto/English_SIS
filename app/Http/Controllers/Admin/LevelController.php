<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreLevelRequest;
use App\Http\Requests\Admin\UpdateLevelRequest;
use App\Models\Level;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class LevelController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Level::class);

        $filters = $request->only(['search', 'is_active']);

        $levels = Level::query()
            ->withCount(['classes', 'students'])
            ->filter($filters)
            ->orderBy('sort_order')
            ->paginate(15)
            ->withQueryString();

        return view('admin.levels.index', [
            'levels' => $levels,
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Level::class);

        return view('admin.levels.create');
    }

    public function store(StoreLevelRequest $request): RedirectResponse
    {
        Gate::authorize('create', Level::class);

        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        Level::query()->create($data);

        return redirect()
            ->route('admin.levels.index')
            ->with('success', 'Jenjang berhasil ditambahkan.');
    }

    public function edit(Level $level): View
    {
        Gate::authorize('update', $level);

        return view('admin.levels.edit', [
            'level' => $level,
        ]);
    }

    public function update(UpdateLevelRequest $request, Level $level): RedirectResponse
    {
        Gate::authorize('update', $level);

        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $level->update($data);

        return redirect()
            ->route('admin.levels.index')
            ->with('success', 'Jenjang berhasil diperbarui.');
    }

    public function destroy(Level $level): RedirectResponse
    {
        if (! Gate::allows('delete', $level)) {
            return back()->with('error', 'Jenjang tidak dapat dihapus karena masih memiliki kelas atau siswa.');
        }

        $level->delete();

        return redirect()
            ->route('admin.levels.index')
            ->with('success', 'Jenjang berhasil dihapus.');
    }
}
