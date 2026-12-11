<?php

namespace App\Services;

use App\Enums\EnrollmentStatus;
use App\Models\Course;
use App\Models\Material;
use App\Models\MaterialProgress;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class LearningAnalyticsService
{
    public function summary(?int $tutorId = null, ?int $courseId = null): array
    {
        $courseQuery = Course::query()
            ->when($tutorId !== null, fn ($q) => $q->whereHas('classroom', fn ($cq) => $cq->where('tutor_id', $tutorId)))
            ->when($courseId !== null, fn ($q) => $q->where('id', $courseId));

        $courseIds = $courseQuery->pluck('id');

        if ($courseIds->isEmpty()) {
            return [
                'totalActiveMinutes' => 0,
                'totalCompletedMaterials' => 0,
                'totalQuizAttempts' => 0,
                'topActiveStudents' => collect(),
                'hardestMaterials' => collect(),
                'highestErrorQuestions' => collect(),
            ];
        }

        $materialSeconds = (int) MaterialProgress::query()
            ->join('materials', 'materials.id', '=', 'material_progress.material_id')
            ->join('modules', 'modules.id', '=', 'materials.module_id')
            ->whereIn('modules.course_id', $courseIds)
            ->sum('material_progress.time_spent_seconds');

        $totalCompletedMaterials = MaterialProgress::query()
            ->join('materials', 'materials.id', '=', 'material_progress.material_id')
            ->join('modules', 'modules.id', '=', 'materials.module_id')
            ->whereIn('modules.course_id', $courseIds)
            ->count();

        $totalQuizAttempts = QuizAttempt::query()
            ->join('quizzes', 'quizzes.id', '=', 'quiz_attempts.quiz_id')
            ->whereIn('quizzes.course_id', $courseIds)
            ->whereNotNull('quiz_attempts.submitted_at')
            ->count();

        $quizSeconds = (int) QuizAttempt::query()
            ->join('quizzes', 'quizzes.id', '=', 'quiz_attempts.quiz_id')
            ->whereIn('quizzes.course_id', $courseIds)
            ->whereNotNull('quiz_attempts.submitted_at')
            ->select('quiz_attempts.started_at', 'quiz_attempts.submitted_at')
            ->get()
            ->sum(fn ($row) => max(60, $row->started_at?->diffInSeconds($row->submitted_at) ?? 0));

        $topActiveStudents = MaterialProgress::query()
            ->join('materials', 'materials.id', '=', 'material_progress.material_id')
            ->join('modules', 'modules.id', '=', 'materials.module_id')
            ->join('students', 'students.id', '=', 'material_progress.student_id')
            ->join('users', 'users.id', '=', 'students.user_id')
            ->whereIn('modules.course_id', $courseIds)
            ->select(
                'students.id',
                'students.student_code',
                'users.name as student_name',
                DB::raw('COUNT(material_progress.id) as materials_done'),
                DB::raw('SUM(material_progress.time_spent_seconds) as total_seconds')
            )
            ->groupBy('students.id', 'students.student_code', 'users.name')
            ->orderByDesc('materials_done')
            ->orderByDesc('total_seconds')
            ->limit(10)
            ->get();

        $hardestMaterials = $this->hardestMaterials($courseIds);
        $highestErrorQuestions = $this->highestErrorQuestions($courseIds);

        return [
            'totalActiveMinutes' => (int) round(($materialSeconds + $quizSeconds) / 60),
            'totalCompletedMaterials' => $totalCompletedMaterials,
            'totalQuizAttempts' => $totalQuizAttempts,
            'topActiveStudents' => $topActiveStudents,
            'hardestMaterials' => $hardestMaterials,
            'highestErrorQuestions' => $highestErrorQuestions,
        ];
    }

    private function hardestMaterials(Collection $courseIds): Collection
    {
        $enrolledPerCourse = DB::table('courses')
            ->join('enrollments', 'enrollments.class_id', '=', 'courses.class_id')
            ->whereIn('courses.id', $courseIds)
            ->where('enrollments.status', EnrollmentStatus::Active->value)
            ->select('courses.id as course_id', DB::raw('COUNT(enrollments.id) as student_count'))
            ->groupBy('courses.id')
            ->pluck('student_count', 'course_id');

        $materials = Material::query()
            ->with(['module.course'])
            ->withCount('progresses')
            ->whereHas('module', fn ($q) => $q->whereIn('course_id', $courseIds))
            ->where('is_published', true)
            ->get();

        return $materials->map(function (Material $material) use ($enrolledPerCourse): array {
            $courseId = $material->module->course_id;
            $enrolled = max(1, (int) ($enrolledPerCourse[$courseId] ?? 1));
            $completionRate = round(min(100, ($material->progresses_count / $enrolled) * 100), 1);

            return [
                'title' => $material->title,
                'course_title' => $material->module->course->title,
                'type' => $material->type->label(),
                'completed_count' => $material->progresses_count,
                'enrolled_count' => (int) ($enrolledPerCourse[$courseId] ?? 0),
                'completion_rate' => $completionRate,
            ];
        })->sortBy('completion_rate')->take(10)->values();
    }

    private function highestErrorQuestions(Collection $courseIds): Collection
    {
        return QuizAnswer::query()
            ->join('question_bank', 'question_bank.id', '=', 'quiz_answers.question_id')
            ->join('courses', 'courses.id', '=', 'question_bank.course_id')
            ->whereIn('question_bank.course_id', $courseIds)
            ->select(
                'question_bank.id',
                'question_bank.question_text',
                'question_bank.skill',
                'question_bank.difficulty',
                'courses.title as course_title',
                DB::raw('COUNT(quiz_answers.id) as total_answers'),
                DB::raw('SUM(CASE WHEN quiz_answers.is_correct = 0 THEN 1 ELSE 0 END) as wrong_answers')
            )
            ->groupBy(
                'question_bank.id',
                'question_bank.question_text',
                'question_bank.skill',
                'question_bank.difficulty',
                'courses.title'
            )
            ->orderByDesc('wrong_answers')
            ->limit(10)
            ->get()
            ->map(function ($row): array {
                $total = max(1, (int) $row->total_answers);
                $wrong = (int) $row->wrong_answers;

                return [
                    'question_text' => $row->question_text,
                    'skill' => strtoupper((string) $row->skill),
                    'difficulty' => ucfirst((string) $row->difficulty),
                    'course_title' => $row->course_title,
                    'total_answers' => (int) $row->total_answers,
                    'wrong_answers' => $wrong,
                    'error_rate' => round(($wrong / $total) * 100, 1),
                ];
            })
            ->sortByDesc('error_rate')
            ->values();
    }
}
