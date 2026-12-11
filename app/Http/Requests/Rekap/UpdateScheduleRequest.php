<?php

namespace App\Http\Requests\Rekap;

use App\Enums\DayOfWeek;
use App\Enums\DeliveryMode;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-schedules') ?? false;
    }

    public function rules(): array
    {
        return [
            'class_id' => ['required', Rule::exists('classes', 'id')],
            'tutor_id' => ['nullable', Rule::exists('tutors', 'id')],
            'day_of_week' => ['required', 'integer', Rule::in(array_column(DayOfWeek::cases(), 'value'))],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'delivery_mode' => ['required', Rule::in(array_column(DeliveryMode::cases(), 'value'))],
            'room' => ['nullable', 'string', 'max:100', Rule::requiredIf(fn () => $this->input('delivery_mode') === DeliveryMode::Offline->value)],
            'meeting_count' => ['required', 'integer', 'min:1', 'max:100'],
            'notes' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
