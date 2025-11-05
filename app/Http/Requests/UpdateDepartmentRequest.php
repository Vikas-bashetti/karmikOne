<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // 'sometimes' means only validate if the field is present in the request
            'name'        => 'sometimes|required|string|max:100',
            'description' => 'nullable|string|max:255',
            'status'      => 'sometimes|in:active,inactive',
        ];
    }
}