<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSchoolAccountsRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'school_id' => ['required', 'string'],
            'primary_account' => ['nullable', 'string', 'max:255'],
            'primary_bank' => ['nullable', 'string', 'max:255'],
            'local_bank' => ['nullable', 'string', 'max:255'],
            'local_account' => ['nullable', 'string', 'max:255'],
            'savings_bank' => ['nullable', 'string', 'max:255'],
            'savings_account' => ['nullable', 'string', 'max:255'],
            'cash_hand_bank' => ['nullable', 'string', 'max:255'],
            'cash_hand_account' => ['nullable', 'string', 'max:255'],
        ];
    }
}


