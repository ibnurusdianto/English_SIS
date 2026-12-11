<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Announcement;
use App\Models\User;

class AnnouncementPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([
            RoleName::Admin->value,
            RoleName::Tutor->value,
            RoleName::Siswa->value,
            RoleName::OrangTua->value,
        ]);
    }

    public function manage(User $user): bool
    {
        return $user->hasRole(RoleName::Admin->value);
    }

    public function update(User $user, Announcement $announcement): bool
    {
        return $user->hasRole(RoleName::Admin->value) || $announcement->created_by === $user->id;
    }

    public function delete(User $user, Announcement $announcement): bool
    {
        return $user->hasRole(RoleName::Admin->value);
    }
}
