<?php

namespace App\Enums;

enum FineStatus: string
{
    case Running = 'berjalan';
    case Unpaid = 'belum_bayar';
    case Paid = 'lunas';
    case Waived = 'dihapuskan';

    public function label(): string
    {
        return match ($this) {
            self::Running => 'Berjalan',
            self::Unpaid => 'Belum Bayar',
            self::Paid => 'Lunas',
            self::Waived => 'Dihapuskan',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Running => 'warning',
            self::Unpaid => 'danger',
            self::Paid => 'success',
            self::Waived => 'secondary',
        };
    }
}
