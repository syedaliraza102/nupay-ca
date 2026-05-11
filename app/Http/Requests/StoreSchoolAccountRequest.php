<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\SchoolAccount;

class StoreSchoolAccountRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $types = [
            SchoolAccount::TYPE_ACCOUNT,
            SchoolAccount::TYPE_UNDEPOSITED_FUNDS,
            SchoolAccount::TYPE_CASH_ON_HAND,
        ];

        return [
            'school_id' => ['required', 'string'],
            'account_type' => ['required', 'string', 'in:'.implode(',', $types)],

            // Bank account fields
            'bank_account_name' => ['required_if:account_type,'.SchoolAccount::TYPE_ACCOUNT, 'nullable', 'string', 'max:255'],
            'bank_diplay_name' => ['required_if:account_type,'.SchoolAccount::TYPE_ACCOUNT, 'nullable', 'string', 'max:255'],
            'bank_account_no' => ['required_if:account_type,'.SchoolAccount::TYPE_ACCOUNT, 'nullable', 'string', 'max:255'],
            'bank_account_password' => ['sometimes', 'nullable', 'string', 'min:4', 'max:100'],
            'bank_currency' => ['required_if:account_type,'.SchoolAccount::TYPE_ACCOUNT, 'nullable', 'integer', 'exists:currencies,id'],

            // Undeposited funds fields
            'undeposited_account_name' => ['required_if:account_type,'.SchoolAccount::TYPE_UNDEPOSITED_FUNDS, 'nullable', 'string', 'max:255'],
            'undeposited_currency' => ['required_if:account_type,'.SchoolAccount::TYPE_UNDEPOSITED_FUNDS, 'nullable', 'integer', 'exists:currencies,id'],

            // Cash on hand fields
            'cash_account_name' => ['required_if:account_type,'.SchoolAccount::TYPE_CASH_ON_HAND, 'nullable', 'string', 'max:255'],
            'cash_currency' => ['required_if:account_type,'.SchoolAccount::TYPE_CASH_ON_HAND, 'nullable', 'integer', 'exists:currencies,id'],
        ];
    }
}


