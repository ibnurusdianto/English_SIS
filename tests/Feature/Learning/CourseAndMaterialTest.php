<?php

use App\Enums\MaterialType;
use App\Enums\RoleName;
use App\Models\Classroom;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Level;
use App\Models\Material;
use App\Models\Module;
use App\Models\Student;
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

it('allows assigned tutor to manage course, modules, materials, and protects private audio route', function () {
    Storage::fake('local');

    $level = Level::factory()->create();
    $tutor = Tutor::factory()->create();
    $otherTutor = Tutor::factory()->create();
    $classroom = Classroom::factory()->create(['level_id' => $level->id, 'tutor_id' => $tutor->id]);

    $enrolledStudent = Student::factory()->create(['level_id' => $level->id]);
    Enrollment::factory()->create(['student_id' => $enrolledStudent->id, 'class_id' => $classroom->id]);

    $otherStudent = Student::factory()->create(['level_id' => $level->id]);

    $this->actingAs($otherTutor->user)->post(route('learning.courses.store'), [
        'class_id' => $classroom->id,
        'title' => 'Unauthorized Course',
        'sort_order' => 1,
    ])->assertForbidden();

    $this->actingAs($tutor->user)->post(route('learning.courses.store'), [
        'class_id' => $classroom->id,
        'title' => 'English Listening Mastery',
        'sort_order' => 1,
        'is_published' => 1,
    ])->assertRedirect();

    $course = Course::query()->firstOrFail();

    $this->actingAs($tutor->user)->post(route('learning.modules.store', $course), ['title' => 'Module A', 'sort_order' => 1])->assertRedirect();
    $this->actingAs($tutor->user)->post(route('learning.modules.store', $course), ['title' => 'Module B', 'sort_order' => 2])->assertRedirect();

    $modules = Module::query()->where('course_id', $course->id)->orderBy('sort_order')->get();
    $this->actingAs($tutor->user)->post(route('learning.modules.reorder', $course), [
        'ordered_ids' => [$modules[1]->id, $modules[0]->id],
    ])->assertRedirect();

    expect($modules[1]->fresh()->sort_order)->toBe(1);

    $audioFile = UploadedFile::fake()->create('dialogue.mp3', 200, 'audio/mpeg');
    $this->actingAs($tutor->user)->post(route('learning.materials.store', $modules[0]), [
        'title' => 'Listening Track 1',
        'type' => MaterialType::Audio->value,
        'audio' => $audioFile,
        'content' => '<p>Listen carefully.</p><script>alert(1)</script>',
        'is_published' => 1,
    ])->assertRedirect();

    $material = Material::query()->firstOrFail();
    expect($material->audio_path)->not->toBeNull();
    expect($material->content)->not->toContain('<script>');
    Storage::disk('local')->assertExists($material->audio_path);

    $this->actingAs($enrolledStudent->user)
        ->get(route('learning.files.material-audio', $material))
        ->assertOk();

    $this->actingAs($enrolledStudent->user)
        ->post(route('siswa.learning.materials.complete', $material))
        ->assertRedirect();

    $this->actingAs($enrolledStudent->user)
        ->get(route('siswa.learning.courses.show', $course))
        ->assertOk()
        ->assertSee('100%');

    $this->actingAs($otherStudent->user)
        ->get(route('learning.files.material-audio', $material))
        ->assertForbidden();
});
