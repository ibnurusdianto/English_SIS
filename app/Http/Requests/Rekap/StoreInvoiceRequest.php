<?php

namespace App\Http\Requests\Rekap;

use App\Enums\BillType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-billing') ?? false;
    }

    public function rules(): array
    {
        return [
            'student_id' => ['required', Rule::exists('students', 'id')],
            'classroom_id' => ['nullable', Rule::exists('classes', 'id')],
            'bill_type' => ['required', Rule::in(array_column(BillType::cases(), 'value'))],
            'title' => ['required', 'string', 'max:180'],
            'billing_period' => ['nullable', 'string', 'max:30'],
            'amount' => ['required', 'integer', 'min:1000', 'max:100000000'],
            'due_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
