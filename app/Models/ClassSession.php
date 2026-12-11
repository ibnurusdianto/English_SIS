<?php

namespace App\Models;

use App\Enums\ClassSessionStatus;
use App\Enums\DeliveryMode;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClassSession extends Model
{
    use HasFactory;

    protected $table = 'class_sessions';

    protected $fillable = [
        'class_id',
        'schedule_id',
        'tutor_id',
        'meeting_number',
        'session_date',
        'start_time',
        'end_time',
        'delivery_mode',
        'room',
        'live_meeting_url',
        'topic',
        'notes',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'meeting_number' => 'integer',
            'session_date' => 'date',
            'delivery_mode' => DeliveryMode::class,
            'status' => ClassSessionStatus::class,
        ];
    }

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class, 'class_id');
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class, 'schedule_id');
    }

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(Tutor::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'class_session_id');
    }

    public function tutorAttendances(): HasMany
    {
        return $this->hasMany(TutorAttendance::class, 'class_session_id');
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function (Builder $q, string $search): void {
                $q->where(function (Builder $sub) use ($search): void {
                    $sub->where('topic', 'like', "%{$search}%")
                        ->orWhere('room', 'like', "%{$search}%")
                        ->orWhereHas('classroom', fn (Builder $cq) => $cq->where('name', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%"));
                });
            })
            ->when($filters['class_id'] ?? null, fn (Builder $q, $classId) => $q->where('class_id', $classId))
            ->when($filters['tutor_id'] ?? null, fn (Builder $q, $tutorId) => $q->where('tutor_id', $tutorId))
            ->when($filters['status'] ?? null, fn (Builder $q, string $status) => $q->where('status', $status))
            ->when($filters['start_date'] ?? null, fn (Builder $q, string $date) => $q->whereDate('session_date', '>=', $date))
            ->when($filters['end_date'] ?? null, fn (Builder $q, string $date) => $q->whereDate('session_date', '<=', $date));
    }
}
