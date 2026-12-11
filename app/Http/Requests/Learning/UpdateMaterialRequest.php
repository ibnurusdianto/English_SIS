<?php

namespace App\Http\Requests\Learning;

use App\Enums\MaterialType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMaterialRequest extends FormRequest
{
    public function authorize(): bool
    {

        $material = $this->route('material');

        return $material !== null && ($this->user()?->can('manage', $material->module->course) ?? false);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'type' => ['required', Rule::in(array_column(MaterialType::cases(), 'value'))],
            'content' => ['nullable', 'string', 'max:50000'],
            'external_url' => ['nullable', 'url', 'max:500'],
            'video_url' => [
                'nullable',
                'url',
                'max:500',
                'regex:~^https?://(www\.)?(youtube\.com/(watch\?v=|embed/)|youtu\.be/)[a-zA-Z0-9_-]{11}~',
            ],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,txt,jpg,jpeg,png', 'max:10240'],
            'audio' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a,aac', 'max:15360'],
            'duration_minutes' => ['nullable', 'integer', 'min:1', 'max:600'],
            'sort_order' => ['nullable', 'integer', 'min:1', 'max:500'],
            'is_published' => ['sometimes', 'boolean'],
        ];
    }
}
