<?php

namespace App\Http\Requests\Dashboard\Category;

use Illuminate\Foundation\Http\FormRequest;

class HallRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $hallId = optional($this->route('hall'))->id;

        $commonRules = [
            'added_by' => 'sometimes|nullable|exists:users,id',
            'pending_vendor_id' => 'sometimes|nullable|exists:pending_vendors,id',
            'sport_type' => 'required|array',
            'sport_type.*.sport_type' => 'required|string|in:football,paddle',
            'sport_type.*.name_ar' => 'required|string|max:255',
            'sport_type.*.name_en' => 'required|string|max:255',
            'sport_type.*.price' => 'required|numeric|min:0',
        ];

        return $commonRules;
    }
}
