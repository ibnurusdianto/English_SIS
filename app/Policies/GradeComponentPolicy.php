<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Classroom;
use App\Models\GradeComponent;
use App\Models\User;

class GradeComponentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([RoleName::Admin->value, RoleName::Tutor->value]);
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

    public function manage(User $user, GradeComponent $component): bool
    {
        return $this->manageForClassroom($user, $component->classroom);
    }
}
