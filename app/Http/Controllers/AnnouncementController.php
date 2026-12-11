<?php

namespace App\Http\Controllers;

use App\Enums\AnnouncementScope;
use App\Http\Requests\Announcement\StoreAnnouncementRequest;
use App\Models\Announcement;
use App\Models\Classroom;
use App\Models\Level;
use App\Services\AnnouncementService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AnnouncementController extends Controller
{
    public function __construct(
        private readonly AnnouncementService $announcementService,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Announcement::class);

        $user = $request->user();
        $filters = $request->only(['search']);

        return view('announcements.index', [
            'announcements' => $this->announcementService->visibleForUser($user, $filters),
            'canManage' => $user->can('manage', Announcement::class),
            'scopes' => AnnouncementScope::cases(),
            'levels' => Level::query()->active()->get(),
            'classes' => Classroom::query()->active()->with('level')->orderBy('name')->get(),
            'filters' => $filters,
        ]);
    }

    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {

        $actor = $request->user();
        $this->announcementService->create($request->validated(), $actor);

        return back()->with('success', 'Pengumuman berhasil diterbitkan.');
    }

    public function togglePin(Announcement $announcement): RedirectResponse
    {
        Gate::authorize('manage', Announcement::class);
        $announcement->update(['is_pinned' => ! $announcement->is_pinned]);

        return back()->with('success', $announcement->is_pinned ? 'Pengumuman disematkan.' : 'Semat dilepas.');
    }

    public function markRead(Request $request, Announcement $announcement): RedirectResponse
    {

        $user = $request->user();
        $this->announcementService->markRead($announcement, $user);

        return back()->with('success', 'Pengumuman ditandai sudah dibaca.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        Gate::authorize('delete', $announcement);
        $announcement->delete();

        return back()->with('success', 'Pengumuman berhasil dihapus.');
    }
}
