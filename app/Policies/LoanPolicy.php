<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Loan;
use App\Models\User;

class LoanPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(RoleName::Admin->value) && $user->can('manage-library');
    }

    public function view(User $user, Loan $loan): bool
    {
        return $this->viewAny($user) || $user->id === $loan->member->user_id;
    }

    public function manage(User $user): bool
    {
        return $this->viewAny($user);
    }
}
