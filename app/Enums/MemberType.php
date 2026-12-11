<?php

namespace App\Enums;

enum MemberType: string
{
    case Siswa = 'siswa';
    case Tutor = 'tutor';

    public function label(): string
    {
        return match ($this) {
            self::Siswa => 'Siswa',
            self::Tutor => 'Tutor',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Siswa => 'primary',
            self::Tutor => 'info',
        };
    }
}
