<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ImportExcelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-students') ?? false;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(['students', 'members'])],
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ];
    }
}
