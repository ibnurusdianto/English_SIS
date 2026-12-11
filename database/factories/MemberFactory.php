<?php

namespace Database\Factories;

use App\Enums\MemberType;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

class MemberFactory extends Factory
{
    public function definition(): array
    {
        $student = Student::factory()->create();

        return [
            'user_id' => $student->user_id,
            'member_code' => 'LIB-'.fake()->unique()->numerify('######'),
            'member_type' => MemberType::Siswa->value,
            'student_id' => $student->id,
            'tutor_id' => null,
            'joined_at' => now()->toDateString(),
            'max_loans_override' => null,
            'is_active' => true,
        ];
    }
}
