<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Guardian;
use App\Models\User;

class GuardianPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(RoleName::Admin->value) && $user->can('manage-guardians');
    }

    public function view(User $user, Guardian $guardian): bool
    {
        return $this->viewAny($user) || $user->id === $guardian->user_id;
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Guardian $guardian): bool
    {
        return $this->viewAny($user);
    }

    public function delete(User $user, Guardian $guardian): bool
    {
        return $this->viewAny($user);
    }
}
