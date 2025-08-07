<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClientLoanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'amount' => 'required|numeric|gt:0',
            'interest_type' => 'required|string|in:PORCENTUAL,FIJO',
            'interest_percentage' => 'required|numeric|min:0',
            'interest_amount' => 'required|numeric|min:0',
            'total_amount' => 'required|numeric|gt:0',
            'start_date' => 'required|date',
            'frequency' => 'required|string',
            'payment_type' => 'required|string|in:MONTO,CANTIDAD',
            'payment_amount' => 'required|numeric|gt:0',
            'payment_quantity' => 'required|integer|min:1',
            'last_payment_amount' => 'nullable|numeric|min:0',
        ];
    }
}
