<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Tutor;
use App\Models\User;

class TutorPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(RoleName::Admin->value) && $user->can('manage-tutors');
    }

    public function view(User $user, Tutor $tutor): bool
    {
        return $this->viewAny($user) || $user->id === $tutor->user_id;
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Tutor $tutor): bool
    {
        return $this->viewAny($user);
    }

    public function delete(User $user, Tutor $tutor): bool
    {
        return $this->viewAny($user) && ! $tutor->classes()->exists();
    }
}
