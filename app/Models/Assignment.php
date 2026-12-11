<?php

namespace App\Models;

use App\Enums\EnglishSkill;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'module_id',
        'title',
        'instructions',
        'skill',
        'max_score',
        'due_at',
        'attachment_path',
        'attachment_name',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'skill' => EnglishSkill::class,
            'max_score' => 'decimal:2',
            'due_at' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, fn (Builder $q, string $search) => $q->where('title', 'like', "%{$search}%"))
            ->when($filters['course_id'] ?? null, fn (Builder $q, $courseId) => $q->where('course_id', $courseId))
            ->when($filters['skill'] ?? null, fn (Builder $q, string $skill) => $q->where('skill', $skill));
    }
}
