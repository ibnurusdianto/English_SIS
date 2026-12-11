<?php

namespace App\Enums;

enum AnnouncementScope: string
{
    case All = 'all';
    case Level = 'level';
    case ClassRoom = 'class';

    public function label(): string
    {
        return match ($this) {
            self::All => 'Semua Pengguna',
            self::Level => 'Per Jenjang',
            self::ClassRoom => 'Per Kelas',
        };
    }
}
