<?php

namespace App\Http\Requests;

class AssignIncomeCategoryRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'income_id' => ['required','string'],
            'category' => ['required','integer','exists:categories,id'],
        ];
    }
}


