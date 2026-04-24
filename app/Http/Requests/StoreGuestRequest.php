<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreGuestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:150', Rule::unique('guests')->ignore($this->guest)],
            'phone' => ['required', 'string', 'max:20'],
            'nationality' => ['nullable', 'string', 'max:80'],
            'id_number' => ['required', 'string', 'max:50', Rule::unique('guests')->ignore($this->guest)],
        ];
    }
}
