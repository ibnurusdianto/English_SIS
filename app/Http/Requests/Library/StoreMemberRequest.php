<?php

namespace App\Http\Requests\Library;

use App\Enums\MemberType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-library') ?? false;
    }

    public function rules(): array
    {
        return [
            'member_type' => ['required', Rule::in(array_column(MemberType::cases(), 'value'))],
            'student_id' => ['required_if:member_type,siswa', 'nullable', Rule::exists('students', 'id')],
            'tutor_id' => ['required_if:member_type,tutor', 'nullable', Rule::exists('tutors', 'id')],
            'member_code' => ['nullable', 'string', 'max:30', Rule::unique('members', 'member_code')],
            'joined_at' => ['required', 'date'],
            'max_loans_override' => ['nullable', 'integer', 'min:1', 'max:20'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
