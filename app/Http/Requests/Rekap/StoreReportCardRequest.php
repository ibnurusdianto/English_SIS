<?php

namespace App\Http\Requests\Rekap;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReportCardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['admin', 'tutor']) ?? false;
    }

    public function rules(): array
    {
        return [
            'student_id' => ['required', Rule::exists('students', 'id')],
            'classroom_id' => ['nullable', Rule::exists('classes', 'id')],
            'period_label' => ['required', 'string', 'max:80'],
            'academic_year' => ['required', 'string', 'max:20'],
            'tutor_comment' => ['nullable', 'string', 'max:2000'],
            'publish' => ['nullable', 'boolean'],
        ];
    }
}
