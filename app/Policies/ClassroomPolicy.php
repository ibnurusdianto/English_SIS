<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Classroom;
use App\Models\User;

class ClassroomPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(RoleName::Admin->value) && $user->can('manage-classes');
    }

    public function view(User $user, Classroom $classroom): bool
    {
        if ($this->viewAny($user)) {
            return true;
        }

        if ($user->hasRole(RoleName::Tutor->value)) {
            return $user->tutor !== null && $classroom->tutor_id === $user->tutor->id;
        }

        if ($user->hasRole(RoleName::Siswa->value)) {
            $studentId = $user->student?->id;

            return $studentId !== null && $classroom->enrollments()->where('student_id', $studentId)->exists();
        }

        if ($user->hasRole(RoleName::OrangTua->value)) {
            $guardian = $user->guardian;

            return $guardian !== null && $classroom->students()
                ->whereHas('guardians', fn ($q) => $q->where('guardians.id', $guardian->id))
                ->exists();
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Classroom $classroom): bool
    {
        return $this->viewAny($user);
    }

    public function delete(User $user, Classroom $classroom): bool
    {
        return $this->viewAny($user) && ! $classroom->enrollments()->exists();
    }
}
