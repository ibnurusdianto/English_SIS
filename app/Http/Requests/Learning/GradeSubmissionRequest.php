<?php

namespace App\Http\Requests\Learning;

use Illuminate\Foundation\Http\FormRequest;

class GradeSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {

        $submission = $this->route('submission');

        return $submission !== null && ($this->user()?->can('manage', $submission->assignment->course) ?? false);
    }

    public function rules(): array
    {

        $submission = $this->route('submission');
        $max = (float) $submission->assignment->max_score;

        return [
            'score' => ['required', 'numeric', 'min:0', "max:{$max}"],
            'feedback' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
