<?php

namespace Database\Factories;

use App\Enums\EnglishSkill;
use App\Enums\QuestionDifficulty;
use App\Enums\QuestionType;
use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuestionBankFactory extends Factory
{
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'question_type' => QuestionType::MultipleChoice->value,
            'skill' => EnglishSkill::Reading->value,
            'difficulty' => QuestionDifficulty::Easy->value,
            'question_text' => 'Choose the correct verb: She ___ to school every day.',
            'options' => [
                'A' => 'go',
                'B' => 'goes',
                'C' => 'going',
                'D' => 'gone',
            ],
            'correct_answer' => 'B',
            'audio_path' => null,
            'audio_name' => null,
            'points' => 10,
            'explanation' => 'Subjek tunggal "She" menggunakan verb+s pada Simple Present.',
            'created_by' => null,
        ];
    }
}
