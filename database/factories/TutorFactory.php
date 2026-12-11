<?php

namespace Database\Factories;

use App\Enums\RoleName;
use App\Models\Tutor;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TutorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'employee_code' => 'TUT-'.fake()->unique()->numerify('####'),
            'phone' => fake()->phoneNumber(),
            'specialization' => fake()->randomElement(['Speaking & Pronunciation', 'Grammar & Writing', 'Reading & Listening']),
            'bio' => fake()->sentence(),
            'is_active' => true,
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Tutor $tutor): void {
            $tutor->user->assignRole(RoleName::Tutor->value);
        });
    }
}
