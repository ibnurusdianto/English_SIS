<?php

namespace App\Http\Requests\Learning;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {

        $assignment = $this->route('assignment');

        return $assignment !== null
            && $this->user()?->student !== null
            && ($this->user()?->can('view', $assignment->course) ?? false);
    }

    public function rules(): array
    {
        return [
            'answer_text' => ['nullable', 'string', 'max:20000', 'required_without_all:file,audio_recording'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,txt,jpg,jpeg,png,mp3,wav,ogg,m4a', 'max:10240', 'required_without_all:answer_text,audio_recording'],
            'audio_recording' => [
                'nullable',
                'file',
                'mimetypes:audio/webm,video/webm,audio/ogg,video/ogg,audio/mpeg,audio/mp3,audio/wav,audio/x-wav,audio/mp4',
                'max:15360',
                'required_without_all:answer_text,file',
            ],
        ];
    }
}
