<?php

namespace App\Http\Requests;

class AssignExpenseCategoryRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'expense_id' => ['required','integer','exists:school_expenses,id'],
            'category' => ['required','integer','exists:categories,id'],
        ];
    }
}


