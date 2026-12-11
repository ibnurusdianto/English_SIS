<?php

namespace App\Services;

use App\Enums\EnrollmentStatus;
use App\Models\Grade;
use App\Models\GradeComponent;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GradeService
{
    public function bulkRecord(GradeComponent $component, array $entries, User $actor): void
    {
        $enrolledIds = $component->classroom
            ->enrollments()
            ->where('status', EnrollmentStatus::Active->value)
            ->pluck('student_id')
            ->all();

        $enrolledLookup = array_flip($enrolledIds);
        $maxScore = (float) $component->max_score;

        foreach ($entries as $studentId => $row) {
            if (! isset($enrolledLookup[(int) $studentId])) {
                throw ValidationException::withMessages([
                    'grades' => 'Terdapat siswa yang tidak terdaftar aktif di kelas ini.',
                ]);
            }

            if ($row['score'] !== null && $row['score'] !== '') {
                $score = (float) $row['score'];
                if ($score < 0 || $score > $maxScore) {
                    throw ValidationException::withMessages([
                        "grades.{$studentId}.score" => "Nilai harus antara 0 sampai {$maxScore}.",
                    ]);
                }
            }
        }

        DB::transaction(function () use ($component, $entries, $actor): void {
            $now = now();

            foreach ($entries as $studentId => $row) {
                if ($row['score'] === null || $row['score'] === '') {
                    continue;
                }

                Grade::query()->updateOrCreate(
                    [
                        'grade_component_id' => $component->id,
                        'student_id' => (int) $studentId,
                    ],
                    [
                        'score' => (float) $row['score'],
                        'notes' => isset($row['notes']) && trim((string) $row['notes']) !== '' ? trim((string) $row['notes']) : null,
                        'graded_by' => $actor->id,
                        'graded_at' => $now,
                    ]
                );
            }
        });
    }

    public function studentStatistics(Student $student, ?int $classId = null): array
    {
        $grades = Grade::query()
            ->with(['component.classroom'])
            ->where('student_id', $student->id)
            ->when($classId !== null, fn ($q) => $q->whereHas('component', fn ($cq) => $cq->where('class_id', $classId)))
            ->join('grade_components', 'grade_components.id', '=', 'grades.grade_component_id')
            ->orderBy('grade_components.assessed_at')
            ->orderBy('grade_components.sort_order')
            ->orderBy('grades.id')
            ->select('grades.*')
            ->get();

        $normalized = $grades->map(function (Grade $grade): float {
            $max = (float) $grade->component->max_score;

            return $max > 0 ? round(((float) $grade->score / $max) * 100, 2) : 0.0;
        });

        return [
            'grades' => $grades,
            'count' => $grades->count(),
            'average' => $normalized->isNotEmpty() ? round((float) $normalized->avg(), 1) : 0.0,
            'min' => $normalized->isNotEmpty() ? round((float) $normalized->min(), 1) : 0.0,
            'max' => $normalized->isNotEmpty() ? round((float) $normalized->max(), 1) : 0.0,
            'trendLabels' => $grades->map(fn (Grade $g): string => $g->component->name)->values()->all(),
            'trendSeries' => [[
                'name' => 'Skor (%)',
                'data' => $normalized->values()->all(),
                'color' => '#0d6efd',
            ]],
        ];
    }
}
