<?php

use App\Enums\DayOfWeek;
use App\Enums\DeliveryMode;
use App\Enums\RoleName;
use App\Models\Classroom;
use App\Models\Level;
use App\Models\Schedule;
use App\Models\Tutor;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    $this->admin = User::factory()->create();
    $this->admin->assignRole(RoleName::Admin->value);
});

it('detects tutor schedule overlap conflicts', function () {
    $level = Level::factory()->create();
    $tutor = Tutor::factory()->create();
    $classA = Classroom::factory()->create(['level_id' => $level->id, 'tutor_id' => $tutor->id]);
    $classB = Classroom::factory()->create(['level_id' => $level->id, 'tutor_id' => $tutor->id]);

    Schedule::factory()->create([
        'class_id' => $classA->id,
        'tutor_id' => $tutor->id,
        'day_of_week' => DayOfWeek::Senin->value,
        'start_time' => '15:00:00',
        'end_time' => '16:30:00',
        'delivery_mode' => DeliveryMode::Offline->value,
        'room' => 'Ruang A1',
    ]);

    $response = $this->actingAs($this->admin)->post(route('admin.schedules.store'), [
        'class_id' => $classB->id,
        'tutor_id' => $tutor->id,
        'day_of_week' => DayOfWeek::Senin->value,
        'start_time' => '16:00',
        'end_time' => '17:30',
        'delivery_mode' => DeliveryMode::Offline->value,
        'room' => 'Ruang B2',
        'meeting_count' => 12,
        'is_active' => 1,
    ]);

    $response->assertSessionHasErrors('tutor_id');
    expect(Schedule::query()->count())->toBe(1);
});

it('detects offline room overlap conflicts even with different tutors', function () {
    $level = Level::factory()->create();
    $tutorA = Tutor::factory()->create();
    $tutorB = Tutor::factory()->create();
    $classA = Classroom::factory()->create(['level_id' => $level->id, 'tutor_id' => $tutorA->id]);
    $classB = Classroom::factory()->create(['level_id' => $level->id, 'tutor_id' => $tutorB->id]);

    Schedule::factory()->create([
        'class_id' => $classA->id,
        'tutor_id' => $tutorA->id,
        'day_of_week' => DayOfWeek::Selasa->value,
        'start_time' => '15:00:00',
        'end_time' => '16:30:00',
        'delivery_mode' => DeliveryMode::Offline->value,
        'room' => 'Ruang A1',
    ]);

    $response = $this->actingAs($this->admin)->post(route('admin.schedules.store'), [
        'class_id' => $classB->id,
        'tutor_id' => $tutorB->id,
        'day_of_week' => DayOfWeek::Selasa->value,
        'start_time' => '15:30',
        'end_time' => '17:00',
        'delivery_mode' => DeliveryMode::Offline->value,
        'room' => 'ruang a1',
        'meeting_count' => 12,
        'is_active' => 1,
    ]);

    $response->assertSessionHasErrors('room');
    expect(Schedule::query()->count())->toBe(1);
});

it('allows non-overlapping schedules and displays weekly calendar', function () {
    $level = Level::factory()->create();
    $tutor = Tutor::factory()->create();
    $classA = Classroom::factory()->create(['level_id' => $level->id, 'tutor_id' => $tutor->id]);
    $classB = Classroom::factory()->create(['level_id' => $level->id, 'tutor_id' => $tutor->id]);

    Schedule::factory()->create([
        'class_id' => $classA->id,
        'tutor_id' => $tutor->id,
        'day_of_week' => DayOfWeek::Senin->value,
        'start_time' => '14:00:00',
        'end_time' => '15:30:00',
        'delivery_mode' => DeliveryMode::Offline->value,
        'room' => 'Ruang A1',
    ]);

    $this->actingAs($this->admin)->post(route('admin.schedules.store'), [
        'class_id' => $classB->id,
        'tutor_id' => $tutor->id,
        'day_of_week' => DayOfWeek::Senin->value,
        'start_time' => '15:30',
        'end_time' => '17:00',
        'delivery_mode' => DeliveryMode::Offline->value,
        'room' => 'Ruang A1',
        'meeting_count' => 12,
        'is_active' => 1,
    ])->assertRedirect(route('admin.schedules.index'));

    expect(Schedule::query()->count())->toBe(2);

    $this->actingAs($this->admin)
        ->get(route('admin.schedules.index'))
        ->assertOk();
});
