<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreExchangeRatesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'selected_date' => ['required', 'date'],
            'rates' => ['required', 'array'],
            'rates.*' => ['nullable', 'numeric', 'gt:0'],
        ];
    }
}


