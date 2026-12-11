<?php

namespace App\Http\Requests\Admin;

use App\Enums\GuardianRelationship;
use App\Enums\StudentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-students') ?? false;
    }

    public function rules(): array
    {

        $student = $this->route('student');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($student->user_id)],
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            'level_id' => ['required', Rule::exists('levels', 'id')],
            'student_code' => ['required', 'string', 'max:30', Rule::unique('students', 'student_code')->ignore($student->id)],
            'grade_label' => ['nullable', 'string', 'max:30'],
            'school_name' => ['nullable', 'string', 'max:150'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'status' => ['required', Rule::in(array_column(StudentStatus::cases(), 'value'))],
            'joined_at' => ['nullable', 'date'],

            'guardian_id' => ['nullable', Rule::exists('guardians', 'id')],
            'relationship' => ['nullable', Rule::in(array_column(GuardianRelationship::cases(), 'value'))],
        ];
    }
}
