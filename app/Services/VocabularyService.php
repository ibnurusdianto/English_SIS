<?php

namespace App\Services;

use App\Models\Student;
use App\Models\VocabCard;
use App\Models\VocabProgress;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class VocabularyService
{
    public function dueCardsForStudent(Student $student, ?string $difficulty = null): Collection
    {
        $query = VocabCard::query()
            ->with('level')
            ->where(function ($q) use ($student): void {
                $q->whereNull('level_id')->orWhere('level_id', $student->level_id);
            })
            ->when($difficulty !== null && $difficulty !== '', fn ($q) => $q->where('difficulty', $difficulty))
            ->with(['progresses' => fn ($q) => $q->where('student_id', $student->id)]);

        return $query->get()->filter(function (VocabCard $card): bool {
            $progress = $card->progresses->first();

            return $progress === null || $progress->next_review_at->lte(now('Asia/Jakarta'));
        })->values();
    }

    public function recordReview(Student $student, VocabCard $card, int $quality): VocabProgress
    {
        $quality = max(1, min(5, $quality));

        return DB::transaction(function () use ($student, $card, $quality): VocabProgress {

            $progress = VocabProgress::query()->firstOrCreate(
                [
                    'student_id' => $student->id,
                    'vocab_card_id' => $card->id,
                ],
                [
                    'repetition' => 0,
                    'interval_days' => 1,
                    'ease_factor' => 2.50,
                    'next_review_at' => now('Asia/Jakarta'),
                ]
            );

            $rep = (int) $progress->repetition;
            $ef = (float) $progress->ease_factor;
            $interval = (int) $progress->interval_days;

            if ($quality < 3) {
                $rep = 0;
                $interval = 1;
            } else {
                $rep++;
                $interval = match ($rep) {
                    1 => 1,
                    2 => 6,
                    default => max(1, (int) round($interval * $ef)),
                };
            }

            $ef = max(1.30, $ef + (0.1 - (5 - $quality) * (0.08 + (5 - $quality) * 0.02)));

            $progress->update([
                'repetition' => $rep,
                'interval_days' => $interval,
                'ease_factor' => round($ef, 2),
                'last_quality' => $quality,
                'last_reviewed_at' => now('Asia/Jakarta'),
                'next_review_at' => now('Asia/Jakarta')->addDays($interval),
            ]);

            return $progress->fresh();
        });
    }
}
