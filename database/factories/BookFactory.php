<?php

namespace Database\Factories;

use App\Enums\BookStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => 'BK-'.fake()->unique()->numerify('####'),
            'title' => 'English Guide: '.fake()->words(3, true),
            'author' => fake()->name(),
            'category' => fake()->randomElement(['Grammar', 'Vocabulary', 'Storybook', 'TOEFL Prep', 'Reading']),
            'isbn' => fake()->isbn13(),
            'publisher' => fake()->company(),
            'published_year' => fake()->numberBetween(2015, 2026),
            'reading_level' => fake()->randomElement(['SD', 'SMP', 'SMA']),
            'total_stock' => 3,
            'available_stock' => 3,
            'location' => 'Rak A-'.fake()->numberBetween(1, 5),
            'cover_path' => null,
            'status' => BookStatus::Available->value,
            'description' => fake()->sentence(),
        ];
    }
}
