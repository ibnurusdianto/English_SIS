<?php

namespace App\Services;

use App\Enums\EnglishSkill;
use App\Models\Classroom;
use App\Models\ReportCard;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ReportCardService
{
    public function __construct(
        private readonly AttendanceService $attendanceService,
        private readonly GradeService $gradeService,
        private readonly SkillScoreService $skillScoreService,
    ) {}

    public function generate(Student $student, ?Classroom $classroom, array $data, User $actor): ReportCard
    {
        $recap = $this->attendanceService->recap([
            'student_id' => $student->id,
            'class_id' => $classroom?->id,
        ]);

        $attendanceRate = $recap->isNotEmpty()
            ? round((float) $recap->avg('attendance_rate'), 2)
            : 0.0;

        $gradeStats = $this->gradeService->studentStatistics($student, $classroom?->id);
        $radar = $this->skillScoreService->radarDataForStudent($student);
        $scores = $radar['scores'] ?? [];

        return DB::transaction(function () use ($student, $classroom, $data, $actor, $attendanceRate, $gradeStats, $scores): ReportCard {
            $publish = ! empty($data['publish']);

            $reportCard = ReportCard::query()->create([
                'student_id' => $student->id,
                'classroom_id' => $classroom?->id,
                'period_label' => $data['period_label'],
                'academic_year' => $data['academic_year'],
                'attendance_rate' => $attendanceRate,
                'average_grade' => (float) ($gradeStats['summary']['average'] ?? 0),
                'listening_score' => (float) ($scores[EnglishSkill::Listening->value] ?? 0),
                'speaking_score' => (float) ($scores[EnglishSkill::Speaking->value] ?? 0),
                'reading_score' => (float) ($scores[EnglishSkill::Reading->value] ?? 0),
                'writing_score' => (float) ($scores[EnglishSkill::Writing->value] ?? 0),
                'tutor_comment' => $data['tutor_comment'] ?? null,
                'status' => $publish ? 'published' : 'draft',
                'published_at' => $publish ? now('Asia/Jakarta') : null,
                'created_by' => $actor->id,
            ]);

            activity()
                ->causedBy($actor)
                ->performedOn($reportCard)
                ->log("Membuat rapor {$reportCard->period_label} untuk {$student->student_code}");

            return $reportCard->fresh(['student.user', 'student.level', 'classroom.tutor.user']);
        });
    }

    public function publish(ReportCard $reportCard, User $actor): ReportCard
    {
        $reportCard->update([
            'status' => 'published',
            'published_at' => now('Asia/Jakarta'),
        ]);

        activity()
            ->causedBy($actor)
            ->performedOn($reportCard)
            ->log("Menerbitkan rapor ID {$reportCard->id}");

        return $reportCard->fresh();
    }
}
