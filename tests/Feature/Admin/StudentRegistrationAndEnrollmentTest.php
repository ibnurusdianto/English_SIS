<?php

use App\Enums\RoleName;
use App\Enums\StudentStatus;
use App\Models\Classroom;
use App\Models\Enrollment;
use App\Models\Level;
use App\Models\Student;
use App\Models\Tutor;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    $this->admin = User::factory()->create();
    $this->admin->assignRole(RoleName::Admin->value);
});

it('registers a student, creates guardian account, links them, and enrolls into class', function () {
    $level = Level::factory()->create(['code' => 'SD', 'name' => 'Sekolah Dasar']);
    $tutor = Tutor::factory()->create();
    $classroom = Classroom::factory()->create([
        'level_id' => $level->id,
        'tutor_id' => $tutor->id,
        'capacity' => 10,
    ]);

    $response = $this->actingAs($this->admin)->post(route('admin.students.store'), [
        'name' => 'Budi Santoso',
        'email' => 'budi.santoso@bimbel.test',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'level_id' => $level->id,
        'grade_label' => 'Kelas 5',
        'school_name' => 'SDN 01 Pagi',
        'status' => StudentStatus::Active->value,
        'joined_at' => now()->toDateString(),
        'guardian_mode' => 'new',
        'guardian_name' => 'Ibu Santoso',
        'guardian_email' => 'ibu.santoso@bimbel.test',
        'guardian_password' => 'password123',
        'guardian_phone' => '081234567890',
        'relationship' => 'ibu',
        'class_id' => $classroom->id,
    ]);

    $student = Student::query()->whereHas('user', fn ($q) => $q->where('email', 'budi.santoso@bimbel.test'))->first();
    expect($student)->not->toBeNull();
    $response->assertRedirect(route('admin.students.show', $student));

    expect($student->user->hasRole(RoleName::Siswa->value))->toBeTrue();
    expect($student->guardians)->toHaveCount(1);
    expect($student->guardians->first()->user->email)->toBe('ibu.santoso@bimbel.test');
    expect($student->guardians->first()->user->hasRole(RoleName::OrangTua->value))->toBeTrue();
    expect($student->enrollments()->where('class_id', $classroom->id)->exists())->toBeTrue();
});

it('prevents enrolling a student when classroom capacity is full', function () {
    $level = Level::factory()->create();
    $tutor = Tutor::factory()->create();
    $classroom = Classroom::factory()->create([
        'level_id' => $level->id,
        'tutor_id' => $tutor->id,
        'capacity' => 1,
    ]);

    $existingStudent = Student::factory()->create(['level_id' => $level->id]);
    Enrollment::factory()->create(['student_id' => $existingStudent->id, 'class_id' => $classroom->id]);

    $newStudent = Student::factory()->create(['level_id' => $level->id]);

    $response = $this->actingAs($this->admin)->post(route('admin.enrollments.store'), [
        'student_id' => $newStudent->id,
        'class_id' => $classroom->id,
        'enrolled_at' => now()->toDateString(),
        'status' => 'active',
    ]);

    $response->assertSessionHasErrors('class_id');
    expect(Enrollment::query()->where('student_id', $newStudent->id)->exists())->toBeFalse();
});

it('exports students and classes reports to excel and pdf', function () {
    $level = Level::factory()->create();
    $tutor = Tutor::factory()->create();
    $classroom = Classroom::factory()->create(['level_id' => $level->id, 'tutor_id' => $tutor->id]);
    $student = Student::factory()->create(['level_id' => $level->id]);
    Enrollment::factory()->create(['student_id' => $student->id, 'class_id' => $classroom->id]);

    $this->actingAs($this->admin)
        ->get(route('admin.reports.students.excel'))
        ->assertOk()
        ->assertHeader('content-disposition');

    $this->actingAs($this->admin)
        ->get(route('admin.reports.students.pdf'))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    $this->actingAs($this->admin)
        ->get(route('admin.reports.classes.excel'))
        ->assertOk()
        ->assertHeader('content-disposition');

    $this->actingAs($this->admin)
        ->get(route('admin.reports.classes.pdf'))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');
});
