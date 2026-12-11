<?php

namespace App\Models;

use App\Enums\AnnouncementScope;
use App\Enums\EnrollmentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Announcement extends Model
{
    protected $fillable = [
        'title',
        'body',
        'target_scope',
        'level_id',
        'class_id',
        'is_pinned',
        'is_published',
        'published_at',
        'expires_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'target_scope' => AnnouncementScope::class,
            'is_pinned' => 'boolean',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class, 'class_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reads(): HasMany
    {
        return $this->hasMany(AnnouncementRead::class);
    }

    public function scopeVisibleForStudent(Builder $query, Student $student): Builder
    {
        $classIds = $student->enrollments()
            ->where('status', EnrollmentStatus::Active->value)
            ->pluck('class_id');

        return $query
            ->where('is_published', true)
            ->where(function (Builder $q): void {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            })
            ->where(function (Builder $q) use ($student, $classIds): void {
                $q->where('target_scope', AnnouncementScope::All->value)
                    ->orWhere(function (Builder $lq) use ($student): void {
                        $lq->where('target_scope', AnnouncementScope::Level->value)
                            ->where('level_id', $student->level_id);
                    })
                    ->orWhere(function (Builder $cq) use ($classIds): void {
                        $cq->where('target_scope', AnnouncementScope::ClassRoom->value)
                            ->whereIn('class_id', $classIds);
                    });
            });
    }
}
