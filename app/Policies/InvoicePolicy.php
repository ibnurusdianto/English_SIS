<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(RoleName::Admin->value) && $user->can('manage-billing');
    }

    public function view(User $user, Invoice $invoice): bool
    {
        if ($this->viewAny($user)) {
            return true;
        }

        if ($user->hasRole(RoleName::Siswa->value)) {
            return $user->student !== null && $user->student->id === $invoice->student_id;
        }

        if ($user->hasRole(RoleName::OrangTua->value)) {
            return $user->guardian?->students()->where('students.id', $invoice->student_id)->exists() ?? false;
        }

        return false;
    }

    public function manage(User $user): bool
    {
        return $this->viewAny($user);
    }
}
