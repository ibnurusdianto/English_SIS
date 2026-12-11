<?php

namespace App\Http\Requests\Admin;

use App\Enums\EnrollmentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEnrollmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-enrollments') ?? false;
    }

    public function rules(): array
    {
        return [
            'student_id' => ['required', Rule::exists('students', 'id')],
            'class_id' => ['required', Rule::exists('classes', 'id')],
            'enrolled_at' => ['required', 'date'],
            'status' => ['required', Rule::in(array_column(EnrollmentStatus::cases(), 'value'))],
            'notes' => ['nullable', 'string', 'max:255'],
        ];
    }
}
