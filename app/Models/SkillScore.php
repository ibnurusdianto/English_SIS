<?php

namespace App\Models;

use App\Enums\EnglishSkill;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SkillScore extends Model
{
    protected $fillable = [
        'student_id',
        'course_id',
        'skill',
        'average_score',
        'assessments_count',
        'calculated_at',
    ];

    protected function casts(): array
    {
        return [
            'skill' => EnglishSkill::class,
            'average_score' => 'decimal:2',
            'assessments_count' => 'integer',
            'calculated_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
