<?php

namespace App\Policies;

use App\Models\GuestbookEntry;
use App\Models\User;

class GuestbookEntryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('manage-library');
    }

    public function create(?User $user): bool
    {
        return true;
    }

    public function view(User $user, GuestbookEntry $entry): bool
    {
        return $user->can('manage-library');
    }
}
