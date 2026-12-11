<?php

namespace App\Enums;

enum LoanStatus: string
{
    case Borrowed = 'borrowed';
    case Returned = 'returned';
    case Overdue = 'overdue';
    case Lost = 'lost';

    public function label(): string
    {
        return match ($this) {
            self::Borrowed => 'Dipinjam',
            self::Returned => 'Dikembalikan',
            self::Overdue => 'Terlambat',
            self::Lost => 'Hilang',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Borrowed => 'primary',
            self::Returned => 'success',
            self::Overdue => 'warning',
            self::Lost => 'danger',
        };
    }
}
