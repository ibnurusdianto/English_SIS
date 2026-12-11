<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAttendanceSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-settings') ?? false;
    }

    public function rules(): array
    {
        return [
            'gps_center_latitude' => ['required', 'numeric', 'between:-90,90'],
            'gps_center_longitude' => ['required', 'numeric', 'between:-180,180'],
            'gps_allowed_radius_meters' => ['required', 'integer', 'min:10', 'max:10000'],
            'gps_require_within_radius' => ['nullable', 'boolean'],
        ];
    }
}
