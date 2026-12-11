<?php

namespace App\Enums;

enum DeliveryMode: string
{
    case Offline = 'offline';
    case Online = 'online';

    public function label(): string
    {
        return match ($this) {
            self::Offline => 'Tatap Muka (Ruang)',
            self::Online => 'Online',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Offline => 'primary',
            self::Online => 'info',
        };
    }
}
