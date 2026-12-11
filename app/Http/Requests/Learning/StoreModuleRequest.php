<?php

namespace App\Http\Requests\Learning;

use Illuminate\Foundation\Http\FormRequest;

class StoreModuleRequest extends FormRequest
{
    public function authorize(): bool
    {

        $course = $this->route('course');

        return $course !== null && ($this->user()?->can('manage', $course) ?? false);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:1', 'max:500'],
            'is_published' => ['sometimes', 'boolean'],
        ];
    }
}
