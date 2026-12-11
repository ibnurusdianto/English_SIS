<?php

namespace App\Http\Requests\Learning;

use Illuminate\Foundation\Http\FormRequest;

class StoreDiscussionPostRequest extends FormRequest
{
    public function authorize(): bool
    {

        $thread = $this->route('thread');

        return $thread !== null && ! $thread->is_locked && ($this->user()?->can('view', $thread) ?? false);
    }

    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'max:3000'],
        ];
    }
}
