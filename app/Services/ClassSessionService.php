<?php

namespace App\Services;

use App\Enums\ClassSessionStatus;
use App\Models\Classroom;
use App\Models\ClassSession;
use App\Models\Schedule;
use App\Models\User;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;

class ClassSessionService
{
    public function createManual(array $data, User $actor): ClassSession
    {
        $classroom = Classroom::query()->findOrFail($data['class_id']);

        $meetingNumber = ! empty($data['meeting_number'])
            ? (int) $data['meeting_number']
            : ((int) ClassSession::query()->where('class_id', $classroom->id)->max('meeting_number') + 1);

        return ClassSession::query()->create([
            'class_id' => $classroom->id,
            'schedule_id' => $data['schedule_id'] ?? null,
            'tutor_id' => ! empty($data['tutor_id']) ? (int) $data['tutor_id'] : $classroom->tutor_id,
            'meeting_number' => $meetingNumber,
            'session_date' => $data['session_date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'delivery_mode' => $data['delivery_mode'],
            'room' => $data['room'] ?? null,
            'live_meeting_url' => $data['live_meeting_url'] ?? null,
            'topic' => $data['topic'] ?? null,
            'notes' => $data['notes'] ?? null,
            'status' => $data['status'] ?? ClassSessionStatus::Scheduled->value,
            'created_by' => $actor->id,
        ]);
    }

    public function generateFromSchedule(Schedule $schedule, string $startDate, string $endDate, User $actor): int
    {
        $schedule->loadMissing('classroom');

        return DB::transaction(function () use ($schedule, $startDate, $endDate, $actor): int {
            $period = CarbonPeriod::create($startDate, $endDate);
            $nextMeeting = (int) ClassSession::query()->where('class_id', $schedule->class_id)->max('meeting_number') + 1;
            $created = 0;

            foreach ($period as $date) {
                if ($date->dayOfWeekIso !== $schedule->day_of_week->value) {
                    continue;
                }

                $dateStr = $date->toDateString();

                $exists = ClassSession::query()
                    ->where('class_id', $schedule->class_id)
                    ->whereDate('session_date', $dateStr)
                    ->where('start_time', $schedule->start_time)
                    ->exists();

                if ($exists) {
                    continue;
                }

                ClassSession::query()->create([
                    'class_id' => $schedule->class_id,
                    'schedule_id' => $schedule->id,
                    'tutor_id' => $schedule->tutor_id ?? $schedule->classroom->tutor_id,
                    'meeting_number' => $nextMeeting,
                    'session_date' => $dateStr,
                    'start_time' => $schedule->start_time,
                    'end_time' => $schedule->end_time,
                    'delivery_mode' => $schedule->delivery_mode->value,
                    'room' => $schedule->room,
                    'topic' => 'Pertemuan ke-'.$nextMeeting,
                    'status' => ClassSessionStatus::Scheduled->value,
                    'created_by' => $actor->id,
                ]);

                $nextMeeting++;
                $created++;
            }

            return $created;
        });
    }
}
