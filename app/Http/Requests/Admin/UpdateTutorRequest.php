<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateTutorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-tutors') ?? false;
    }

    public function rules(): array
    {

        $tutor = $this->route('tutor');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($tutor->user_id)],
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'employee_code' => ['required', 'string', 'max:30', Rule::unique('tutors', 'employee_code')->ignore($tutor->id)],
            'phone' => ['nullable', 'string', 'max:25'],
            'specialization' => ['nullable', 'string', 'max:150'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
