<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\DiscussionThread;
use App\Models\User;

class DiscussionThreadPolicy
{
    public function view(User $user, DiscussionThread $thread): bool
    {
        return $user->can('view', $thread->course);
    }

    public function createForCourse(User $user, Course $course): bool
    {
        return $user->can('view', $course);
    }

    public function moderate(User $user, DiscussionThread $thread): bool
    {
        return $user->can('manage', $thread->course);
    }

    public function delete(User $user, DiscussionThread $thread): bool
    {
        return $thread->user_id === $user->id || $user->can('manage', $thread->course);
    }
}
