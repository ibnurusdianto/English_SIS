<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            LevelSeeder::class,
            PhaseOneDemoSeeder::class,
            PhaseTwoDemoSeeder::class,
            PhaseThreeDemoSeeder::class,
            PhaseFourDemoSeeder::class,
            PhaseFourBDemoSeeder::class,
            PhaseFiveDemoSeeder::class,
        ]);
    }
}
