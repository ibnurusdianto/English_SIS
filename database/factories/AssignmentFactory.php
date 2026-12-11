<?php

namespace Database\Factories;

use App\Enums\EnglishSkill;
use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

class AssignmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'module_id' => null,
            'title' => 'Tugas '.fake()->words(3, true),
            'instructions' => fake()->paragraph(),
            'skill' => EnglishSkill::Writing->value,
            'max_score' => 100,
            'due_at' => now()->addDays(7),
            'attachment_path' => null,
            'attachment_name' => null,
            'is_published' => true,
        ];
    }
}
