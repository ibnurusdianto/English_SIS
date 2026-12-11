<?php

namespace App\Http\Requests\Library;

use App\Enums\AcquisitionStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TransitionAcquisitionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-library') ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(array_column(AcquisitionStatus::cases(), 'value'))],
            'supplier' => ['nullable', 'string', 'max:150'],
            'expected_date' => ['nullable', 'date'],
            'review_note' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
