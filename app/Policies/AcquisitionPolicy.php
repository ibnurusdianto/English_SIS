<?php

namespace App\Policies;

use App\Models\Acquisition;
use App\Models\User;

class AcquisitionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('manage-library');
    }

    public function create(User $user): bool
    {
        return $user->can('view-library-catalog') || $user->can('manage-library');
    }

    public function transition(User $user, Acquisition $acquisition): bool
    {
        return $user->can('manage-library');
    }
}
