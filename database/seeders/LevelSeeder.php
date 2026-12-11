<?php

namespace Database\Seeders;

use App\Models\Level;
use Illuminate\Database\Seeder;

class LevelSeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            [
                'code' => 'SD',
                'name' => 'Sekolah Dasar',
                'description' => 'Program Bahasa Inggris untuk jenjang SD (kelas 1-6).',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'code' => 'SMP',
                'name' => 'Sekolah Menengah Pertama',
                'description' => 'Program Bahasa Inggris untuk jenjang SMP (kelas 7-9).',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'code' => 'SMA',
                'name' => 'Sekolah Menengah Atas',
                'description' => 'Program Bahasa Inggris untuk jenjang SMA (kelas 10-12).',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($levels as $level) {
            Level::query()->updateOrCreate(
                ['code' => $level['code']],
                $level
            );
        }
    }
}
