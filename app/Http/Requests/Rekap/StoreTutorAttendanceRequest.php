<?php

namespace App\Http\Requests\Rekap;

use App\Enums\AttendanceStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTutorAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'tutor_id' => ['required', Rule::exists('tutors', 'id')],
            'class_session_id' => ['nullable', Rule::exists('class_sessions', 'id')],
            'attendance_date' => ['required', 'date'],
            'status' => ['required', Rule::in(array_column(AttendanceStatus::cases(), 'value'))],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}
