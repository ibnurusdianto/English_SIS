<?php

namespace App\Enums;

enum WeedingReason: string
{
    case Damaged = 'rusak';
    case Lost = 'hilang';
    case Outdated = 'usang';
    case Duplicate = 'duplikat';
    case Irrelevant = 'tidak_relevan';

    public function label(): string
    {
        return match ($this) {
            self::Damaged => 'Rusak Berat',
            self::Lost => 'Hilang',
            self::Outdated => 'Usang / Edisi Lama',
            self::Duplicate => 'Duplikat Berlebih',
            self::Irrelevant => 'Tidak Relevan',
        };
    }
}
