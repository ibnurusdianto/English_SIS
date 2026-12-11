<?php

namespace App\Enums;

enum BillType: string
{
    case Spp = 'spp';
    case Registration = 'registration';
    case Book = 'book';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Spp => 'SPP Bulanan',
            self::Registration => 'Pendaftaran',
            self::Book => 'Buku / Modul',
            self::Other => 'Lainnya',
        };
    }
}
