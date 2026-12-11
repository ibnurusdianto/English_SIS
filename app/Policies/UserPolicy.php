<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\User;

class UserPolicy
{
    public function viewAny(User $authUser): bool
    {
        return $authUser->hasRole(RoleName::Admin->value) && $authUser->can('manage-users');
    }

    public function view(User $authUser, User $model): bool
    {
        return $authUser->id === $model->id || $this->viewAny($authUser);
    }

    public function create(User $authUser): bool
    {
        return $this->viewAny($authUser);
    }

    public function update(User $authUser, User $model): bool
    {
        return $this->viewAny($authUser);
    }

    public function delete(User $authUser, User $model): bool
    {
        return $this->viewAny($authUser) && $authUser->id !== $model->id;
    }

    public function viewAvatar(User $authUser, User $target): bool
    {
        if ($authUser->id === $target->id || $authUser->hasRole(RoleName::Admin->value)) {
            return true;
        }

        if ($authUser->hasRole(RoleName::OrangTua->value) && $target->student !== null) {
            return $authUser->guardian?->students()->where('students.id', $target->student->id)->exists() ?? false;
        }

        return false;
    }
}
