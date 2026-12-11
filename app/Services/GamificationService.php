<?php

namespace App\Services;

use App\Enums\QuizAttemptStatus;
use App\Models\Badge;
use App\Models\GamificationProfile;
use App\Models\MaterialProgress;
use App\Models\PointTransaction;
use App\Models\QuizAttempt;
use App\Models\Student;
use App\Models\StudentBadge;
use App\Models\Submission;
use App\Models\VocabProgress;
use App\Models\WeeklyMission;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class GamificationService
{
    public function awardPoints(
        Student $student,
        int $points,
        string $sourceType,
        ?int $sourceId,
        string $description
    ): GamificationProfile {
        return DB::transaction(function () use ($student, $points, $sourceType, $sourceId, $description): GamificationProfile {

            $profile = GamificationProfile::query()->firstOrCreate(
                ['student_id' => $student->id],
                ['total_points' => 0, 'level_number' => 1, 'streak_days' => 0]
            );

            $alreadyRewarded = $sourceId !== null && PointTransaction::query()
                ->where('student_id', $student->id)
                ->where('source_type', $sourceType)
                ->where('source_id', $sourceId)
                ->exists();

            if ($alreadyRewarded) {
                return $profile;
            }

            $today = now('Asia/Jakarta')->toDateString();
            $yesterday = now('Asia/Jakarta')->subDay()->toDateString();
            $streak = $profile->streak_days;

            if ($profile->last_activity_date === null) {
                $streak = 1;
            } elseif ($profile->last_activity_date->toDateString() === $yesterday) {
                $streak++;
            } elseif ($profile->last_activity_date->toDateString() !== $today) {
                $streak = 1;
            }

            $newTotal = max(0, $profile->total_points + $points);
            $newLevel = max(1, (int) floor($newTotal / 100) + 1);

            $profile->update([
                'total_points' => $newTotal,
                'level_number' => $newLevel,
                'streak_days' => $streak,
                'last_activity_date' => $today,
            ]);

            PointTransaction::query()->create([
                'student_id' => $student->id,
                'source_type' => $sourceType,
                'source_id' => $sourceId,
                'points' => $points,
                'description' => $description,
            ]);

            $this->syncBadges($student, $newTotal);

            return $profile->fresh();
        });
    }

    public function syncBadges(Student $student, int $totalPoints): void
    {
        $badges = Badge::query()
            ->where('points_required', '<=', $totalPoints)
            ->get();

        foreach ($badges as $badge) {
            StudentBadge::query()->firstOrCreate(
                [
                    'student_id' => $student->id,
                    'badge_id' => $badge->id,
                ],
                [
                    'awarded_at' => now('Asia/Jakarta'),
                ]
            );
        }
    }

    public function studentSummary(Student $student): array
    {
        $profile = GamificationProfile::query()->firstOrCreate(
            ['student_id' => $student->id],
            ['total_points' => 0, 'level_number' => 1, 'streak_days' => 0]
        );

        $badges = StudentBadge::query()
            ->with('badge')
            ->where('student_id', $student->id)
            ->orderByDesc('awarded_at')
            ->get();

        $allBadges = Badge::query()->orderBy('points_required')->get();

        $weekStart = now('Asia/Jakarta')->startOfWeek();
        $weekCounts = [
            'materials_completed' => MaterialProgress::query()
                ->where('student_id', $student->id)
                ->where('completed_at', '>=', $weekStart)
                ->count(),
            'quizzes_completed' => QuizAttempt::query()
                ->where('student_id', $student->id)
                ->where('status', '!=', QuizAttemptStatus::InProgress->value)
                ->where('submitted_at', '>=', $weekStart)
                ->count(),
            'assignments_submitted' => Submission::query()
                ->where('student_id', $student->id)
                ->where('submitted_at', '>=', $weekStart)
                ->count(),
            'vocab_reviewed' => VocabProgress::query()
                ->where('student_id', $student->id)
                ->where('last_reviewed_at', '>=', $weekStart)
                ->count(),
        ];

        $missions = WeeklyMission::query()
            ->where('is_active', true)
            ->where(function ($q) use ($student): void {
                $q->whereNull('level_id')->orWhere('level_id', $student->level_id);
            })
            ->get()
            ->map(function (WeeklyMission $mission) use ($weekCounts): array {
                $current = $weekCounts[$mission->metric_key] ?? 0;
                $target = max(1, $mission->target_count);

                return [
                    'mission' => $mission,
                    'current' => min($target, $current),
                    'target' => $target,
                    'percent' => min(100, (int) round(($current / $target) * 100)),
                    'completed' => $current >= $target,
                ];
            });

        $recentTransactions = PointTransaction::query()
            ->where('student_id', $student->id)
            ->latest('id')
            ->limit(10)
            ->get();

        return [
            'profile' => $profile,
            'earnedBadges' => $badges,
            'allBadges' => $allBadges,
            'missions' => $missions,
            'recentTransactions' => $recentTransactions,
        ];
    }

    public function leaderboard(?int $levelId = null): Collection
    {
        return GamificationProfile::query()
            ->with(['student.user', 'student.level'])
            ->whereHas('student.level', fn ($q) => $q->where('code', '!=', 'SD'))
            ->when($levelId !== null, fn ($q) => $q->whereHas('student', fn ($sq) => $sq->where('level_id', $levelId)))
            ->orderByDesc('total_points')
            ->orderByDesc('level_number')
            ->limit(25)
            ->get();
    }
}
