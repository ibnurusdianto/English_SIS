<?php

namespace App\Enums;

enum BookStatus: string
{
    case Available = 'available';
    case Borrowed = 'borrowed';
    case Lost = 'lost';
    case Weeded = 'disusutkan';

    public function label(): string
    {
        return match ($this) {
            self::Available => 'Tersedia',
            self::Borrowed => 'Dipinjam',
            self::Lost => 'Hilang',
            self::Weeded => 'Disusutkan',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Available => 'success',
            self::Borrowed => 'warning',
            self::Lost => 'danger',
            self::Weeded => 'secondary',
        };
    }
}
