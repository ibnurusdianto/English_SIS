<?php

namespace App\Http\Requests\Rekap;

use App\Enums\GradeCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateGradeComponentRequest extends FormRequest
{
    public function authorize(): bool
    {

        $component = $this->route('gradeComponent');

        return $component !== null && ($this->user()?->can('manage', $component) ?? false);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'category' => ['required', Rule::in(array_column(GradeCategory::cases(), 'value'))],
            'weight' => ['required', 'numeric', 'min:0', 'max:100'],
            'max_score' => ['required', 'numeric', 'min:1', 'max:1000'],
            'assessed_at' => ['nullable', 'date'],
            'sort_order' => ['required', 'integer', 'min:1', 'max:500'],
        ];
    }
}
