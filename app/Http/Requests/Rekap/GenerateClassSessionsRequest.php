<?php

namespace App\Http\Requests\Rekap;

use App\Models\ClassSession;
use App\Models\Schedule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GenerateClassSessionsRequest extends FormRequest
{
    public function authorize(): bool
    {
        $schedule = Schedule::query()->with('classroom')->find($this->input('schedule_id'));

        return $schedule !== null
            && ($this->user()?->can('createForClassroom', [ClassSession::class, $schedule->classroom]) ?? false);
    }

    public function rules(): array
    {
        return [
            'schedule_id' => ['required', Rule::exists('schedules', 'id')],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ];
    }
}
