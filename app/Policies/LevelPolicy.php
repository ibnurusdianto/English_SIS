<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Level;
use App\Models\User;

class LevelPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(RoleName::Admin->value) && $user->can('manage-levels');
    }

    public function view(User $user, Level $level): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Level $level): bool
    {
        return $this->viewAny($user);
    }

    public function delete(User $user, Level $level): bool
    {
        return $this->viewAny($user) && ! $level->classes()->exists() && ! $level->students()->exists();
    }
}
