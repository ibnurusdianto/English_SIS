<?php

namespace App\Services;

use App\Enums\DeliveryMode;
use App\Models\Classroom;
use App\Models\Schedule;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class ScheduleService
{
    public function save(array $data, ?Schedule $existing = null): Schedule
    {
        $classroom = Classroom::query()->findOrFail($data['class_id']);
        $tutorId = ! empty($data['tutor_id']) ? (int) $data['tutor_id'] : $classroom->tutor_id;
        $isActive = (bool) ($data['is_active'] ?? true);
        $deliveryMode = (string) $data['delivery_mode'];
        $room = isset($data['room']) ? trim((string) $data['room']) : null;

        $startTime = $this->normalizeTime((string) $data['start_time']);
        $endTime = $this->normalizeTime((string) $data['end_time']);

        if ($isActive) {
            $this->ensureNoConflict(
                dayOfWeek: (int) $data['day_of_week'],
                startTime: $startTime,
                endTime: $endTime,
                tutorId: $tutorId,
                deliveryMode: $deliveryMode,
                room: $room,
                ignoreScheduleId: $existing?->id,
            );
        }

        $payload = [
            'class_id' => $classroom->id,
            'tutor_id' => $tutorId,
            'day_of_week' => (int) $data['day_of_week'],
            'start_time' => $startTime,
            'end_time' => $endTime,
            'delivery_mode' => $deliveryMode,
            'room' => $room !== '' ? $room : null,
            'meeting_count' => (int) ($data['meeting_count'] ?? 12),
            'notes' => $data['notes'] ?? null,
            'is_active' => $isActive,
        ];

        if ($existing !== null) {
            $existing->update($payload);

            return $existing->fresh(['classroom.level', 'tutor.user']);
        }

        return Schedule::query()->create($payload)->load(['classroom.level', 'tutor.user']);
    }

    public function toCalendarEvents(Collection $schedules): array
    {
        $colors = [
            'SD' => '#0d6efd',
            'SMP' => '#198754',
            'SMA' => '#6f42c1',
        ];

        return $schedules->map(function (Schedule $schedule) use ($colors): array {
            $levelCode = $schedule->classroom->level->code ?? 'SD';
            $tutorName = $schedule->tutor?->user?->name ?? $schedule->classroom->tutor?->user?->name ?? 'Belum ditentukan';
            $roomLabel = $schedule->room ?: ($schedule->delivery_mode === DeliveryMode::Online ? 'Online' : 'Ruang TBA');

            return [
                'id' => 'schedule-'.$schedule->id,
                'title' => $schedule->classroom->name.' ('.$roomLabel.' - '.$tutorName.')',
                'daysOfWeek' => [$schedule->day_of_week->fullCalendarDay()],
                'startTime' => substr((string) $schedule->start_time, 0, 8),
                'endTime' => substr((string) $schedule->end_time, 0, 8),
                'backgroundColor' => $colors[$levelCode] ?? '#0d6efd',
                'borderColor' => $colors[$levelCode] ?? '#0d6efd',
            ];
        })->values()->all();
    }

    private function ensureNoConflict(
        int $dayOfWeek,
        string $startTime,
        string $endTime,
        ?int $tutorId,
        string $deliveryMode,
        ?string $room,
        ?int $ignoreScheduleId = null,
    ): void {
        $baseOverlapQuery = Schedule::query()
            ->with(['classroom', 'tutor.user'])
            ->where('is_active', true)
            ->where('day_of_week', $dayOfWeek)
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->when($ignoreScheduleId !== null, fn ($q) => $q->where('id', '!=', $ignoreScheduleId));

        if ($tutorId !== null) {
            $tutorConflict = (clone $baseOverlapQuery)
                ->where(function ($q) use ($tutorId): void {
                    $q->where('tutor_id', $tutorId)
                        ->orWhereHas('classroom', fn ($cq) => $cq->where('tutor_id', $tutorId));
                })
                ->first();

            if ($tutorConflict !== null) {
                throw ValidationException::withMessages([
                    'tutor_id' => sprintf(
                        'Bentrok jadwal tutor dengan kelas "%s" (%s - %s).',
                        $tutorConflict->classroom->name,
                        substr((string) $tutorConflict->start_time, 0, 5),
                        substr((string) $tutorConflict->end_time, 0, 5),
                    ),
                ]);
            }
        }

        if ($deliveryMode === DeliveryMode::Offline->value && $room !== null && $room !== '') {
            $roomConflict = (clone $baseOverlapQuery)
                ->where('delivery_mode', DeliveryMode::Offline->value)
                ->whereRaw('LOWER(room) = ?', [mb_strtolower($room)])
                ->first();

            if ($roomConflict !== null) {
                throw ValidationException::withMessages([
                    'room' => sprintf(
                        'Bentrok ruang "%s" dengan kelas "%s" (%s - %s).',
                        $room,
                        $roomConflict->classroom->name,
                        substr((string) $roomConflict->start_time, 0, 5),
                        substr((string) $roomConflict->end_time, 0, 5),
                    ),
                ]);
            }
        }
    }

    private function normalizeTime(string $time): string
    {
        return strlen($time) === 5 ? $time.':00' : $time;
    }
}
