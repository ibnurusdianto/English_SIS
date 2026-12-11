<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GamificationProfile extends Model
{
    protected $fillable = [
        'student_id',
        'total_points',
        'level_number',
        'streak_days',
        'last_activity_date',
    ];

    protected function casts(): array
    {
        return [
            'total_points' => 'integer',
            'level_number' => 'integer',
            'streak_days' => 'integer',
            'last_activity_date' => 'date',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
