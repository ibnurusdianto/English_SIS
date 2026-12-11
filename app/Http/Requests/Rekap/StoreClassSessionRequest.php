<?php

namespace App\Http\Requests\Rekap;

use App\Enums\ClassSessionStatus;
use App\Enums\DeliveryMode;
use App\Models\Classroom;
use App\Models\ClassSession;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreClassSessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $classroom = Classroom::query()->find($this->input('class_id'));

        return $classroom !== null && ($this->user()?->can('createForClassroom', [ClassSession::class, $classroom]) ?? false);
    }

    public function rules(): array
    {
        return [
            'class_id' => ['required', Rule::exists('classes', 'id')],
            'tutor_id' => ['nullable', Rule::exists('tutors', 'id')],
            'meeting_number' => ['nullable', 'integer', 'min:1', 'max:500'],
            'session_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'delivery_mode' => ['required', Rule::in(array_column(DeliveryMode::cases(), 'value'))],
            'room' => ['nullable', 'string', 'max:100'],
            'live_meeting_url' => ['nullable', 'url', 'max:500'],
            'topic' => ['nullable', 'string', 'max:200'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', Rule::in(array_column(ClassSessionStatus::cases(), 'value'))],
        ];
    }
}
