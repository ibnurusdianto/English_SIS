<?php

namespace App\Http\Requests\Rekap;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTutorSelfieGpsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->tutor !== null;
    }

    public function rules(): array
    {
        return [
            'class_session_id' => ['nullable', Rule::exists('class_sessions', 'id')],
            'selfie' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}
