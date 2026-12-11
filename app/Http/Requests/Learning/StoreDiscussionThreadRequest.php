<?php

namespace App\Http\Requests\Learning;

use Illuminate\Foundation\Http\FormRequest;

class StoreDiscussionThreadRequest extends FormRequest
{
    public function authorize(): bool
    {

        $course = $this->route('course');

        return $course !== null && ($this->user()?->can('view', $course) ?? false);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string', 'max:5000'],
        ];
    }
}
