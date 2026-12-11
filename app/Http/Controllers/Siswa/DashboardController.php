<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use App\Support\FeatureFlag;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request, DashboardService $dashboardService): View
    {
        $student = $request->user()?->student;
        abort_if($student === null, 403, 'Profil siswa belum tersedia.');

        $dueReminders = FeatureFlag::enabled('library_due_reminders')
            ? $request->user()->unreadNotifications()->latest()->limit(5)->get()
            : collect();

        return view('siswa.dashboard', array_merge(
            $dashboardService->siswaMetrics($student),
            ['dueReminders' => $dueReminders],
        ));
    }
}
