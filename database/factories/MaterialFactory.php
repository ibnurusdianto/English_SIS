<?php

namespace Database\Factories;

use App\Enums\MaterialType;
use App\Models\Module;
use Illuminate\Database\Eloquent\Factories\Factory;

class MaterialFactory extends Factory
{
    public function definition(): array
    {
        return [
            'module_id' => Module::factory(),
            'title' => 'Materi '.fake()->words(3, true),
            'type' => MaterialType::Text->value,
            'content' => '<p>'.fake()->paragraph().'</p>',
            'external_url' => null,
            'attachment_path' => null,
            'attachment_name' => null,
            'audio_path' => null,
            'audio_name' => null,
            'duration_minutes' => 15,
            'sort_order' => 1,
            'is_published' => true,
        ];
    }
}
