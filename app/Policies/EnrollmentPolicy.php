<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Enrollment;
use App\Models\User;

class EnrollmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(RoleName::Admin->value) && $user->can('manage-enrollments');
    }

    public function view(User $user, Enrollment $enrollment): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Enrollment $enrollment): bool
    {
        return $this->viewAny($user);
    }

    public function delete(User $user, Enrollment $enrollment): bool
    {
        return $this->viewAny($user);
    }
}
