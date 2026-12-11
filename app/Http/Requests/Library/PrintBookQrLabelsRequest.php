<?php

namespace App\Http\Requests\Library;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PrintBookQrLabelsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-library') ?? false;
    }

    public function rules(): array
    {
        return [
            'book_ids' => ['required', 'array', 'min:1'],
            'book_ids.*' => ['integer', Rule::exists('books', 'id')],
            'layout' => ['required', Rule::in(['3x7', '4x10'])],
            'copies' => ['required', 'integer', 'min:1', 'max:20'],
        ];
    }
}
