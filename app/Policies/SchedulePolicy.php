<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Schedule;
use App\Models\User;

class SchedulePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([
            RoleName::Admin->value,
            RoleName::Tutor->value,
            RoleName::Siswa->value,
            RoleName::OrangTua->value,
        ]);
    }

    public function view(User $user, Schedule $schedule): bool
    {
        if ($user->hasRole(RoleName::Admin->value)) {
            return true;
        }

        if ($user->hasRole(RoleName::Tutor->value)) {
            $tutorId = $user->tutor?->id;

            return $tutorId !== null && ($schedule->tutor_id === $tutorId || $schedule->classroom->tutor_id === $tutorId);
        }

        if ($user->hasRole(RoleName::Siswa->value)) {
            $studentId = $user->student?->id;

            return $studentId !== null && $schedule->classroom->enrollments()->where('student_id', $studentId)->exists();
        }

        if ($user->hasRole(RoleName::OrangTua->value)) {
            $guardian = $user->guardian;

            return $guardian !== null && $schedule->classroom->students()
                ->whereHas('guardians', fn ($q) => $q->where('guardians.id', $guardian->id))
                ->exists();
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(RoleName::Admin->value) && $user->can('manage-schedules');
    }

    public function update(User $user, Schedule $schedule): bool
    {
        return $this->create($user);
    }

    public function delete(User $user, Schedule $schedule): bool
    {
        return $this->create($user);
    }
}
