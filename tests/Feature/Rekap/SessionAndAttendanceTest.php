<?php

use App\Enums\AttendanceStatus;
use App\Enums\ClassSessionStatus;
use App\Enums\DayOfWeek;
use App\Enums\RoleName;
use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\ClassSession;
use App\Models\Enrollment;
use App\Models\Level;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\Tutor;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    $this->admin = User::factory()->create();
    $this->admin->assignRole(RoleName::Admin->value);
});

it('generates class sessions from weekly schedule within a date range', function () {
    $level = Level::factory()->create();
    $tutor = Tutor::factory()->create();
    $classroom = Classroom::factory()->create(['level_id' => $level->id, 'tutor_id' => $tutor->id]);
    $schedule = Schedule::factory()->create([
        'class_id' => $classroom->id,
        'tutor_id' => $tutor->id,
        'day_of_week' => DayOfWeek::Senin->value,
    ]);

    $this->actingAs($this->admin)->post(route('rekap.sessions.generate'), [
        'schedule_id' => $schedule->id,
        'start_date' => '2026-12-07',
        'end_date' => '2026-12-14',
    ])->assertRedirect(route('rekap.sessions.index'));

    expect(ClassSession::query()->where('schedule_id', $schedule->id)->count())->toBe(2);
});

it('allows only assigned tutor or admin to record bulk attendance', function () {
    $level = Level::factory()->create();
    $assignedTutor = Tutor::factory()->create();
    $otherTutor = Tutor::factory()->create();

    $classroom = Classroom::factory()->create(['level_id' => $level->id, 'tutor_id' => $assignedTutor->id]);
    $student1 = Student::factory()->create(['level_id' => $level->id]);
    $student2 = Student::factory()->create(['level_id' => $level->id]);
    Enrollment::factory()->create(['student_id' => $student1->id, 'class_id' => $classroom->id]);
    Enrollment::factory()->create(['student_id' => $student2->id, 'class_id' => $classroom->id]);

    $session = ClassSession::factory()->create([
        'class_id' => $classroom->id,
        'tutor_id' => $assignedTutor->id,
    ]);

    $this->actingAs($otherTutor->user)
        ->get(route('rekap.sessions.attendance', $session))
        ->assertForbidden();

    $this->actingAs($otherTutor->user)
        ->post(route('rekap.sessions.attendance.store', $session), [
            'attendances' => [
                $student1->id => ['status' => AttendanceStatus::Hadir->value],
            ],
        ])
        ->assertForbidden();

    $this->actingAs($assignedTutor->user)
        ->post(route('rekap.sessions.attendance.store', $session), [
            'attendances' => [
                $student1->id => ['status' => AttendanceStatus::Hadir->value, 'note' => 'Tepat waktu'],
                $student2->id => ['status' => AttendanceStatus::Izin->value, 'note' => 'Acara keluarga'],
            ],
        ])
        ->assertRedirect(route('rekap.sessions.attendance', $session));

    expect($session->fresh()->status)->toBe(ClassSessionStatus::Completed);
    expect(Attendance::query()->where('class_session_id', $session->id)->count())->toBe(2);
});

it('calculates attendance recap percentages and exports to excel and pdf', function () {
    $level = Level::factory()->create();
    $tutor = Tutor::factory()->create();
    $classroom = Classroom::factory()->create(['level_id' => $level->id, 'tutor_id' => $tutor->id]);
    $student = Student::factory()->create(['level_id' => $level->id]);
    Enrollment::factory()->create(['student_id' => $student->id, 'class_id' => $classroom->id]);

    $session1 = ClassSession::factory()->create(['class_id' => $classroom->id, 'tutor_id' => $tutor->id, 'session_date' => '2026-12-01']);
    $session2 = ClassSession::factory()->create(['class_id' => $classroom->id, 'tutor_id' => $tutor->id, 'session_date' => '2026-12-08']);

    Attendance::factory()->create(['class_session_id' => $session1->id, 'student_id' => $student->id, 'status' => AttendanceStatus::Hadir->value]);
    Attendance::factory()->create(['class_session_id' => $session2->id, 'student_id' => $student->id, 'status' => AttendanceStatus::Sakit->value]);

    $this->actingAs($this->admin)
        ->get(route('rekap.attendances.recap', ['class_id' => $classroom->id]))
        ->assertOk()
        ->assertSee('50.0%');

    $this->actingAs($this->admin)
        ->get(route('rekap.attendances.excel', ['class_id' => $classroom->id]))
        ->assertOk()
        ->assertHeader('content-disposition');

    $this->actingAs($this->admin)
        ->get(route('rekap.attendances.pdf', ['class_id' => $classroom->id]))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');
});
