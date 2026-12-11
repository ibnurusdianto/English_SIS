<?php

namespace App\Enums;

enum SubmissionStatus: string
{
    case Submitted = 'submitted';
    case Graded = 'graded';

    public function label(): string
    {
        return match ($this) {
            self::Submitted => 'Menunggu Penilaian',
            self::Graded => 'Sudah Dinilai',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Submitted => 'warning',
            self::Graded => 'success',
        };
    }
}
