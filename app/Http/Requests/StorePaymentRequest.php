<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reservation_id' => ['required', 'exists:reservations,id'],
            'amount_paid' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', Rule::in(['cash', 'card', 'mobile_money', 'bank_transfer'])],
            'payment_date' => ['required', 'date'],
            'reference_number' => ['nullable', 'max:60', Rule::unique('payments')->ignore($this->payment)],
            'notes' => ['nullable', 'string'],
        ];
    }
}
