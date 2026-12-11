<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Book;
use App\Models\User;

class BookPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([
            RoleName::Admin->value,
            RoleName::Tutor->value,
            RoleName::Siswa->value,
        ]);
    }

    public function view(User $user, Book $book): bool
    {
        return $this->viewAny($user);
    }

    public function manage(User $user): bool
    {
        return $user->hasRole(RoleName::Admin->value) && $user->can('manage-library');
    }
}
