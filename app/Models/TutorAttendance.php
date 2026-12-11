<?php

namespace App\Models;

use App\Enums\AttendanceStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TutorAttendance extends Model
{
    protected $fillable = [
        'tutor_id',
        'class_session_id',
        'attendance_date',
        'status',
        'mode',
        'check_in_at',
        'selfie_path',
        'latitude',
        'longitude',
        'distance_meters',
        'is_within_radius',
        'notes',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'attendance_date' => 'date',
            'status' => AttendanceStatus::class,
            'check_in_at' => 'datetime',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'distance_meters' => 'integer',
            'is_within_radius' => 'boolean',
        ];
    }

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(Tutor::class);
    }

    public function classSession(): BelongsTo
    {
        return $this->belongsTo(ClassSession::class, 'class_session_id');
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['tutor_id'] ?? null, fn (Builder $q, $id) => $q->where('tutor_id', $id))
            ->when($filters['mode'] ?? null, fn (Builder $q, string $mode) => $q->where('mode', $mode))
            ->when($filters['status'] ?? null, fn (Builder $q, string $status) => $q->where('status', $status))
            ->when($filters['start_date'] ?? null, fn (Builder $q, string $d) => $q->whereDate('attendance_date', '>=', $d))
            ->when($filters['end_date'] ?? null, fn (Builder $q, string $d) => $q->whereDate('attendance_date', '<=', $d));
    }
}
