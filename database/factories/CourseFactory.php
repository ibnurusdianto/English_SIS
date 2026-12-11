<?php

namespace Database\Factories;

use App\Models\Classroom;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CourseFactory extends Factory
{
    public function definition(): array
    {
        $title = 'English Course '.fake()->unique()->words(2, true);

        return [
            'class_id' => Classroom::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numerify('###'),
            'description' => fake()->sentence(),
            'sort_order' => 1,
            'is_published' => true,
            'created_by' => null,
        ];
    }
}
