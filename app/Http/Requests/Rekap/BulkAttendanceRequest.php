<?php

namespace App\Http\Requests\Rekap;

use App\Enums\AttendanceStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BulkAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {

        $session = $this->route('classSession');

        return $session !== null && ($this->user()?->can('recordAttendance', $session) ?? false);
    }

    public function rules(): array
    {
        return [
            'attendances' => ['required', 'array', 'min:1'],
            'attendances.*.status' => ['required', Rule::in(array_column(AttendanceStatus::cases(), 'value'))],
            'attendances.*.note' => ['nullable', 'string', 'max:255'],
        ];
    }
}
