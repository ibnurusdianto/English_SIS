<?php

namespace Database\Factories;

use App\Enums\DayOfWeek;
use App\Enums\DeliveryMode;
use App\Models\Classroom;
use Illuminate\Database\Eloquent\Factories\Factory;

class ScheduleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'class_id' => Classroom::factory(),
            'tutor_id' => null,
            'day_of_week' => DayOfWeek::Senin->value,
            'start_time' => '15:00:00',
            'end_time' => '16:30:00',
            'delivery_mode' => DeliveryMode::Offline->value,
            'room' => 'Ruang '.fake()->unique()->lexify('??'),
            'meeting_count' => 12,
            'notes' => null,
            'is_active' => true,
        ];
    }
}
