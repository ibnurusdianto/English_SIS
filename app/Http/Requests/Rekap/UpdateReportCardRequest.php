<?php

namespace App\Http\Requests\Rekap;

use Illuminate\Foundation\Http\FormRequest;

class UpdateReportCardRequest extends FormRequest
{
    public function authorize(): bool
    {

        $reportCard = $this->route('reportCard');

        return $reportCard !== null && ($this->user()?->can('manage', $reportCard) ?? false);
    }

    public function rules(): array
    {
        return [
            'period_label' => ['required', 'string', 'max:80'],
            'academic_year' => ['required', 'string', 'max:20'],
            'tutor_comment' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
