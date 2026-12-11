<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

class ModuleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'title' => 'Unit '.fake()->numberBetween(1, 10).' - '.fake()->word(),
            'description' => fake()->sentence(),
            'sort_order' => 1,
            'is_published' => true,
        ];
    }
}
