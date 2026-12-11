<?php

namespace App\Http\Requests\Rekap;

use Illuminate\Foundation\Http\FormRequest;

class BulkGradeRequest extends FormRequest
{
    public function authorize(): bool
    {

        $component = $this->route('gradeComponent');

        return $component !== null && ($this->user()?->can('manage', $component) ?? false);
    }

    public function rules(): array
    {
        return [
            'grades' => ['required', 'array', 'min:1'],
            'grades.*.score' => ['nullable', 'numeric', 'min:0'],
            'grades.*.notes' => ['nullable', 'string', 'max:255'],
        ];
    }
}
