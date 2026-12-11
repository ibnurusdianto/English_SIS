<?php

use App\Enums\EnglishSkill;
use App\Enums\QuestionType;
use App\Models\Classroom;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Level;
use App\Models\QuestionBank;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\SkillScore;
use App\Models\Student;
use App\Models\Tutor;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

it('auto-grades quiz attempts across question types, enforces max attempts, and updates skill radar scores', function () {
    $level = Level::factory()->create();
    $tutor = Tutor::factory()->create();
    $classroom = Classroom::factory()->create(['level_id' => $level->id, 'tutor_id' => $tutor->id]);
    $course = Course::factory()->create(['class_id' => $classroom->id]);

    $student = Student::factory()->create(['level_id' => $level->id]);
    Enrollment::factory()->create(['student_id' => $student->id, 'class_id' => $classroom->id]);

    $qListening = QuestionBank::factory()->create([
        'course_id' => $course->id,
        'question_type' => QuestionType::TrueFalse->value,
        'skill' => EnglishSkill::Listening->value,
        'correct_answer' => 'true',
        'points' => 10,
    ]);

    $qReading = QuestionBank::factory()->create([
        'course_id' => $course->id,
        'question_type' => QuestionType::MultipleChoice->value,
        'skill' => EnglishSkill::Reading->value,
        'correct_answer' => 'B',
        'points' => 10,
    ]);

    $qWriting = QuestionBank::factory()->create([
        'course_id' => $course->id,
        'question_type' => QuestionType::ShortAnswer->value,
        'skill' => EnglishSkill::Writing->value,
        'correct_answer' => 'went',
        'points' => 10,
    ]);

    $quiz = Quiz::factory()->create([
        'course_id' => $course->id,
        'max_attempts' => 1,
        'passing_score' => 70,
    ]);

    $quiz->questions()->sync([
        $qListening->id => ['sort_order' => 1],
        $qReading->id => ['sort_order' => 2],
        $qWriting->id => ['sort_order' => 3],
    ]);

    $this->actingAs($student->user)
        ->post(route('siswa.learning.quizzes.start', $quiz))
        ->assertRedirect();

    $attempt = QuizAttempt::query()->where('quiz_id', $quiz->id)->where('student_id', $student->id)->firstOrFail();

    $this->actingAs($student->user)
        ->post(route('siswa.learning.quiz.submit', $attempt), [
            'answers' => [
                $qListening->id => 'true',
                $qReading->id => 'A',
                $qWriting->id => 'WENT',
            ],
        ])
        ->assertRedirect(route('siswa.learning.quiz.result', $attempt));

    $attempt->refresh();
    expect((float) $attempt->score)->toBe(20.0);
    expect((float) $attempt->max_score)->toBe(30.0);
    expect(round((float) $attempt->percentage, 2))->toBe(66.67);

    $listeningScore = SkillScore::query()
        ->where('student_id', $student->id)
        ->where('course_id', $course->id)
        ->where('skill', EnglishSkill::Listening->value)
        ->value('average_score');
    $readingScore = SkillScore::query()
        ->where('student_id', $student->id)
        ->where('course_id', $course->id)
        ->where('skill', EnglishSkill::Reading->value)
        ->value('average_score');

    expect((float) $listeningScore)->toBe(100.0);
    expect((float) $readingScore)->toBe(0.0);

    $this->actingAs($student->user)
        ->post(route('siswa.learning.quizzes.start', $quiz))
        ->assertSessionHasErrors('quiz');

    $this->actingAs($student->user)->get(route('siswa.learning.index'))->assertOk();
    $this->actingAs($tutor->user)->get(route('learning.reports.student-skills', $student))->assertOk();
});
