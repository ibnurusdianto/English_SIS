<?php

namespace App\Http\Requests\Library;

use Illuminate\Foundation\Http\FormRequest;

class WaiveFineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-library') ?? false;
    }

    public function rules(): array
    {
        return [
            'waived_reason' => ['required', 'string', 'min:5', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'waived_reason.required' => 'Alasan penghapusan denda wajib diisi.',
            'waived_reason.min' => 'Alasan penghapusan denda minimal 5 karakter.',
        ];
    }
}
