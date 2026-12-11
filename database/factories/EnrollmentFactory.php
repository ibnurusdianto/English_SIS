<?php

namespace Database\Factories;

use App\Enums\EnrollmentStatus;
use App\Models\Classroom;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

class EnrollmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'class_id' => Classroom::factory(),
            'enrolled_at' => now()->toDateString(),
            'status' => EnrollmentStatus::Active->value,
            'notes' => null,
        ];
    }
}
