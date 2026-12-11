<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\TutorAttendance;
use App\Models\User;

class TutorAttendancePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([
            RoleName::Admin->value,
            RoleName::Tutor->value,
        ]);
    }

    public function viewSelfie(User $user, TutorAttendance $attendance): bool
    {
        if ($user->hasRole(RoleName::Admin->value)) {
            return true;
        }

        return $user->hasRole(RoleName::Tutor->value) && $user->tutor?->id === $attendance->tutor_id;
    }

    public function manageManual(User $user): bool
    {
        return $user->hasRole(RoleName::Admin->value);
    }

    public function checkInSelfieGps(User $user): bool
    {
        return $user->hasRole(RoleName::Tutor->value) && $user->tutor !== null;
    }
}
