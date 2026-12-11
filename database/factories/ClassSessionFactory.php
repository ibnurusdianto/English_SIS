<?php

namespace Database\Factories;

use App\Enums\ClassSessionStatus;
use App\Enums\DeliveryMode;
use App\Models\Classroom;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClassSessionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'class_id' => Classroom::factory(),
            'schedule_id' => null,
            'tutor_id' => null,
            'meeting_number' => 1,
            'session_date' => now()->toDateString(),
            'start_time' => '15:00:00',
            'end_time' => '16:30:00',
            'delivery_mode' => DeliveryMode::Offline->value,
            'room' => 'Ruang A1',
            'topic' => 'Daily English Conversation',
            'notes' => null,
            'status' => ClassSessionStatus::Scheduled->value,
            'created_by' => null,
        ];
    }
}
