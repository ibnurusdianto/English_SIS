<?php

namespace App\Http\Requests\Admin;

use App\Enums\EnrollmentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEnrollmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-enrollments') ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(array_column(EnrollmentStatus::cases(), 'value'))],
            'notes' => ['nullable', 'string', 'max:255'],
        ];
    }
}
