<?php

namespace Database\Factories;

use App\Enums\GradeCategory;
use App\Models\Classroom;
use Illuminate\Database\Eloquent\Factories\Factory;

class GradeComponentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'class_id' => Classroom::factory(),
            'name' => 'Tugas '.fake()->numberBetween(1, 5),
            'category' => GradeCategory::Tugas->value,
            'weight' => 20,
            'max_score' => 100,
            'assessed_at' => now()->toDateString(),
            'sort_order' => 1,
        ];
    }
}
