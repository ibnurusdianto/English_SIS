<?php

namespace App\Http\Requests\Learning;

use App\Enums\QuestionDifficulty;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreVocabCardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['admin', 'tutor']) ?? false;
    }

    public function rules(): array
    {
        return [
            'level_id' => ['nullable', Rule::exists('levels', 'id')],
            'course_id' => ['nullable', Rule::exists('courses', 'id')],
            'word' => ['required', 'string', 'max:100'],
            'phonetic' => ['nullable', 'string', 'max:100'],
            'meaning_id' => ['required', 'string', 'max:255'],
            'example_sentence' => ['nullable', 'string', 'max:500'],
            'difficulty' => ['required', Rule::in(array_column(QuestionDifficulty::cases(), 'value'))],
        ];
    }
}
