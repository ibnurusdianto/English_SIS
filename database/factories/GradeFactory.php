<?php

namespace Database\Factories;

use App\Models\GradeComponent;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

class GradeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'grade_component_id' => GradeComponent::factory(),
            'student_id' => Student::factory(),
            'score' => fake()->numberBetween(70, 98),
            'notes' => null,
            'graded_by' => null,
            'graded_at' => now(),
        ];
    }
}
