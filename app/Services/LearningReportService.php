<?php

namespace App\Services;

use App\Enums\EnrollmentStatus;
use App\Enums\QuizAttemptStatus;
use App\Enums\SubmissionStatus;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Material;
use App\Models\MaterialProgress;
use App\Models\QuizAttempt;
use App\Models\Submission;
use Illuminate\Support\Collection;

class LearningReportService
{
    public function __construct(
        private readonly LearningContentService $contentService,
    ) {}

    public function performanceRows(array $filters = []): Collection
    {
        $courses = Course::query()
            ->with(['classroom.level'])
            ->when($filters['course_id'] ?? null, fn ($q, $id) => $q->where('id', $id))
            ->when($filters['class_id'] ?? null, fn ($q, $id) => $q->where('class_id', $id))
            ->when($filters['level_id'] ?? null, fn ($q, $id) => $q->whereHas('classroom', fn ($cq) => $cq->where('level_id', $id)))
            ->when($filters['tutor_id'] ?? null, fn ($q, $id) => $q->whereHas('classroom', fn ($cq) => $cq->where('tutor_id', $id)))
            ->get();

        if ($courses->isEmpty()) {
            return collect();
        }

        $rows = collect();

        foreach ($courses as $course) {
            $enrollments = Enrollment::query()
                ->with(['student.user', 'student.level'])
                ->where('class_id', $course->class_id)
                ->where('status', EnrollmentStatus::Active->value)
                ->when($filters['search'] ?? null, function ($q, string $search): void {
                    $q->whereHas('student', function ($sq) use ($search): void {
                        $sq->where('student_code', 'like', "%{$search}%")
                            ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
                    });
                })
                ->get();

            $materialIds = Material::query()
                ->whereHas('module', fn ($q) => $q->where('course_id', $course->id)->where('is_published', true))
                ->where('is_published', true)
                ->pluck('id');

            $studentIds = $enrollments->pluck('student_id')->all();

            $progressCounts = MaterialProgress::query()
                ->whereIn('student_id', $studentIds)
                ->whereIn('material_id', $materialIds)
                ->selectRaw('student_id, COUNT(*) as completed_count')
                ->groupBy('student_id')
                ->pluck('completed_count', 'student_id');

            $quizStats = QuizAttempt::query()
                ->whereIn('student_id', $studentIds)
                ->where('status', QuizAttemptStatus::Graded->value)
                ->whereHas('quiz', fn ($q) => $q->where('course_id', $course->id))
                ->selectRaw('student_id, AVG(percentage) as avg_pct, COUNT(*) as attempts_count')
                ->groupBy('student_id')
                ->get()
                ->keyBy('student_id');

            $submissions = Submission::query()
                ->with('assignment')
                ->whereIn('student_id', $studentIds)
                ->whereHas('assignment', fn ($q) => $q->where('course_id', $course->id))
                ->get()
                ->groupBy('student_id');

            $totalMaterials = $materialIds->count();

            foreach ($enrollments as $enrollment) {
                $sid = $enrollment->student_id;
                $completed = (int) ($progressCounts[$sid] ?? 0);
                $progressPct = $totalMaterials > 0 ? round(($completed / $totalMaterials) * 100, 1) : 0.0;

                $qStat = $quizStats->get($sid);
                $quizAvg = $qStat !== null ? round((float) $qStat->avg_pct, 1) : 0.0;
                $quizCount = $qStat !== null ? (int) $qStat->attempts_count : 0;

                $studentSubs = $submissions->get($sid, collect());
                $gradedSubs = $studentSubs->where('status', SubmissionStatus::Graded)->filter(fn ($s) => (float) $s->assignment->max_score > 0);
                $assignmentAvg = $gradedSubs->isNotEmpty()
                    ? round((float) $gradedSubs->avg(fn ($s) => ((float) $s->score / (float) $s->assignment->max_score) * 100), 1)
                    : 0.0;

                $rows->push([
                    'student' => $enrollment->student,
                    'course' => $course,
                    'classroom' => $course->classroom,
                    'completed_materials' => $completed,
                    'total_materials' => $totalMaterials,
                    'progress_percent' => $progressPct,
                    'quiz_avg' => $quizAvg,
                    'quiz_attempts' => $quizCount,
                    'assignment_avg' => $assignmentAvg,
                    'submissions_count' => $studentSubs->count(),
                    'total_activities' => $completed + $quizCount + $studentSubs->count(),
                ]);
            }
        }

        return $rows->sortBy([
            ['course.title', 'asc'],
            ['student.student_code', 'asc'],
        ])->values();
    }
}
