<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Material;
use App\Models\MaterialProgress;
use App\Models\Module;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LearningContentService
{
    public function sanitizeHtml(?string $html): ?string
    {
        if ($html === null || trim($html) === '') {
            return null;
        }

        $clean = preg_replace('#<(script|iframe|object|embed|form|style)[^>]*>.*?</\1>#is', '', $html) ?? '';
        $clean = preg_replace('/\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? '';
        $clean = preg_replace('/(href|src)\s*=\s*["\']\s*javascript:[^"\']*["\']/i', '$1="#"', $clean) ?? '';

        return strip_tags($clean, '<p><br><b><strong><i><em><u><s><ul><ol><li><h1><h2><h3><h4><h5><h6><blockquote><pre><code><a><span>');
    }

    public function createCourse(array $data, User $actor): Course
    {
        $baseSlug = Str::slug((string) $data['title']);
        $slug = $baseSlug;
        $counter = 1;

        while (Course::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return Course::query()->create([
            'class_id' => $data['class_id'],
            'title' => $data['title'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? 1),
            'is_published' => (bool) ($data['is_published'] ?? true),
            'created_by' => $actor->id,
        ]);
    }

    public function createMaterial(
        Module $module,
        array $data,
        ?UploadedFile $attachment = null,
        ?UploadedFile $audio = null,
    ): Material {
        return DB::transaction(function () use ($module, $data, $attachment, $audio): Material {
            $attachmentPath = $attachment?->store('learning/attachments', 'local');
            $audioPath = $audio?->store('learning/audio', 'local');

            return Material::query()->create([
                'module_id' => $module->id,
                'title' => $data['title'],
                'type' => $data['type'],
                'content' => $this->sanitizeHtml($data['content'] ?? null),
                'external_url' => $data['external_url'] ?? null,
                'video_url' => $data['video_url'] ?? null,
                'attachment_path' => $attachmentPath,
                'attachment_name' => $attachment?->getClientOriginalName(),
                'audio_path' => $audioPath,
                'audio_name' => $audio?->getClientOriginalName(),
                'duration_minutes' => $data['duration_minutes'] ?? null,
                'sort_order' => (int) ($data['sort_order'] ?? ((int) $module->materials()->max('sort_order') + 1)),
                'is_published' => (bool) ($data['is_published'] ?? true),
            ]);
        });
    }

    public function updateMaterial(
        Material $material,
        array $data,
        ?UploadedFile $attachment = null,
        ?UploadedFile $audio = null,
    ): Material {
        return DB::transaction(function () use ($material, $data, $attachment, $audio): Material {
            $attributes = [
                'title' => $data['title'],
                'type' => $data['type'],
                'content' => $this->sanitizeHtml($data['content'] ?? null),
                'external_url' => $data['external_url'] ?? null,
                'video_url' => $data['video_url'] ?? null,
                'duration_minutes' => $data['duration_minutes'] ?? null,
                'sort_order' => (int) ($data['sort_order'] ?? $material->sort_order),
                'is_published' => (bool) ($data['is_published'] ?? false),
            ];

            if ($attachment !== null) {
                if ($material->attachment_path !== null) {
                    Storage::disk('local')->delete($material->attachment_path);
                }
                $attributes['attachment_path'] = $attachment->store('learning/attachments', 'local');
                $attributes['attachment_name'] = $attachment->getClientOriginalName();
            }

            if ($audio !== null) {
                if ($material->audio_path !== null) {
                    Storage::disk('local')->delete($material->audio_path);
                }
                $attributes['audio_path'] = $audio->store('learning/audio', 'local');
                $attributes['audio_name'] = $audio->getClientOriginalName();
            }

            $material->update($attributes);

            return $material->fresh();
        });
    }

    public function deleteMaterial(Material $material): void
    {
        DB::transaction(function () use ($material): void {
            if ($material->attachment_path !== null) {
                Storage::disk('local')->delete($material->attachment_path);
            }
            if ($material->audio_path !== null) {
                Storage::disk('local')->delete($material->audio_path);
            }
            $material->delete();
        });
    }

    public function reorderModules(Course $course, array $orderedIds): void
    {
        DB::transaction(function () use ($course, $orderedIds): void {
            foreach (array_values($orderedIds) as $index => $moduleId) {
                Module::query()
                    ->where('course_id', $course->id)
                    ->where('id', (int) $moduleId)
                    ->update(['sort_order' => $index + 1]);
            }
        });
    }

    public function reorderMaterials(Module $module, array $orderedIds): void
    {
        DB::transaction(function () use ($module, $orderedIds): void {
            foreach (array_values($orderedIds) as $index => $materialId) {
                Material::query()
                    ->where('module_id', $module->id)
                    ->where('id', (int) $materialId)
                    ->update(['sort_order' => $index + 1]);
            }
        });
    }

    public function markCompleted(Material $material, Student $student, int $timeSpentSeconds = 0): MaterialProgress
    {
        $progress = MaterialProgress::query()->firstOrCreate(
            [
                'material_id' => $material->id,
                'student_id' => $student->id,
            ],
            [
                'completed_at' => now(),
                'time_spent_seconds' => max(0, $timeSpentSeconds),
            ]
        );

        if ($timeSpentSeconds > 0 && $timeSpentSeconds > $progress->time_spent_seconds) {
            $progress->update(['time_spent_seconds' => $timeSpentSeconds]);
        }

        return $progress;
    }

    public function courseProgressForStudent(Course $course, Student $student): array
    {
        $materialIds = Material::query()
            ->whereHas('module', fn ($q) => $q->where('course_id', $course->id)->where('is_published', true))
            ->where('is_published', true)
            ->pluck('id')
            ->all();

        $total = count($materialIds);
        if ($total === 0) {
            return [
                'total' => 0,
                'completed' => 0,
                'percent' => 0,
                'completedIds' => [],
            ];
        }

        $completedIds = MaterialProgress::query()
            ->where('student_id', $student->id)
            ->whereIn('material_id', $materialIds)
            ->pluck('material_id')
            ->map(fn ($id): int => (int) $id)
            ->all();

        $completed = count($completedIds);

        return [
            'total' => $total,
            'completed' => $completed,
            'percent' => (int) round(($completed / $total) * 100),
            'completedIds' => $completedIds,
        ];
    }
}
