<?php

namespace App\Enums;

enum AcquisitionStatus: string
{
    case Requested = 'diajukan';
    case Approved = 'disetujui';
    case Ordered = 'dipesan';
    case Received = 'diterima';
    case Rejected = 'ditolak';

    public function label(): string
    {
        return match ($this) {
            self::Requested => 'Diajukan',
            self::Approved => 'Disetujui',
            self::Ordered => 'Dipesan',
            self::Received => 'Diterima',
            self::Rejected => 'Ditolak',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Requested => 'secondary',
            self::Approved => 'info',
            self::Ordered => 'primary',
            self::Received => 'success',
            self::Rejected => 'danger',
        };
    }

    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Requested => [self::Approved, self::Rejected],
            self::Approved => [self::Ordered, self::Received, self::Rejected],
            self::Ordered => [self::Received, self::Rejected],
            self::Received, self::Rejected => [],
        };
    }
}
