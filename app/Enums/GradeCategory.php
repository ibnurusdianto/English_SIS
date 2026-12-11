<?php

namespace App\Enums;

enum GradeCategory: string
{
    case Tugas = 'tugas';
    case Kuis = 'kuis';
    case Uts = 'uts';
    case Uas = 'uas';
    case Kustom = 'kustom';

    public function label(): string
    {
        return match ($this) {
            self::Tugas => 'Tugas',
            self::Kuis => 'Kuis',
            self::Uts => 'UTS',
            self::Uas => 'UAS',
            self::Kustom => 'Kustom',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Tugas => 'primary',
            self::Kuis => 'info',
            self::Uts => 'warning',
            self::Uas => 'danger',
            self::Kustom => 'secondary',
        };
    }
}
