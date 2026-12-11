<?php

namespace App\Services;

use App\Enums\ClassroomStatus;
use App\Enums\EnrollmentStatus;
use App\Models\Classroom;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EnrollmentService
{
    public function enroll(Student $student, Classroom $classroom, array $attributes = []): Enrollment
    {
        return DB::transaction(function () use ($student, $classroom, $attributes): Enrollment {

            $lockedClassroom = Classroom::query()->lockForUpdate()->findOrFail($classroom->id);

            if ($lockedClassroom->status !== ClassroomStatus::Active) {
                throw ValidationException::withMessages([
                    'class_id' => 'Kelas yang dipilih tidak aktif.',
                ]);
            }

            $existing = Enrollment::query()
                ->where('student_id', $student->id)
                ->where('class_id', $lockedClassroom->id)
                ->first();

            if ($existing !== null) {
                throw ValidationException::withMessages([
                    'student_id' => 'Siswa sudah terdaftar di kelas tersebut.',
                ]);
            }

            $status = $attributes['status'] ?? EnrollmentStatus::Active->value;

            if ($status === EnrollmentStatus::Active->value) {
                $activeCount = $lockedClassroom->activeEnrollments()->count();
                if ($activeCount >= $lockedClassroom->capacity) {
                    throw ValidationException::withMessages([
                        'class_id' => 'Kapasitas kelas sudah penuh.',
                    ]);
                }
            }

            return Enrollment::query()->create([
                'student_id' => $student->id,
                'class_id' => $lockedClassroom->id,
                'enrolled_at' => $attributes['enrolled_at'] ?? now()->toDateString(),
                'status' => $status,
                'notes' => $attributes['notes'] ?? null,
            ]);
        });
    }

    public function updateStatus(Enrollment $enrollment, string $status, ?string $notes = null): Enrollment
    {
        return DB::transaction(function () use ($enrollment, $status, $notes): Enrollment {
            if ($status === EnrollmentStatus::Active->value && $enrollment->status !== EnrollmentStatus::Active) {

                $lockedClassroom = Classroom::query()->lockForUpdate()->findOrFail($enrollment->class_id);

                if ($lockedClassroom->activeEnrollments()->count() >= $lockedClassroom->capacity) {
                    throw ValidationException::withMessages([
                        'status' => 'Kapasitas kelas sudah penuh sehingga status tidak dapat diaktifkan.',
                    ]);
                }
            }

            $enrollment->update([
                'status' => $status,
                'notes' => $notes,
            ]);

            return $enrollment->fresh();
        });
    }
}
