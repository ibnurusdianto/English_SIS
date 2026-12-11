<?php

namespace App\Http\Requests\Learning;

use App\Enums\EnglishSkill;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {

        $course = $this->route('course');

        return $course !== null && ($this->user()?->can('manage', $course) ?? false);
    }

    public function rules(): array
    {

        $course = $this->route('course');

        return [
            'module_id' => ['nullable', Rule::exists('modules', 'id')->where('course_id', $course->id)],
            'title' => ['required', 'string', 'max:180'],
            'instructions' => ['nullable', 'string', 'max:5000'],
            'skill' => ['required', Rule::in(array_column(EnglishSkill::cases(), 'value'))],
            'max_score' => ['required', 'numeric', 'min:1', 'max:1000'],
            'due_at' => ['nullable', 'date'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,txt,jpg,jpeg,png,mp3,wav,ogg', 'max:10240'],
            'is_published' => ['sometimes', 'boolean'],
        ];
    }
}
