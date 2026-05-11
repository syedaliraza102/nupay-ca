<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCurrencyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $currencyParam = $this->route('currency');
        $currencyId = is_object($currencyParam) ? $currencyParam->id : $currencyParam;

        return [
            'code' => ['required', 'string', 'max:10', Rule::unique('currencies', 'code')->ignore($currencyId)],
            'name' => ['required', 'string', 'max:255'],
            'symbol' => ['required', 'string', 'max:16'],
            'symbol_position' => ['sometimes', 'in:left,right'],
            'is_active' => ['sometimes', 'boolean'],
            'is_default' => ['sometimes', 'boolean'],
        ];
    }
}


