<?php

namespace App\Http\Requests;

class StoreExpenseRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'date' => ['required','date'],
            'vendor_id' => ['required','integer','exists:school_vendors,id'],
            'category' => ['required','integer','exists:categories,id'],
            'method' => ['required','string'],
            'bank_account' => ['required','integer','exists:school_accounts,id'],
//            'currency' => ['required','string'],
            'amount' => ['required','numeric','min:0.01'],
            'reference' => ['nullable','string'],
            'notes' => ['nullable','string'],
            'receipt' => ['sometimes','file','mimetypes:image/png,image/jpeg,application/pdf','max:5120'],
        ];
    }
}


