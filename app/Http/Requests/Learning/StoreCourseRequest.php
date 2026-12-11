<?php

namespace App\Http\Requests\Learning;

use App\Models\Classroom;
use App\Models\Course;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        $classroom = Classroom::query()->find($this->input('class_id'));

        return $classroom !== null && ($this->user()?->can('manageForClassroom', [Course::class, $classroom]) ?? false);
    }

    public function rules(): array
    {
        return [
            'class_id' => ['required', Rule::exists('classes', 'id')],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['required', 'integer', 'min:1', 'max:500'],
            'is_published' => ['sometimes', 'boolean'],
        ];
    }
}
