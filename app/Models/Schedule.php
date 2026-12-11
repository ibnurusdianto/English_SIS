<?php

namespace App\Models;

use App\Enums\DayOfWeek;
use App\Enums\DeliveryMode;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'class_id',
        'tutor_id',
        'day_of_week',
        'start_time',
        'end_time',
        'delivery_mode',
        'room',
        'meeting_count',
        'notes',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'day_of_week' => DayOfWeek::class,
            'delivery_mode' => DeliveryMode::class,
            'meeting_count' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class, 'class_id');
    }

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(Tutor::class);
    }

    public function classSessions(): HasMany
    {
        return $this->hasMany(ClassSession::class, 'schedule_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function (Builder $q, string $search): void {
                $q->where(function (Builder $sub) use ($search): void {
                    $sub->where('room', 'like', "%{$search}%")
                        ->orWhere('notes', 'like', "%{$search}%")
                        ->orWhereHas('classroom', fn (Builder $cq) => $cq->where('name', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%"));
                });
            })
            ->when($filters['class_id'] ?? null, fn (Builder $q, $classId) => $q->where('class_id', $classId))
            ->when($filters['tutor_id'] ?? null, fn (Builder $q, $tutorId) => $q->where('tutor_id', $tutorId))
            ->when($filters['day_of_week'] ?? null, fn (Builder $q, $day) => $q->where('day_of_week', (int) $day))
            ->when($filters['delivery_mode'] ?? null, fn (Builder $q, string $mode) => $q->where('delivery_mode', $mode));
    }
}
