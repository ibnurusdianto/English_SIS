<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Member;
use App\Models\User;

class MemberPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(RoleName::Admin->value) && $user->can('manage-library');
    }

    public function view(User $user, Member $member): bool
    {
        return $this->viewAny($user) || $user->id === $member->user_id;
    }

    public function manage(User $user): bool
    {
        return $this->viewAny($user);
    }
}
