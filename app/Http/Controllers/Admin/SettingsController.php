<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAttendanceSettingsRequest;
use App\Http\Requests\Admin\UpdateLibrarySettingsRequest;
use App\Services\LibrarySettingService;
use App\Services\TutorAttendanceService;
use App\Support\FeatureFlag;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class SettingsController extends Controller
{
    public function __construct(
        private readonly LibrarySettingService $librarySettings,
        private readonly TutorAttendanceService $tutorAttendanceService,
    ) {}

    public function features(): View
    {
        Gate::authorize('manage-settings');

        return view('admin.settings.features', [
            'features' => FeatureFlag::all(),
        ]);
    }

    public function library(): View
    {
        Gate::authorize('manage-settings');

        return view('admin.settings.library', [
            'settings' => $this->librarySettings->all(),
            'gpsSettings' => $this->tutorAttendanceService->gpsSettings(),
        ]);
    }

    public function updateLibrary(UpdateLibrarySettingsRequest $request): RedirectResponse
    {
        $this->librarySettings->update($request->normalizedData());

        return back()->with('success', 'Pengaturan perpustakaan berhasil diperbarui.');
    }

    public function updateAttendance(UpdateAttendanceSettingsRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['gps_require_within_radius'] = $request->boolean('gps_require_within_radius');
        $this->tutorAttendanceService->updateGpsSettings($data);

        return back()->with('success', 'Pengaturan radius GPS presensi tutor berhasil diperbarui.');
    }
}
