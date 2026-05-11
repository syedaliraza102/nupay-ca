<?php

namespace App\Http\Requests;

class AllocateExpenseRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'expense_id' => ['required','integer','exists:school_expenses,id'],
            'category_id' => ['required','integer','exists:categories,id'],
            'vendor_id' => ['nullable','integer','exists:school_vendors,id','required_without:cash_on_hand'],
            'cash_on_hand' => ['sometimes'],
            'notes' => ['nullable','string'],
            'receipt' => ['sometimes','file','mimetypes:image/png,image/jpeg,application/pdf','max:5120'],
        ];
    }
}


