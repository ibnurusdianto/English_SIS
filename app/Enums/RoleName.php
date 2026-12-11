<?php

namespace App\Enums;

enum RoleName: string
{
    case Admin = 'admin';
    case Tutor = 'tutor';
    case Siswa = 'siswa';
    case OrangTua = 'orangtua';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::Tutor => 'Tutor',
            self::Siswa => 'Siswa',
            self::OrangTua => 'Orang Tua',
        };
    }

    public function dashboardRoute(): string
    {
        return match ($this) {
            self::Admin => 'admin.dashboard',
            self::Tutor => 'tutor.dashboard',
            self::Siswa => 'siswa.dashboard',
            self::OrangTua => 'orangtua.dashboard',
        };
    }
}
