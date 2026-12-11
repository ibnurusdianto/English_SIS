<?php

use App\Enums\RoleName;
use App\Models\Guardian;
use App\Models\Level;
use App\Models\Student;
use App\Models\Tutor;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

it('redirects unauthenticated users to login', function (string $url) {
    $this->get($url)->assertRedirect(route('login'));
})->with([
    '/admin/dashboard',
    '/tutor/dashboard',
    '/siswa/dashboard',
    '/orangtua/dashboard',
]);

it('redirects each role to its own dashboard after login', function (RoleName $role, string $expectedRoute) {
    $user = User::factory()->create();
    $user->assignRole($role->value);

    if ($role === RoleName::Tutor) {
        Tutor::factory()->create(['user_id' => $user->id]);
    } elseif ($role === RoleName::Siswa) {
        $level = Level::factory()->create();
        Student::factory()->create(['user_id' => $user->id, 'level_id' => $level->id]);
    } elseif ($role === RoleName::OrangTua) {
        Guardian::factory()->create(['user_id' => $user->id]);
    }

    $response = $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route($expectedRoute));
    $this->assertAuthenticatedAs($user);
})->with([
    'admin' => [RoleName::Admin, 'admin.dashboard'],
    'tutor' => [RoleName::Tutor, 'tutor.dashboard'],
    'siswa' => [RoleName::Siswa, 'siswa.dashboard'],
    'orangtua' => [RoleName::OrangTua, 'orangtua.dashboard'],
]);

it('blocks inactive user from logging in', function () {
    $user = User::factory()->inactive()->create();
    $user->assignRole(RoleName::Admin->value);

    $response = $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});

it('throttles login after five failed attempts', function () {
    $user = User::factory()->create();
    $user->assignRole(RoleName::Admin->value);

    for ($i = 0; $i < 5; $i++) {
        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);
    }

    $response = $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});

it('allows authenticated user to log out', function () {
    $user = User::factory()->create();
    $user->assignRole(RoleName::Admin->value);

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});

it('renders forgot password page', function () {
    $this->get(route('password.request'))->assertOk();
});
