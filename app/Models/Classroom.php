<?php

namespace App\Models;

use App\Enums\ClassroomStatus;
use App\Enums\EnrollmentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Classroom extends Model
{
    use HasFactory;

    protected $table = 'classes';

    protected $fillable = [
        'code',
        'name',
        'level_id',
        'tutor_id',
        'academic_year',
        'capacity',
        'status',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'status' => ClassroomStatus::class,
        ];
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(Tutor::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'class_id');
    }

    public function activeEnrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'class_id')
            ->where('status', EnrollmentStatus::Active->value);
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'enrollments', 'class_id', 'student_id')
            ->withPivot(['enrolled_at', 'status', 'notes'])
            ->withTimestamps();
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'class_id');
    }

    public function classSessions(): HasMany
    {
        return $this->hasMany(ClassSession::class, 'class_id');
    }

    public function gradeComponents(): HasMany
    {
        return $this->hasMany(GradeComponent::class, 'class_id')->orderBy('sort_order');
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class, 'class_id')->orderBy('sort_order');
    }

    public function reportCards(): HasMany
    {
        return $this->hasMany(ReportCard::class, 'classroom_id');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'classroom_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', ClassroomStatus::Active->value);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function (Builder $q, string $search): void {
                $q->where(function (Builder $sub) use ($search): void {
                    $sub->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('academic_year', 'like', "%{$search}%");
                });
            })
            ->when($filters['level_id'] ?? null, fn (Builder $q, $levelId) => $q->where('level_id', $levelId))
            ->when($filters['tutor_id'] ?? null, fn (Builder $q, $tutorId) => $q->where('tutor_id', $tutorId))
            ->when($filters['academic_year'] ?? null, fn (Builder $q, string $year) => $q->where('academic_year', $year))
            ->when($filters['status'] ?? null, fn (Builder $q, string $status) => $q->where('status', $status));
    }
}
