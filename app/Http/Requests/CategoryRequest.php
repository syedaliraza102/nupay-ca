<?php

namespace App\Http\Requests;

use App\Models\Category;

class CategoryRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'in:'.implode(',', Category::types())],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }
}


