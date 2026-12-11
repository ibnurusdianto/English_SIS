<?php

namespace App\Enums;

enum QuizAttemptStatus: string
{
    case InProgress = 'in_progress';
    case Submitted = 'submitted';
    case Graded = 'graded';

    public function label(): string
    {
        return match ($this) {
            self::InProgress => 'Sedang Dikerjakan',
            self::Submitted => 'Dikumpulkan',
            self::Graded => 'Dinilai',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::InProgress => 'warning',
            self::Submitted => 'info',
            self::Graded => 'success',
        };
    }
}
