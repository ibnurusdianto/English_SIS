<?php

namespace App\Enums;

enum EnglishSkill: string
{
    case Listening = 'listening';
    case Speaking = 'speaking';
    case Reading = 'reading';
    case Writing = 'writing';

    public function label(): string
    {
        return match ($this) {
            self::Listening => 'Listening',
            self::Speaking => 'Speaking',
            self::Reading => 'Reading',
            self::Writing => 'Writing',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Listening => 'success',
            self::Speaking => 'warning',
            self::Reading => 'primary',
            self::Writing => 'info',
        };
    }
}
