<?php

namespace App\Http\Requests\Admin;

use App\Enums\ClassroomStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClassroomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-classes') ?? false;
    }

    public function rules(): array
    {

        $classroom = $this->route('classroom');

        return [
            'code' => ['required', 'string', 'max:30', Rule::unique('classes', 'code')->ignore($classroom->id)],
            'name' => ['required', 'string', 'max:120'],
            'level_id' => ['required', Rule::exists('levels', 'id')],
            'tutor_id' => ['nullable', Rule::exists('tutors', 'id')],
            'academic_year' => ['required', 'string', 'max:20'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100'],
            'status' => ['required', Rule::in(array_column(ClassroomStatus::cases(), 'value'))],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
