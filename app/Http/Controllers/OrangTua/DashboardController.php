<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use App\Support\FeatureFlag;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request, DashboardService $dashboardService): View
    {
        $guardian = $request->user()?->guardian;
        abort_if($guardian === null, 403, 'Profil orang tua belum tersedia.');

        $dueReminders = FeatureFlag::enabled('library_due_reminders')
            ? $request->user()->unreadNotifications()->latest()->limit(5)->get()
            : collect();

        return view('orangtua.dashboard', array_merge(
            $dashboardService->orangtuaMetrics($guardian),
            ['dueReminders' => $dueReminders],
        ));
    }
}
