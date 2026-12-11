<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SendWhatsAppRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-settings') ?? false;
    }

    public function rules(): array
    {
        return [
            'recipient' => ['required', 'string', 'min:8', 'max:30'],
            'message' => ['required', 'string', 'max:1000'],
        ];
    }
}
