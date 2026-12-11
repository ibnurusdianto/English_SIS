<?php

namespace Database\Factories;

use App\Enums\RoleName;
use App\Models\Guardian;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class GuardianFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'phone' => fake()->phoneNumber(),
            'occupation' => fake()->jobTitle(),
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Guardian $guardian): void {
            $guardian->user->assignRole(RoleName::OrangTua->value);
        });
    }
}
