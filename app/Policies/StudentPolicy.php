<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Student;
use App\Models\User;

class StudentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(RoleName::Admin->value) && $user->can('manage-students');
    }

    public function view(User $user, Student $student): bool
    {
        if ($this->viewAny($user)) {
            return true;
        }

        if ($user->hasRole(RoleName::Siswa->value)) {
            return $user->id === $student->user_id;
        }

        if ($user->hasRole(RoleName::OrangTua->value)) {
            return $user->guardian?->students()->where('students.id', $student->id)->exists() ?? false;
        }

        if ($user->hasRole(RoleName::Tutor->value)) {
            $tutorId = $user->tutor?->id;

            return $tutorId !== null && $student->classes()->where('classes.tutor_id', $tutorId)->exists();
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Student $student): bool
    {
        return $this->viewAny($user);
    }

    public function delete(User $user, Student $student): bool
    {
        return $this->viewAny($user);
    }
}
