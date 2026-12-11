<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Weeding;

class WeedingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('manage-library');
    }

    public function create(User $user): bool
    {
        return $user->can('manage-library');
    }

    public function view(User $user, Weeding $weeding): bool
    {
        return $user->can('manage-library');
    }
}
