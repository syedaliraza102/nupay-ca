<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SetSchoolDefaultCurrencyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'currency_id' => ['required', 'integer', 'exists:currencies,id'],
        ];
    }
}


