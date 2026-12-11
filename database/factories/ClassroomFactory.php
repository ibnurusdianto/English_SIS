<?php

namespace Database\Factories;

use App\Enums\ClassroomStatus;
use App\Models\Level;
use App\Models\Tutor;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClassroomFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => 'CLS-'.fake()->unique()->numerify('###'),
            'name' => 'English Class '.fake()->word(),
            'level_id' => Level::factory(),
            'tutor_id' => Tutor::factory(),
            'academic_year' => '2026/2027',
            'capacity' => 15,
            'status' => ClassroomStatus::Active->value,
            'description' => fake()->sentence(),
        ];
    }
}
