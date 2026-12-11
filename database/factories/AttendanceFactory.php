<?php

namespace Database\Factories;

use App\Enums\AttendanceStatus;
use App\Models\ClassSession;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

class AttendanceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'class_session_id' => ClassSession::factory(),
            'student_id' => Student::factory(),
            'status' => AttendanceStatus::Hadir->value,
            'note' => null,
            'recorded_by' => null,
            'recorded_at' => now(),
        ];
    }
}
