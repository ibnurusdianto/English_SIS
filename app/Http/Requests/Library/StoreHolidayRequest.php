<?php

namespace App\Http\Requests\Library;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreHolidayRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-library') || ($this->user()?->can('manage-settings') ?? false);
    }

    public function rules(): array
    {
        return [
            'holiday_date' => ['required', 'date', Rule::unique('holidays', 'holiday_date')],
            'name' => ['required', 'string', 'max:150'],
        ];
    }
}
