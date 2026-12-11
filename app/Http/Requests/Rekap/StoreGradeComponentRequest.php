<?php

namespace App\Http\Requests\Rekap;

use App\Enums\GradeCategory;
use App\Models\Classroom;
use App\Models\GradeComponent;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreGradeComponentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $classroom = Classroom::query()->find($this->input('class_id'));

        return $classroom !== null && ($this->user()?->can('manageForClassroom', [GradeComponent::class, $classroom]) ?? false);
    }

    public function rules(): array
    {
        return [
            'class_id' => ['required', Rule::exists('classes', 'id')],
            'name' => ['required', 'string', 'max:100'],
            'category' => ['required', Rule::in(array_column(GradeCategory::cases(), 'value'))],
            'weight' => ['required', 'numeric', 'min:0', 'max:100'],
            'max_score' => ['required', 'numeric', 'min:1', 'max:1000'],
            'assessed_at' => ['nullable', 'date'],
            'sort_order' => ['required', 'integer', 'min:1', 'max:500'],
        ];
    }
}
