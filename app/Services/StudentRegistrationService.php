<?php

namespace App\Services;

use App\Enums\GuardianRelationship;
use App\Enums\RoleName;
use App\Enums\StudentStatus;
use App\Models\Classroom;
use App\Models\Guardian;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StudentRegistrationService
{
    public function __construct(
        private readonly EnrollmentService $enrollmentService,
    ) {}

    public function register(array $data, ?UploadedFile $avatar = null): Student
    {
        return DB::transaction(function () use ($data, $avatar): Student {
            $avatarPath = $avatar?->store('avatars', 'local');

            $studentUser = User::query()->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'avatar_path' => $avatarPath,
                'is_active' => ($data['status'] ?? StudentStatus::Active->value) === StudentStatus::Active->value,
            ]);
            $studentUser->assignRole(RoleName::Siswa->value);

            $studentCode = ! empty($data['student_code'])
                ? $data['student_code']
                : $this->generateStudentCode();

            $student = Student::query()->create([
                'user_id' => $studentUser->id,
                'level_id' => $data['level_id'],
                'student_code' => $studentCode,
                'grade_label' => $data['grade_label'] ?? null,
                'school_name' => $data['school_name'] ?? null,
                'birth_date' => $data['birth_date'] ?? null,
                'status' => $data['status'] ?? StudentStatus::Active->value,
                'joined_at' => $data['joined_at'] ?? now()->toDateString(),
            ]);

            $guardian = $this->resolveGuardian($data);
            if ($guardian !== null) {
                $student->guardians()->sync([
                    $guardian->id => [
                        'relationship' => $data['relationship'] ?? GuardianRelationship::Wali->value,
                        'is_primary' => true,
                    ],
                ]);
            }

            if (! empty($data['class_id'])) {
                $classroom = Classroom::query()->findOrFail($data['class_id']);
                $this->enrollmentService->enroll($student, $classroom);
            }

            return $student->load(['user', 'level', 'guardians.user']);
        });
    }

    public function update(Student $student, array $data, ?UploadedFile $avatar = null): Student
    {
        return DB::transaction(function () use ($student, $data, $avatar): Student {
            $userAttributes = [
                'name' => $data['name'],
                'email' => $data['email'],
                'is_active' => ($data['status'] ?? $student->status->value) === StudentStatus::Active->value,
            ];

            if (! empty($data['password'])) {
                $userAttributes['password'] = $data['password'];
            }

            if ($avatar !== null) {
                if ($student->user->avatar_path !== null) {
                    Storage::disk('local')->delete($student->user->avatar_path);
                }

                $userAttributes['avatar_path'] = $avatar->store('avatars', 'local');
            }

            $student->user->update($userAttributes);

            $student->update([
                'level_id' => $data['level_id'],
                'student_code' => $data['student_code'],
                'grade_label' => $data['grade_label'] ?? null,
                'school_name' => $data['school_name'] ?? null,
                'birth_date' => $data['birth_date'] ?? null,
                'status' => $data['status'],
                'joined_at' => $data['joined_at'] ?? $student->joined_at,
            ]);

            if (! empty($data['guardian_id'])) {
                $student->guardians()->sync([
                    $data['guardian_id'] => [
                        'relationship' => $data['relationship'] ?? GuardianRelationship::Wali->value,
                        'is_primary' => true,
                    ],
                ]);
            }

            return $student->fresh(['user', 'level', 'guardians.user']);
        });
    }

    private function resolveGuardian(array $data): ?Guardian
    {
        $mode = $data['guardian_mode'] ?? 'none';

        if ($mode === 'existing' && ! empty($data['guardian_id'])) {
            return Guardian::query()->findOrFail($data['guardian_id']);
        }

        if ($mode === 'new' && ! empty($data['guardian_name']) && ! empty($data['guardian_email'])) {
            $guardianUser = User::query()->create([
                'name' => $data['guardian_name'],
                'email' => $data['guardian_email'],
                'password' => $data['guardian_password'],
                'is_active' => true,
            ]);
            $guardianUser->assignRole(RoleName::OrangTua->value);

            return Guardian::query()->create([
                'user_id' => $guardianUser->id,
                'phone' => $data['guardian_phone'] ?? null,
                'occupation' => $data['guardian_occupation'] ?? null,
            ]);
        }

        return null;
    }

    private function generateStudentCode(): string
    {
        $prefix = 'SIS-'.now()->format('Ym').'-';
        $nextNumber = Student::query()->count() + 1;

        do {
            $code = $prefix.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (Student::query()->where('student_code', $code)->exists());

        return $code;
    }
}
