<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CashCountRequest extends FormRequest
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
            'from' => 'required|date',
            'to' => 'required|date|after_or_equal:from',
            'user_id' => 'nullable',
            'total_to_pay' => 'required|numeric|gt:0',
            'total_paid' => 'required|numeric|gt:0',
            'denominations' => 'required|array',
            'payments_count' => 'required|integer|min:1',
        ];
    }

    public function attributes(): array
    {
        return [
            'total_to_pay' => 'total a arquear',
            'total_paid' => 'total arqueado'
        ];
    }
}
