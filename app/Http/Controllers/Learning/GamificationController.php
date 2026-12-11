<?php

namespace App\Http\Controllers\Learning;

use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Models\Level;
use App\Services\GamificationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class GamificationController extends Controller
{
    public function __construct(
        private readonly GamificationService $gamificationService,
    ) {}

    public function index(Request $request): View
    {

        $user = $request->user();

        if ($user->hasRole(RoleName::Siswa->value)) {
            $student = $user->student;
            abort_if($student === null, 403, 'Profil siswa tidak ditemukan.');
            $student->loadMissing(['user', 'level']);

            return view('learning.gamification.index', array_merge(
                $this->gamificationService->studentSummary($student),
                [
                    'student' => $student,
                    'isElementary' => $student->level?->code === 'SD',
                    'isManager' => false,
                ]
            ));
        }

        return view('learning.gamification.index', [
            'isManager' => true,
            'isElementary' => false,
            'topProfiles' => $this->gamificationService->leaderboard(),
        ]);
    }

    public function leaderboard(Request $request): View
    {

        $user = $request->user();

        if ($user->hasRole(RoleName::Siswa->value)) {
            $student = $user->student?->loadMissing('level');
            abort_if(
                $student !== null && $student->level?->code === 'SD',
                403,
                'Leaderboard tidak ditampilkan untuk siswa jenjang SD guna mendukung pembelajaran berbasis lencana pribadi.'
            );
        }

        $levelId = $request->filled('level_id') ? $request->integer('level_id') : null;
        $levels = Level::query()->active()->where('code', '!=', 'SD')->get();

        return view('learning.gamification.leaderboard', [
            'leaders' => $this->gamificationService->leaderboard($levelId),
            'levels' => $levels,
            'selectedLevelId' => $levelId,
            'currentStudentId' => $user->student?->id,
        ]);
    }
}
