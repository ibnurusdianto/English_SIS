<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuizFactory extends Factory
{
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'module_id' => null,
            'title' => 'Kuis '.fake()->words(3, true),
            'description' => fake()->sentence(),
            'duration_minutes' => 30,
            'max_attempts' => 2,
            'passing_score' => 70,
            'shuffle_questions' => false,
            'is_published' => true,
            'available_from' => null,
            'available_until' => null,
        ];
    }
}
