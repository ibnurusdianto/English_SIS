<?php

namespace App\Http\Requests\Learning;

use App\Enums\MaterialType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMaterialRequest extends FormRequest
{
    public function authorize(): bool
    {

        $module = $this->route('module');

        return $module !== null && ($this->user()?->can('manage', $module->course) ?? false);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'type' => ['required', Rule::in(array_column(MaterialType::cases(), 'value'))],
            'content' => ['nullable', 'string', 'max:50000'],
            'external_url' => ['nullable', 'url', 'max:500', Rule::requiredIf(fn () => $this->input('type') === MaterialType::Link->value)],
            'video_url' => [
                'nullable',
                'url',
                'max:500',
                'regex:~^https?://(www\.)?(youtube\.com/(watch\?v=|embed/)|youtu\.be/)[a-zA-Z0-9_-]{11}~',
                Rule::requiredIf(fn () => $this->input('type') === MaterialType::Video->value),
            ],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,txt,jpg,jpeg,png', 'max:10240'],
            'audio' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a,aac', 'max:15360', Rule::requiredIf(fn () => $this->input('type') === MaterialType::Audio->value)],
            'duration_minutes' => ['nullable', 'integer', 'min:1', 'max:600'],
            'sort_order' => ['nullable', 'integer', 'min:1', 'max:500'],
            'is_published' => ['sometimes', 'boolean'],
        ];
    }
}
