<?php

namespace App\Http\Requests\Learning;

use App\Enums\EnglishSkill;
use App\Enums\QuestionDifficulty;
use App\Enums\QuestionType;
use App\Models\Course;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {

        $course = $this->route('course') ?? Course::query()->find($this->input('course_id'));

        return $course !== null && ($this->user()?->can('manage', $course) ?? false);
    }

    public function rules(): array
    {
        return [
            'question_type' => ['required', Rule::in(array_column(QuestionType::cases(), 'value'))],
            'skill' => ['required', Rule::in(array_column(EnglishSkill::cases(), 'value'))],
            'difficulty' => ['required', Rule::in(array_column(QuestionDifficulty::cases(), 'value'))],
            'question_text' => ['required', 'string', 'max:5000'],
            'options' => ['nullable', 'array'],
            'options.A' => ['nullable', 'string', 'max:500'],
            'options.B' => ['nullable', 'string', 'max:500'],
            'options.C' => ['nullable', 'string', 'max:500'],
            'options.D' => ['nullable', 'string', 'max:500'],
            'correct_answer' => ['required', 'string', 'max:500'],
            'audio' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a,aac', 'max:15360'],
            'points' => ['required', 'numeric', 'min:1', 'max:1000'],
            'explanation' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
