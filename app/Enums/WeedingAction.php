<?php

namespace App\Enums;

enum WeedingAction: string
{
    case Remove = 'hapus';
    case Donate = 'hibah';
    case Destroy = 'musnah';

    public function label(): string
    {
        return match ($this) {
            self::Remove => 'Hapus dari Katalog',
            self::Donate => 'Hibahkan',
            self::Destroy => 'Musnahkan',
        };
    }
}
