<?php

use App\Enums\RoleName;
use App\Models\Classroom;
use App\Models\Enrollment;
use App\Models\Guardian;
use App\Models\Level;
use App\Models\Student;
use App\Models\Tutor;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

it('renders dashboard for each authenticated role', function (RoleName $role, string $routeName) {
    $user = User::factory()->create();
    $user->assignRole($role->value);
    $level = Level::factory()->create(['code' => 'SD', 'name' => 'Sekolah Dasar']);

    if ($role === RoleName::Tutor) {
        $tutor = Tutor::factory()->create(['user_id' => $user->id]);
        Classroom::factory()->create(['level_id' => $level->id, 'tutor_id' => $tutor->id]);
    } elseif ($role === RoleName::Siswa) {
        $student = Student::factory()->create(['user_id' => $user->id, 'level_id' => $level->id]);
        $classroom = Classroom::factory()->create(['level_id' => $level->id]);
        Enrollment::factory()->create(['student_id' => $student->id, 'class_id' => $classroom->id]);
    } elseif ($role === RoleName::OrangTua) {
        $guardian = Guardian::factory()->create(['user_id' => $user->id]);
        $child = Student::factory()->create(['level_id' => $level->id]);
        $guardian->students()->attach($child->id, ['relationship' => 'ibu', 'is_primary' => true]);
    }

    $this->actingAs($user)
        ->get(route($routeName))
        ->assertOk();
})->with([
    'admin' => [RoleName::Admin, 'admin.dashboard'],
    'tutor' => [RoleName::Tutor, 'tutor.dashboard'],
    'siswa' => [RoleName::Siswa, 'siswa.dashboard'],
    'orangtua' => [RoleName::OrangTua, 'orangtua.dashboard'],
]);
