<?php

use App\Enums\EnglishSkill;
use App\Enums\RoleName;
use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Level;
use App\Models\SkillScore;
use App\Models\Student;
use App\Models\Submission;
use App\Models\Tutor;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    $this->admin = User::factory()->create();
    $this->admin->assignRole(RoleName::Admin->value);
});

it('allows student to submit assignment and tutor to grade manually updating speaking skill score', function () {
    Storage::fake('local');

    $level = Level::factory()->create();
    $tutor = Tutor::factory()->create();
    $classroom = Classroom::factory()->create(['level_id' => $level->id, 'tutor_id' => $tutor->id]);
    $course = Course::factory()->create(['class_id' => $classroom->id]);

    $student = Student::factory()->create(['level_id' => $level->id]);
    Enrollment::factory()->create(['student_id' => $student->id, 'class_id' => $classroom->id]);

    $assignment = Assignment::factory()->create([
        'course_id' => $course->id,
        'skill' => EnglishSkill::Speaking->value,
        'max_score' => 100,
    ]);

    $file = UploadedFile::fake()->create('speaking-note.pdf', 120, 'application/pdf');

    $this->actingAs($student->user)
        ->post(route('siswa.learning.assignments.submit', $assignment), [
            'answer_text' => 'Hello, my name is Budi.',
            'file' => $file,
        ])
        ->assertRedirect();

    $submission = Submission::query()->where('assignment_id', $assignment->id)->where('student_id', $student->id)->firstOrFail();
    Storage::disk('local')->assertExists($submission->file_path);

    $this->actingAs($tutor->user)
        ->post(route('learning.submissions.grade', $submission), [
            'score' => 92,
            'feedback' => 'Pronunciation sangat baik!',
        ])
        ->assertRedirect();

    $speakingScore = SkillScore::query()
        ->where('student_id', $student->id)
        ->where('course_id', $course->id)
        ->where('skill', EnglishSkill::Speaking->value)
        ->value('average_score');

    expect((float) $speakingScore)->toBe(92.0);
});

it('exports learning activity and performance report to excel and pdf', function () {
    $level = Level::factory()->create();
    $tutor = Tutor::factory()->create();
    $classroom = Classroom::factory()->create(['level_id' => $level->id, 'tutor_id' => $tutor->id]);
    Course::factory()->create(['class_id' => $classroom->id]);
    $student = Student::factory()->create(['level_id' => $level->id]);
    Enrollment::factory()->create(['student_id' => $student->id, 'class_id' => $classroom->id]);

    $this->actingAs($this->admin)
        ->get(route('learning.reports.index'))
        ->assertOk();

    $this->actingAs($this->admin)
        ->get(route('learning.reports.excel'))
        ->assertOk()
        ->assertHeader('content-disposition');

    $this->actingAs($this->admin)
        ->get(route('learning.reports.pdf'))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');
});
