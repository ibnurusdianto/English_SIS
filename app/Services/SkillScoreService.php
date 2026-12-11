<?php

namespace App\Services;

use App\Enums\EnglishSkill;
use App\Enums\QuizAttemptStatus;
use App\Enums\SubmissionStatus;
use App\Models\Course;
use App\Models\QuizAnswer;
use App\Models\SkillScore;
use App\Models\Student;
use App\Models\Submission;
use Illuminate\Support\Facades\DB;

class SkillScoreService
{
    public function recalculateForStudent(Student $student, ?Course $course = null): void
    {
        DB::transaction(function () use ($student, $course): void {
            if ($course !== null) {
                $this->recalculateScope($student, $course->id);
            }

            $this->recalculateScope($student, null);
        });
    }

    public function radarDataForStudent(Student $student, ?int $courseId = null): array
    {
        $rows = SkillScore::query()
            ->where('student_id', $student->id)
            ->when(
                $courseId !== null,
                fn ($q) => $q->where('course_id', $courseId),
                fn ($q) => $q->whereNull('course_id')
            )
            ->get()
            ->keyBy(fn (SkillScore $item): string => $item->skill->value);

        $labels = [];
        $data = [];
        $scores = [];

        foreach (EnglishSkill::cases() as $skill) {
            $labels[] = $skill->label();
            $val = $rows->has($skill->value) ? (float) $rows->get($skill->value)->average_score : 0.0;
            $data[] = round($val, 1);
            $scores[$skill->value] = round($val, 1);
        }

        return [
            'labels' => $labels,
            'series' => [[
                'name' => 'Rata-rata Skor Skill (%)',
                'data' => $data,
                'color' => '#0d6efd',
                'backgroundColor' => 'rgba(13, 110, 253, 0.2)',
                'borderColor' => '#0d6efd',
            ]],
            'scores' => $scores,
        ];
    }

    private function recalculateScope(Student $student, ?int $courseId): void
    {
        $quizAnswers = QuizAnswer::query()
            ->with(['question', 'attempt.quiz.questions'])
            ->whereHas('attempt', function ($q) use ($student, $courseId): void {
                $q->where('student_id', $student->id)
                    ->where('status', QuizAttemptStatus::Graded->value)
                    ->when($courseId !== null, fn ($qq) => $qq->whereHas('quiz', fn ($cq) => $cq->where('course_id', $courseId)));
            })
            ->get();

        $submissions = Submission::query()
            ->with('assignment')
            ->where('student_id', $student->id)
            ->where('status', SubmissionStatus::Graded->value)
            ->whereNotNull('score')
            ->when($courseId !== null, fn ($q) => $q->whereHas('assignment', fn ($aq) => $aq->where('course_id', $courseId)))
            ->get();

        $buckets = [];
        foreach (EnglishSkill::cases() as $skill) {
            $buckets[$skill->value] = [];
        }

        foreach ($quizAnswers as $answer) {
            $skillKey = $answer->question->skill->value;
            $pivotQuestion = $answer->attempt->quiz->questions->firstWhere('id', $answer->question_id);
            $maxPoints = (float) ($pivotQuestion?->pivot?->points_override ?? $answer->question->points);

            if ($maxPoints > 0) {
                $buckets[$skillKey][] = ((float) $answer->points_earned / $maxPoints) * 100;
            }
        }

        foreach ($submissions as $submission) {
            $skillKey = $submission->assignment->skill->value;
            $maxScore = (float) $submission->assignment->max_score;

            if ($maxScore > 0) {
                $buckets[$skillKey][] = ((float) $submission->score / $maxScore) * 100;
            }
        }

        $now = now();
        foreach (EnglishSkill::cases() as $skill) {
            $values = $buckets[$skill->value];
            $count = count($values);
            $avg = $count > 0 ? round(array_sum($values) / $count, 2) : 0.0;

            SkillScore::query()->updateOrCreate(
                [
                    'student_id' => $student->id,
                    'course_id' => $courseId,
                    'skill' => $skill->value,
                ],
                [
                    'average_score' => $avg,
                    'assessments_count' => $count,
                    'calculated_at' => $now,
                ]
            );
        }
    }
}
