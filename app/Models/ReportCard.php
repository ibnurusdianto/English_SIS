<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportCard extends Model
{
    protected $fillable = [
        'student_id',
        'classroom_id',
        'period_label',
        'academic_year',
        'attendance_rate',
        'average_grade',
        'listening_score',
        'speaking_score',
        'reading_score',
        'writing_score',
        'tutor_comment',
        'status',
        'published_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'attendance_rate' => 'decimal:2',
            'average_grade' => 'decimal:2',
            'listening_score' => 'decimal:2',
            'speaking_score' => 'decimal:2',
            'reading_score' => 'decimal:2',
            'writing_score' => 'decimal:2',
            'published_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class, 'classroom_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function (Builder $q, string $search): void {
                $q->where(function (Builder $sub) use ($search): void {
                    $sub->where('period_label', 'like', "%{$search}%")
                        ->orWhere('academic_year', 'like', "%{$search}%")
                        ->orWhereHas('student.user', fn (Builder $u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($filters['student_id'] ?? null, fn (Builder $q, $id) => $q->where('student_id', $id))
            ->when($filters['classroom_id'] ?? null, fn (Builder $q, $id) => $q->where('classroom_id', $id))
            ->when($filters['status'] ?? null, fn (Builder $q, string $status) => $q->where('status', $status));
    }
}
