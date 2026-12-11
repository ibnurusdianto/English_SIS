<?php

namespace App\Policies;

use App\Enums\EnrollmentStatus;
use App\Enums\RoleName;
use App\Models\Classroom;
use App\Models\Course;
use App\Models\User;

class CoursePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([
            RoleName::Admin->value,
            RoleName::Tutor->value,
            RoleName::Siswa->value,
        ]);
    }

    public function view(User $user, Course $course): bool
    {
        if ($user->hasRole(RoleName::Admin->value)) {
            return true;
        }

        if ($user->hasRole(RoleName::Tutor->value)) {
            return $user->tutor !== null && $course->classroom->tutor_id === $user->tutor->id;
        }

        if ($user->hasRole(RoleName::Siswa->value)) {
            $studentId = $user->student?->id;

            return $studentId !== null
                && $course->is_published
                && $course->classroom->enrollments()
                    ->where('student_id', $studentId)
                    ->where('status', EnrollmentStatus::Active->value)
                    ->exists();
        }

        if ($user->hasRole(RoleName::OrangTua->value)) {
            $guardian = $user->guardian;

            return $guardian !== null && $course->classroom->students()
                ->whereHas('guardians', fn ($q) => $q->where('guardians.id', $guardian->id))
                ->exists();
        }

        return false;
    }

    public function manageForClassroom(User $user, Classroom $classroom): bool
    {
        if ($user->hasRole(RoleName::Admin->value)) {
            return true;
        }

        return $user->hasRole(RoleName::Tutor->value)
            && $user->tutor !== null
            && $classroom->tutor_id === $user->tutor->id;
    }

    public function manage(User $user, Course $course): bool
    {
        return $this->manageForClassroom($user, $course->classroom);
    }
}
