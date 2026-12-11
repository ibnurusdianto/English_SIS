<?php

namespace App\Http\Requests\Admin;

use App\Enums\GuardianRelationship;
use App\Enums\StudentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-students') ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'confirmed', Password::min(8)],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            'level_id' => ['required', Rule::exists('levels', 'id')],
            'student_code' => ['nullable', 'string', 'max:30', Rule::unique('students', 'student_code')],
            'grade_label' => ['nullable', 'string', 'max:30'],
            'school_name' => ['nullable', 'string', 'max:150'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'status' => ['required', Rule::in(array_column(StudentStatus::cases(), 'value'))],
            'joined_at' => ['nullable', 'date'],

            'guardian_mode' => ['required', Rule::in(['none', 'existing', 'new'])],
            'guardian_id' => ['required_if:guardian_mode,existing', 'nullable', Rule::exists('guardians', 'id')],
            'relationship' => ['nullable', Rule::in(array_column(GuardianRelationship::cases(), 'value'))],

            'guardian_name' => ['required_if:guardian_mode,new', 'nullable', 'string', 'max:255'],
            'guardian_email' => ['required_if:guardian_mode,new', 'nullable', 'email', 'max:255', Rule::unique('users', 'email')],
            'guardian_password' => ['required_if:guardian_mode,new', 'nullable', Password::min(8)],
            'guardian_phone' => ['nullable', 'string', 'max:25'],
            'guardian_occupation' => ['nullable', 'string', 'max:100'],

            'class_id' => ['nullable', Rule::exists('classes', 'id')],
        ];
    }
}
