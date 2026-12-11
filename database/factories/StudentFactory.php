<?php

namespace Database\Factories;

use App\Enums\RoleName;
use App\Enums\StudentStatus;
use App\Models\Level;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'level_id' => Level::factory(),
            'student_code' => 'SIS-'.fake()->unique()->numerify('######'),
            'grade_label' => 'Kelas '.fake()->numberBetween(1, 12),
            'school_name' => 'Sekolah '.fake()->city(),
            'birth_date' => fake()->dateTimeBetween('-17 years', '-7 years')->format('Y-m-d'),
            'status' => StudentStatus::Active->value,
            'joined_at' => now()->toDateString(),
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Student $student): void {
            $student->user->assignRole(RoleName::Siswa->value);
        });
    }
}
