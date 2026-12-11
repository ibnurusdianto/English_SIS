<?php

namespace App\Policies;

use App\Models\Fine;
use App\Models\User;

class FinePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('manage-library');
    }

    public function view(User $user, Fine $fine): bool
    {
        if ($user->can('manage-library')) {
            return true;
        }

        return $fine->member?->user_id === $user->id;
    }

    public function pay(User $user, Fine $fine): bool
    {
        return $user->can('manage-library');
    }

    public function waive(User $user, Fine $fine): bool
    {
        return $user->can('manage-library');
    }
}
