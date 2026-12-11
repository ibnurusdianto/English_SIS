<?php

namespace App\Http\Requests\Announcement;

use App\Enums\AnnouncementScope;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string', 'max:5000'],
            'target_scope' => ['required', Rule::in(array_column(AnnouncementScope::cases(), 'value'))],
            'level_id' => [
                'nullable',
                Rule::exists('levels', 'id'),
                Rule::requiredIf(fn () => $this->input('target_scope') === AnnouncementScope::Level->value),
            ],
            'class_id' => [
                'nullable',
                Rule::exists('classes', 'id'),
                Rule::requiredIf(fn () => $this->input('target_scope') === AnnouncementScope::ClassRoom->value),
            ],
            'is_pinned' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
            'expires_at' => ['nullable', 'date'],
        ];
    }
}
