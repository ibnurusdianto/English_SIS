<?php

use App\Enums\RoleName;
use App\Models\Level;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\LevelSeeder;
use Database\Seeders\RolePermissionSeeder;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

beforeEach(function (): void {
    $this->seed(RolePermissionSeeder::class);
    $this->seed(LevelSeeder::class);
});

test('login and public catalog views render viewport meta, accessible labels, and no external bootstrap cdn', function (): void {
    get(route('login'))
        ->assertOk()
        ->assertSee('name="viewport"', false)
        ->assertSee('for="login_email"', false)
        ->assertSee('for="login_password"', false)
        ->assertDontSee('tailwindcss.com');

    get(route('public.catalog.index'))
        ->assertOk()
        ->assertSee('name="viewport"', false)
        ->assertSee('skip-link', false)
        ->assertDontSee('cdn.jsdelivr.net');

    get(route('library.guestbook.public'))
        ->assertOk()
        ->assertSee('for="gb_captcha"', false)
        ->assertDontSee('cdn.jsdelivr.net');
});

test('elementary sd student sees simplified child friendly dashboard and learning view', function (): void {
    $sdLevel = Level::query()->where('code', 'SD')->firstOrFail();
    $user = User::factory()->create(['name' => 'Adik Budi']);
    $user->assignRole(RoleName::Siswa->value);

    Student::query()->create([
        'user_id' => $user->id,
        'level_id' => $sdLevel->id,
        'student_code' => 'SIS-SD-999',
        'status' => 'active',
    ]);

    actingAs($user)
        ->get(route('siswa.dashboard'))
        ->assertOk()
        ->assertSee('sd-friendly-ui', false)
        ->assertSee('Halo, Adik Budi')
        ->assertDontSee('Brad Diesel');

    actingAs($user)
        ->get(route('siswa.learning.index'))
        ->assertOk()
        ->assertSee('sd-friendly-ui', false)
        ->assertSee('Lencana Kemampuan Kamu');
});
