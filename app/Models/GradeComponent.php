<?php

namespace App\Models;

use App\Enums\GradeCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GradeComponent extends Model
{
    use HasFactory;

    protected $fillable = [
        'class_id',
        'name',
        'category',
        'weight',
        'max_score',
        'assessed_at',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'category' => GradeCategory::class,
            'weight' => 'decimal:2',
            'max_score' => 'decimal:2',
            'assessed_at' => 'date',
            'sort_order' => 'integer',
        ];
    }

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class, 'class_id');
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class, 'grade_component_id');
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, fn (Builder $q, string $search) => $q->where('name', 'like', "%{$search}%"))
            ->when($filters['class_id'] ?? null, fn (Builder $q, $classId) => $q->where('class_id', $classId))
            ->when($filters['category'] ?? null, fn (Builder $q, string $cat) => $q->where('category', $cat));
    }
}
