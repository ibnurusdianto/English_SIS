<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\ReportCard;
use App\Models\User;

class ReportCardPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([
            RoleName::Admin->value,
            RoleName::Tutor->value,
        ]);
    }

    public function view(User $user, ReportCard $reportCard): bool
    {
        if ($user->hasRole(RoleName::Admin->value)) {
            return true;
        }

        if ($user->hasRole(RoleName::Tutor->value)) {
            $tutorId = $user->tutor?->id;

            return $tutorId !== null && (
                $reportCard->classroom?->tutor_id === $tutorId
                || $reportCard->student->classes()->where('classes.tutor_id', $tutorId)->exists()
            );
        }

        if ($reportCard->status !== 'published') {
            return false;
        }

        if ($user->hasRole(RoleName::Siswa->value)) {
            return $user->student?->id === $reportCard->student_id;
        }

        if ($user->hasRole(RoleName::OrangTua->value)) {
            return $user->guardian?->students()->where('students.id', $reportCard->student_id)->exists() ?? false;
        }

        return false;
    }

    public function manage(User $user, ReportCard $reportCard): bool
    {
        if ($user->hasRole(RoleName::Admin->value)) {
            return true;
        }

        if ($user->hasRole(RoleName::Tutor->value)) {
            $tutorId = $user->tutor?->id;

            return $tutorId !== null && $reportCard->classroom?->tutor_id === $tutorId;
        }

        return false;
    }
}
