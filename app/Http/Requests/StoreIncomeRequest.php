<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreIncomeRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'date' => ['required','date'],
            'payer_name' => ['required','string','max:191'],
            'category' => ['required','integer','exists:categories,id'],
            'method' => ['required','string'],
            'currency' => ['required','string','max:3'],
            'amount' => ['required','numeric','min:0.01'],
            'reason' => ['required','string','max:500'],
            'receipt' => ['required','file','mimetypes:image/png,image/jpeg,application/pdf','max:5120'],
        ];
    }
}


