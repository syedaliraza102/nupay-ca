<?php

namespace App\Http\Requests;

class UpdateVendorRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'name' => ['required','string','max:191'],
            'description' => ['nullable','string'],
            'address' => ['nullable','string','max:255'],
            'cell_number' => ['nullable','string','max:50'],
        ];
    }
}


