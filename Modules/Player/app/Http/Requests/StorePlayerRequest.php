<?php

namespace Modules\Player\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePlayerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Set to false and add policies if needed
    }

    public function rules(): array
    {
        return [
            'full_name' => 'required|string|max:100',
            'dob' => 'required|date|before:-18 years',
            'gender' => ['required', Rule::in(['male', 'female', 'other'])],
            'position' => 'required|string|in:goalkeeper,forward,defender',
            'club_id' => 'required|exists:clubs,id',
            'federation_id' => 'required|exists:federations,id'
        ];
    }

    public function messages(): array
    {
        return [
            'dob.before' => 'Player must be at least 18 years old',
        ];
    }
}
