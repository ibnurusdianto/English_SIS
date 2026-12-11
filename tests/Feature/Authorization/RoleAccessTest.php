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
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

it('forbids non-admin roles from accessing admin routes', function (RoleName $role) {
    $user = User::factory()->create();
    $user->assignRole($role->value);

    $this->actingAs($user)
        ->get(route('admin.dashboard'))
        ->assertForbidden();

    $this->actingAs($user)
        ->get(route('admin.users.index'))
        ->assertForbidden();
})->with([
    'tutor' => [RoleName::Tutor],
    'siswa' => [RoleName::Siswa],
    'orangtua' => [RoleName::OrangTua],
]);

it('restricts siswa to only view classes they are enrolled in', function () {
    $level = Level::factory()->create();
    $tutor = Tutor::factory()->create();

    $enrolledClass = Classroom::factory()->create(['level_id' => $level->id, 'tutor_id' => $tutor->id]);
    $otherClass = Classroom::factory()->create(['level_id' => $level->id, 'tutor_id' => $tutor->id]);

    $student = Student::factory()->create(['level_id' => $level->id]);
    Enrollment::factory()->create(['student_id' => $student->id, 'class_id' => $enrolledClass->id]);

    $this->actingAs($student->user)
        ->get(route('siswa.classes.show', $enrolledClass))
        ->assertOk();

    $this->actingAs($student->user)
        ->get(route('siswa.classes.show', $otherClass))
        ->assertForbidden();
});

it('restricts orang tua to only view their own linked children', function () {
    $level = Level::factory()->create();

    $guardian = Guardian::factory()->create();
    $ownChild = Student::factory()->create(['level_id' => $level->id]);
    $otherChild = Student::factory()->create(['level_id' => $level->id]);

    $guardian->students()->attach($ownChild->id, ['relationship' => 'ayah', 'is_primary' => true]);

    $this->actingAs($guardian->user)
        ->get(route('orangtua.children.show', $ownChild))
        ->assertOk();

    $this->actingAs($guardian->user)
        ->get(route('orangtua.children.show', $otherChild))
        ->assertForbidden();
});

it('protects private avatar files with authorization', function () {
    Storage::fake('local');

    $avatarPath = UploadedFile::fake()->image('avatar.jpg')->store('avatars', 'local');

    $owner = User::factory()->create(['avatar_path' => $avatarPath]);
    $owner->assignRole(RoleName::Siswa->value);

    $otherStudent = User::factory()->create();
    $otherStudent->assignRole(RoleName::Siswa->value);

    $admin = User::factory()->create();
    $admin->assignRole(RoleName::Admin->value);

    $this->actingAs($owner)
        ->get(route('files.avatar', $owner))
        ->assertOk();

    $this->actingAs($admin)
        ->get(route('files.avatar', $owner))
        ->assertOk();

    $this->actingAs($otherStudent)
        ->get(route('files.avatar', $owner))
        ->assertForbidden();
});
