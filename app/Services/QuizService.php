<?php

namespace App\Services;

use App\Enums\QuestionType;
use App\Enums\QuizAttemptStatus;
use App\Models\QuestionBank;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\Student;
use App\Support\FeatureFlag;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class QuizService
{
    public function __construct(
        private readonly SkillScoreService $skillScoreService,
        private readonly GamificationService $gamificationService,
    ) {}

    public function startAttempt(Quiz $quiz, Student $student): QuizAttempt
    {
        if (! $quiz->is_published) {
            throw ValidationException::withMessages([
                'quiz' => 'Kuis belum dipublikasikan.',
            ]);
        }

        if ($quiz->available_from !== null && now()->lessThan($quiz->available_from)) {
            throw ValidationException::withMessages([
                'quiz' => 'Kuis belum dibuka.',
            ]);
        }

        if ($quiz->available_until !== null && now()->greaterThan($quiz->available_until)) {
            throw ValidationException::withMessages([
                'quiz' => 'Batas waktu kuis sudah berakhir.',
            ]);
        }

        $activeAttempt = QuizAttempt::query()
            ->where('quiz_id', $quiz->id)
            ->where('student_id', $student->id)
            ->where('status', QuizAttemptStatus::InProgress->value)
            ->latest('id')
            ->first();

        if ($activeAttempt !== null) {
            if (! $activeAttempt->isExpired()) {
                return $activeAttempt;
            }

            $this->submitAttempt($activeAttempt, []);
        }

        $completedCount = QuizAttempt::query()
            ->where('quiz_id', $quiz->id)
            ->where('student_id', $student->id)
            ->count();

        if ($completedCount >= $quiz->max_attempts) {
            throw ValidationException::withMessages([
                'quiz' => "Batas percobaan maksimal ({$quiz->max_attempts}x) sudah tercapai.",
            ]);
        }

        return QuizAttempt::query()->create([
            'quiz_id' => $quiz->id,
            'student_id' => $student->id,
            'attempt_number' => $completedCount + 1,
            'started_at' => now(),
            'expires_at' => now()->addMinutes($quiz->duration_minutes),
            'status' => QuizAttemptStatus::InProgress->value,
        ]);
    }

    public function submitAttempt(QuizAttempt $attempt, array $answers): QuizAttempt
    {
        if ($attempt->status !== QuizAttemptStatus::InProgress) {
            return $attempt;
        }

        $gradedAttempt = DB::transaction(function () use ($attempt, $answers): QuizAttempt {
            $quiz = $attempt->quiz()->with(['questions', 'course'])->firstOrFail();

            $totalScore = 0.0;
            $maxScore = 0.0;

            foreach ($quiz->questions as $question) {
                $questionPoints = (float) ($question->pivot->points_override ?? $question->points);
                $maxScore += $questionPoints;

                $rawAnswer = $answers[$question->id] ?? $answers[(string) $question->id] ?? null;
                $answerText = $rawAnswer !== null ? trim((string) $rawAnswer) : null;
                $isCorrect = $this->evaluateAnswer($question, $answerText);
                $pointsEarned = $isCorrect ? $questionPoints : 0.0;
                $totalScore += $pointsEarned;

                QuizAnswer::query()->updateOrCreate(
                    [
                        'attempt_id' => $attempt->id,
                        'question_id' => $question->id,
                    ],
                    [
                        'answer_text' => $answerText,
                        'is_correct' => $isCorrect,
                        'points_earned' => $pointsEarned,
                    ]
                );
            }

            $percentage = $maxScore > 0 ? round(($totalScore / $maxScore) * 100, 2) : 0.0;

            $attempt->update([
                'submitted_at' => now(),
                'score' => $totalScore,
                'max_score' => $maxScore,
                'percentage' => $percentage,
                'status' => QuizAttemptStatus::Graded->value,
            ]);

            return $attempt->fresh(['quiz.course', 'student', 'answers.question']);
        });

        $this->skillScoreService->recalculateForStudent($gradedAttempt->student, $gradedAttempt->quiz->course);

        if (FeatureFlag::enabled('gamification')) {
            $points = ((float) $gradedAttempt->percentage >= 80.0) ? 50 : 30;
            $this->gamificationService->awardPoints(
                $gradedAttempt->student,
                $points,
                'quiz_attempt',
                $gradedAttempt->id,
                "Menyelesaikan kuis: {$gradedAttempt->quiz->title}"
            );
        }

        return $gradedAttempt;
    }

    private function evaluateAnswer(QuestionBank $question, ?string $givenAnswer): bool
    {
        if ($givenAnswer === null || $givenAnswer === '') {
            return false;
        }

        $normalizedGiven = mb_strtolower(trim($givenAnswer));
        $accepted = array_map(
            fn (string $item): string => mb_strtolower(trim($item)),
            explode('|', (string) $question->correct_answer)
        );

        if ($question->question_type === QuestionType::TrueFalse) {
            $normalizedGiven = match ($normalizedGiven) {
                '1', 'benar', 'true' => 'true',
                '0', 'salah', 'false' => 'false',
                default => $normalizedGiven,
            };
        }

        return in_array($normalizedGiven, $accepted, true);
    }
}
