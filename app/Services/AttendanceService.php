<?php

namespace App\Services;

use App\Enums\AttendanceStatus;
use App\Enums\ClassSessionStatus;
use App\Enums\EnrollmentStatus;
use App\Models\Attendance;
use App\Models\ClassSession;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AttendanceService
{
    public function bulkRecord(ClassSession $session, array $entries, User $actor): void
    {
        $enrolledIds = $session->classroom
            ->enrollments()
            ->where('status', EnrollmentStatus::Active->value)
            ->pluck('student_id')
            ->all();

        $enrolledLookup = array_flip($enrolledIds);

        foreach (array_keys($entries) as $studentId) {
            if (! isset($enrolledLookup[(int) $studentId])) {
                throw ValidationException::withMessages([
                    'attendances' => 'Terdapat siswa yang tidak terdaftar aktif di kelas sesi ini.',
                ]);
            }
        }

        DB::transaction(function () use ($session, $entries, $actor): void {
            $now = now();

            foreach ($entries as $studentId => $row) {
                Attendance::query()->updateOrCreate(
                    [
                        'class_session_id' => $session->id,
                        'student_id' => (int) $studentId,
                    ],
                    [
                        'status' => $row['status'],
                        'note' => isset($row['note']) && trim((string) $row['note']) !== '' ? trim((string) $row['note']) : null,
                        'recorded_by' => $actor->id,
                        'recorded_at' => $now,
                    ]
                );
            }

            if ($session->status === ClassSessionStatus::Scheduled) {
                $session->update(['status' => ClassSessionStatus::Completed->value]);
            }
        });
    }

    public function recap(array $filters = []): Collection
    {
        $enrollments = Enrollment::query()
            ->with(['student.user', 'student.level', 'classroom.level'])
            ->when($filters['class_id'] ?? null, fn ($q, $classId) => $q->where('class_id', $classId))
            ->when($filters['student_id'] ?? null, fn ($q, $studentId) => $q->where('student_id', $studentId))
            ->when($filters['level_id'] ?? null, fn ($q, $levelId) => $q->whereHas('classroom', fn ($cq) => $cq->where('level_id', $levelId)))
            ->when($filters['tutor_id'] ?? null, fn ($q, $tutorId) => $q->whereHas('classroom', fn ($cq) => $cq->where('tutor_id', $tutorId)))
            ->get();

        if ($enrollments->isEmpty()) {
            return collect();
        }

        $studentIds = $enrollments->pluck('student_id')->unique()->all();
        $classIds = $enrollments->pluck('class_id')->unique()->all();

        $attendances = Attendance::query()
            ->join('class_sessions', 'class_sessions.id', '=', 'attendances.class_session_id')
            ->whereIn('attendances.student_id', $studentIds)
            ->whereIn('class_sessions.class_id', $classIds)
            ->where('class_sessions.status', '!=', ClassSessionStatus::Cancelled->value)
            ->when($filters['start_date'] ?? null, fn ($q, string $date) => $q->whereDate('class_sessions.session_date', '>=', $date))
            ->when($filters['end_date'] ?? null, fn ($q, string $date) => $q->whereDate('class_sessions.session_date', '<=', $date))
            ->select('attendances.student_id', 'class_sessions.class_id', 'attendances.status')
            ->get()
            ->groupBy(fn ($row) => $row->class_id.'-'.$row->student_id);

        return $enrollments->map(function (Enrollment $enrollment) use ($attendances): array {
            $key = $enrollment->class_id.'-'.$enrollment->student_id;
            $records = $attendances->get($key, collect());

            $hadir = $records->where('status', AttendanceStatus::Hadir->value)->count();
            $izin = $records->where('status', AttendanceStatus::Izin->value)->count();
            $sakit = $records->where('status', AttendanceStatus::Sakit->value)->count();
            $alpa = $records->where('status', AttendanceStatus::Alpa->value)->count();
            $total = $records->count();

            return [
                'student' => $enrollment->student,
                'classroom' => $enrollment->classroom,
                'total' => $total,
                'hadir' => $hadir,
                'izin' => $izin,
                'sakit' => $sakit,
                'alpa' => $alpa,
                'percentage' => $total > 0 ? round(($hadir / $total) * 100, 1) : 0.0,
            ];
        })->sortBy([
            ['classroom.code', 'asc'],
            ['student.student_code', 'asc'],
        ])->values();
    }
}
