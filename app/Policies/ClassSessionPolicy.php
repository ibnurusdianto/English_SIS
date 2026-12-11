<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Classroom;
use App\Models\ClassSession;
use App\Models\User;

class ClassSessionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([RoleName::Admin->value, RoleName::Tutor->value]);
    }

    public function view(User $user, ClassSession $classSession): bool
    {
        if ($user->hasRole(RoleName::Admin->value)) {
            return true;
        }

        if ($user->hasRole(RoleName::Tutor->value)) {
            return $this->isAssignedTutor($user, $classSession);
        }

        if ($user->hasRole(RoleName::Siswa->value)) {
            $studentId = $user->student?->id;

            return $studentId !== null && $classSession->classroom->enrollments()->where('student_id', $studentId)->exists();
        }

        if ($user->hasRole(RoleName::OrangTua->value)) {
            $guardian = $user->guardian;

            return $guardian !== null && $classSession->classroom->students()
                ->whereHas('guardians', fn ($q) => $q->where('guardians.id', $guardian->id))
                ->exists();
        }

        return false;
    }

    public function createForClassroom(User $user, Classroom $classroom): bool
    {
        if ($user->hasRole(RoleName::Admin->value)) {
            return true;
        }

        return $user->hasRole(RoleName::Tutor->value)
            && $user->tutor !== null
            && $classroom->tutor_id === $user->tutor->id;
    }

    public function update(User $user, ClassSession $classSession): bool
    {
        if ($user->hasRole(RoleName::Admin->value)) {
            return true;
        }

        return $this->isAssignedTutor($user, $classSession);
    }

    public function recordAttendance(User $user, ClassSession $classSession): bool
    {
        if ($user->hasRole(RoleName::Admin->value)) {
            return true;
        }

        return $this->isAssignedTutor($user, $classSession);
    }

    public function delete(User $user, ClassSession $classSession): bool
    {
        return $user->hasRole(RoleName::Admin->value);
    }

    private function isAssignedTutor(User $user, ClassSession $classSession): bool
    {
        $tutorId = $user->tutor?->id;
        if ($tutorId === null) {
            return false;
        }

        return $classSession->tutor_id === $tutorId || $classSession->classroom->tutor_id === $tutorId;
    }
}
