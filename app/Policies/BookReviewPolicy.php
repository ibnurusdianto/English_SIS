<?php

namespace App\Policies;

use App\Models\BookReview;
use App\Models\User;

class BookReviewPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('manage-library');
    }

    public function create(User $user): bool
    {
        return $user->can('view-library-catalog') || $user->can('manage-library');
    }

    public function moderate(User $user, BookReview $review): bool
    {
        return $user->can('manage-library');
    }
}
