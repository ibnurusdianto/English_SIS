<?php

namespace App\Services;

use App\Enums\AnnouncementScope;
use App\Enums\EnrollmentStatus;
use App\Enums\RoleName;
use App\Models\Announcement;
use App\Models\AnnouncementRead;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class AnnouncementService
{
    public function visibleForUser(User $user, array $filters = []): LengthAwarePaginator
    {
        $query = Announcement::query()
            ->with(['level', 'classroom', 'creator', 'reads' => fn ($q) => $q->where('user_id', $user->id)])
            ->when($filters['search'] ?? null, function ($q, string $search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('body', 'like', "%{$search}%");
                });
            });

        if ($user->hasRole(RoleName::Admin->value)) {
            return $query->orderByDesc('is_pinned')->orderByDesc('published_at')->orderByDesc('id')->paginate(15)->withQueryString();
        }

        $query->where('is_published', true)
            ->where(function ($q): void {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', now('Asia/Jakarta'));
            });

        if ($user->hasRole(RoleName::Siswa->value) && $user->student !== null) {
            $student = $user->student;
            $classIds = $student->enrollments()->where('status', EnrollmentStatus::Active->value)->pluck('class_id');

            $query->where(function ($q) use ($student, $classIds): void {
                $q->where('target_scope', AnnouncementScope::All->value)
                    ->orWhere(fn ($lq) => $lq->where('target_scope', AnnouncementScope::Level->value)->where('level_id', $student->level_id))
                    ->orWhere(fn ($cq) => $cq->where('target_scope', AnnouncementScope::ClassRoom->value)->whereIn('class_id', $classIds));
            });
        } elseif ($user->hasRole(RoleName::Tutor->value) && $user->tutor !== null) {
            $tutorClasses = $user->tutor->classes()->get(['id', 'level_id']);
            $classIds = $tutorClasses->pluck('id');
            $levelIds = $tutorClasses->pluck('level_id')->unique();

            $query->where(function ($q) use ($levelIds, $classIds): void {
                $q->where('target_scope', AnnouncementScope::All->value)
                    ->orWhere(fn ($lq) => $lq->where('target_scope', AnnouncementScope::Level->value)->whereIn('level_id', $levelIds))
                    ->orWhere(fn ($cq) => $cq->where('target_scope', AnnouncementScope::ClassRoom->value)->whereIn('class_id', $classIds));
            });
        } elseif ($user->hasRole(RoleName::OrangTua->value) && $user->guardian !== null) {
            $children = $user->guardian->students()->with(['enrollments' => fn ($q) => $q->where('status', EnrollmentStatus::Active->value)])->get();
            $levelIds = $children->pluck('level_id')->unique();
            $classIds = $children->pluck('enrollments')->flatten()->pluck('class_id')->unique();

            $query->where(function ($q) use ($levelIds, $classIds): void {
                $q->where('target_scope', AnnouncementScope::All->value)
                    ->orWhere(fn ($lq) => $lq->where('target_scope', AnnouncementScope::Level->value)->whereIn('level_id', $levelIds))
                    ->orWhere(fn ($cq) => $cq->where('target_scope', AnnouncementScope::ClassRoom->value)->whereIn('class_id', $classIds));
            });
        }

        return $query->orderByDesc('is_pinned')->orderByDesc('published_at')->orderByDesc('id')->paginate(15)->withQueryString();
    }

    public function create(array $data, User $actor): Announcement
    {
        return DB::transaction(function () use ($data, $actor): Announcement {
            $announcement = Announcement::query()->create([
                'title' => $data['title'],
                'body' => $data['body'],
                'target_scope' => $data['target_scope'],
                'level_id' => $data['target_scope'] === AnnouncementScope::Level->value ? ($data['level_id'] ?? null) : null,
                'class_id' => $data['target_scope'] === AnnouncementScope::ClassRoom->value ? ($data['class_id'] ?? null) : null,
                'is_pinned' => (bool) ($data['is_pinned'] ?? false),
                'is_published' => (bool) ($data['is_published'] ?? true),
                'published_at' => now('Asia/Jakarta'),
                'expires_at' => $data['expires_at'] ?? null,
                'created_by' => $actor->id,
            ]);

            activity()
                ->causedBy($actor)
                ->performedOn($announcement)
                ->log("Membuat pengumuman: {$announcement->title}");

            return $announcement;
        });
    }

    public function markRead(Announcement $announcement, User $user): void
    {
        AnnouncementRead::query()->firstOrCreate(
            [
                'announcement_id' => $announcement->id,
                'user_id' => $user->id,
            ],
            [
                'read_at' => now('Asia/Jakarta'),
            ]
        );
    }
}
