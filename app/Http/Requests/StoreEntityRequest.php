<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEntityRequest extends FormRequest
{
    public function authorize(): bool
    {
        // The authorization is handled by the controller policy
        return true;
    }

    public function rules(): array
    {
        return [
            'name'      => 'required|string|max:150',
            'parent_id' => 'nullable|exists:entities,id',
            'email'     => 'required|email|max:150|unique:entities,email',
            'phone'     => 'nullable|string|max:20',
            'address'   => 'nullable|string',
            'city'      => 'nullable|string|max:100',
            'state'     => 'nullable|string|max:100',
            'country'   => 'nullable|string|max:100',
            'logo'      => 'nullable|string|max:255', // Or 'image' if uploading
            'status'    => 'nullable|in:active,inactive',
        ];
    }
}