<?php

use App\Enums\GradeCategory;
use App\Enums\RoleName;
use App\Models\Classroom;
use App\Models\Enrollment;
use App\Models\Grade;
use App\Models\GradeComponent;
use App\Models\Guardian;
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

it('allows assigned tutor to create grade component and input bulk scores', function () {
    $level = Level::factory()->create();
    $tutor = Tutor::factory()->create();
    $otherTutor = Tutor::factory()->create();
    $classroom = Classroom::factory()->create(['level_id' => $level->id, 'tutor_id' => $tutor->id]);

    $student = Student::factory()->create(['level_id' => $level->id]);
    Enrollment::factory()->create(['student_id' => $student->id, 'class_id' => $classroom->id]);

    $this->actingAs($otherTutor->user)->post(route('rekap.grades.components.store'), [
        'class_id' => $classroom->id,
        'name' => 'UTS',
        'category' => GradeCategory::Uts->value,
        'weight' => 30,
        'max_score' => 100,
        'sort_order' => 1,
    ])->assertForbidden();

    $this->actingAs($tutor->user)->post(route('rekap.grades.components.store'), [
        'class_id' => $classroom->id,
        'name' => 'UTS',
        'category' => GradeCategory::Uts->value,
        'weight' => 30,
        'max_score' => 100,
        'sort_order' => 1,
    ])->assertRedirect();

    $component = GradeComponent::query()->where('class_id', $classroom->id)->firstOrFail();

    $this->actingAs($tutor->user)->post(route('rekap.grades.scores.store', $component), [
        'grades' => [
            $student->id => ['score' => 120, 'notes' => 'Terlalu tinggi'],
        ],
    ])->assertSessionHasErrors("grades.{$student->id}.score");

    $this->actingAs($tutor->user)->post(route('rekap.grades.scores.store', $component), [
        'grades' => [
            $student->id => ['score' => 88, 'notes' => 'Bagus'],
        ],
    ])->assertRedirect(route('rekap.grades.scores', $component));

    expect(Grade::query()->where('grade_component_id', $component->id)->where('student_id', $student->id)->value('score'))->toEqual('88.00');
});

it('computes student grade statistics and restricts siswa and orang tua access', function () {
    $level = Level::factory()->create();
    $tutor = Tutor::factory()->create();
    $classroom = Classroom::factory()->create(['level_id' => $level->id, 'tutor_id' => $tutor->id]);

    $student = Student::factory()->create(['level_id' => $level->id]);
    $otherStudent = Student::factory()->create(['level_id' => $level->id]);
    Enrollment::factory()->create(['student_id' => $student->id, 'class_id' => $classroom->id]);

    $guardian = Guardian::factory()->create();
    $guardian->students()->attach($student->id, ['relationship' => 'ibu', 'is_primary' => true]);

    $comp1 = GradeComponent::factory()->create(['class_id' => $classroom->id, 'name' => 'Kuis 1', 'max_score' => 100, 'sort_order' => 1]);
    $comp2 = GradeComponent::factory()->create(['class_id' => $classroom->id, 'name' => 'UTS', 'max_score' => 100, 'sort_order' => 2]);

    Grade::factory()->create(['grade_component_id' => $comp1->id, 'student_id' => $student->id, 'score' => 70]);
    Grade::factory()->create(['grade_component_id' => $comp2->id, 'student_id' => $student->id, 'score' => 90]);

    $this->actingAs($this->admin)
        ->get(route('rekap.grades.student-stats', $student))
        ->assertOk()
        ->assertSee('80.0%')
        ->assertSee('70.0%')
        ->assertSee('90.0%');

    $this->actingAs($student->user)
        ->get(route('siswa.rekap.index'))
        ->assertOk()
        ->assertSee('80.0%');

    $this->actingAs($guardian->user)
        ->get(route('orangtua.children.rekap', $student))
        ->assertOk()
        ->assertSee('80.0%');

    $this->actingAs($guardian->user)
        ->get(route('orangtua.children.rekap', $otherStudent))
        ->assertForbidden();

    $this->actingAs($this->admin)
        ->get(route('rekap.grades.excel'))
        ->assertOk()
        ->assertHeader('content-disposition');

    $this->actingAs($this->admin)
        ->get(route('rekap.grades.pdf'))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');
});
