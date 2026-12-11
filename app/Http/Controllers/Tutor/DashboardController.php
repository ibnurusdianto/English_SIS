<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request, DashboardService $dashboardService): View
    {
        $tutor = $request->user()?->tutor;
        abort_if($tutor === null, 403, 'Profil tutor belum tersedia.');

        return view('tutor.dashboard', $dashboardService->tutorMetrics($tutor));
    }
}
