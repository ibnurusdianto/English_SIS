<?php

namespace App\Http\Requests\Library;

use App\Enums\WeedingAction;
use App\Enums\WeedingReason;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreWeedingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-library') ?? false;
    }

    public function rules(): array
    {
        return [
            'book_id' => ['required', 'integer', Rule::exists('books', 'id')],
            'weeding_date' => ['required', 'date'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'reason' => ['required', Rule::in(array_column(WeedingReason::cases(), 'value'))],
            'condition_note' => ['required', 'string', 'max:200'],
            'action' => ['required', Rule::in(array_column(WeedingAction::cases(), 'value'))],
            'batch_code' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
