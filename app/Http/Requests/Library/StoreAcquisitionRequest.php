<?php

namespace App\Http\Requests\Library;

use Illuminate\Foundation\Http\FormRequest;

class StoreAcquisitionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && ($this->user()->can('view-library-catalog') || $this->user()->can('manage-library'));
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'author' => ['required', 'string', 'max:150'],
            'isbn' => ['nullable', 'string', 'max:30'],
            'publisher' => ['nullable', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:100'],
            'reading_level' => ['required', 'string', 'max:30'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'estimated_price' => ['required', 'integer', 'min:0', 'max:10000000'],
            'reason' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
