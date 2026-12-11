<?php

namespace Database\Seeders;

use App\Enums\EnglishSkill;
use App\Enums\MaterialType;
use App\Enums\QuestionDifficulty;
use App\Enums\QuestionType;
use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\Course;
use App\Models\Material;
use App\Models\Module;
use App\Models\QuestionBank;
use App\Models\Quiz;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PhaseThreeDemoSeeder extends Seeder
{
    public function run(): void
    {
        $classes = Classroom::query()->with('level')->orderBy('code')->get();

        foreach ($classes as $classroom) {
            $title = "Core English {$classroom->level->code} - {$classroom->name}";
            $course = Course::query()->updateOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'class_id' => $classroom->id,
                    'title' => $title,
                    'description' => "Materi terstruktur 4 skill Bahasa Inggris untuk kelas {$classroom->name}.",
                    'sort_order' => 1,
                    'is_published' => true,
                ]
            );

            $module1 = Module::query()->updateOrCreate(
                ['course_id' => $course->id, 'title' => 'Unit 1: Everyday English & Vocabulary'],
                ['description' => 'Pengenalan kosakata harian dan percakapan dasar.', 'sort_order' => 1, 'is_published' => true]
            );

            $module2 = Module::query()->updateOrCreate(
                ['course_id' => $course->id, 'title' => 'Unit 2: Grammar & Reading Comprehension'],
                ['description' => 'Latihan tata bahasa dan pemahaman bacaan.', 'sort_order' => 2, 'is_published' => true]
            );

            Material::query()->updateOrCreate(
                ['module_id' => $module1->id, 'title' => 'Panduan Kosakata Harian'],
                [
                    'type' => MaterialType::Text->value,
                    'content' => '<p>Pelajari ungkapan sapaan sehari-hari dalam Bahasa Inggris: <strong>Good morning</strong>, <em>How are you doing?</em>, dan respons sopan lainnya.</p>',
                    'duration_minutes' => 15,
                    'sort_order' => 1,
                    'is_published' => true,
                ]
            );

            Material::query()->updateOrCreate(
                ['module_id' => $module2->id, 'title' => 'Referensi Cambridge Learner Dictionary'],
                [
                    'type' => MaterialType::Link->value,
                    'external_url' => 'https://dictionary.cambridge.org/',
                    'duration_minutes' => 10,
                    'sort_order' => 1,
                    'is_published' => true,
                ]
            );

            $q1 = QuestionBank::query()->updateOrCreate(
                ['course_id' => $course->id, 'question_text' => 'Choose the correct form: They ___ English every Tuesday.'],
                [
                    'question_type' => QuestionType::MultipleChoice->value,
                    'skill' => EnglishSkill::Reading->value,
                    'difficulty' => QuestionDifficulty::Easy->value,
                    'options' => ['A' => 'studies', 'B' => 'study', 'C' => 'studying', 'D' => 'studied'],
                    'correct_answer' => 'B',
                    'points' => 10,
                    'explanation' => 'Subjek jamak "They" memakai verb dasar tanpa -s.',
                ]
            );

            $q2 = QuestionBank::query()->updateOrCreate(
                ['course_id' => $course->id, 'question_text' => 'The phrase "Nice to meet you" is used when greeting someone for the first time.'],
                [
                    'question_type' => QuestionType::TrueFalse->value,
                    'skill' => EnglishSkill::Listening->value,
                    'difficulty' => QuestionDifficulty::Easy->value,
                    'correct_answer' => 'true',
                    'points' => 10,
                    'explanation' => '"Nice to meet you" digunakan saat berkenalan pertama kali.',
                ]
            );

            $q3 = QuestionBank::query()->updateOrCreate(
                ['course_id' => $course->id, 'question_text' => 'Complete the sentence with past tense of "go": Yesterday I ___ to the library.'],
                [
                    'question_type' => QuestionType::ShortAnswer->value,
                    'skill' => EnglishSkill::Writing->value,
                    'difficulty' => QuestionDifficulty::Medium->value,
                    'correct_answer' => 'went',
                    'points' => 10,
                    'explanation' => 'Bentuk lampau (Verb 2) dari "go" adalah "went".',
                ]
            );

            $quiz = Quiz::query()->updateOrCreate(
                ['course_id' => $course->id, 'title' => 'Kuis Evaluasi Unit 1-2'],
                [
                    'module_id' => $module1->id,
                    'description' => 'Evaluasi singkat Reading, Listening, dan Writing.',
                    'duration_minutes' => 20,
                    'max_attempts' => 3,
                    'passing_score' => 70,
                    'is_published' => true,
                ]
            );

            $quiz->questions()->sync([
                $q1->id => ['sort_order' => 1],
                $q2->id => ['sort_order' => 2],
                $q3->id => ['sort_order' => 3],
            ]);

            Assignment::query()->updateOrCreate(
                ['course_id' => $course->id, 'title' => 'Tugas Speaking: Perkenalan Diri'],
                [
                    'module_id' => $module1->id,
                    'instructions' => 'Tuliskan skrip perkenalan diri 5 kalimat dalam Bahasa Inggris atau unggah rekaman/catatan.',
                    'skill' => EnglishSkill::Speaking->value,
                    'max_score' => 100,
                    'due_at' => now()->addDays(14),
                    'is_published' => true,
                ]
            );
        }
    }
}
