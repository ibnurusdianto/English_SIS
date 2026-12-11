<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class LevelFactory extends Factory
{
    public function definition(): array
    {
        $code = fake()->unique()->lexify('LV?');

        return [
            'code' => strtoupper($code),
            'name' => 'Jenjang '.strtoupper($code),
            'description' => fake()->sentence(),
            'sort_order' => fake()->numberBetween(1, 10),
            'is_active' => true,
        ];
    }
}
