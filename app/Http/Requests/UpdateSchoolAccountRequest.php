<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\SchoolAccount;

class UpdateSchoolAccountRequest extends BaseRequest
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
            //
            'account_id' => 'required',
            'edit_bank_account_name' => 'sometimes|string|max:255',
            'edit_bank_diplay_name' => 'required|string|max:255',
            'bank_account_password' => 'sometimes|nullable|string|min:4|max:100',
            // 'edit_bank_account_name' => ['sometimes', 'nullable', 'string', 'max:255'],
            // 'edit_bank_diplay_name' => ['required', 'nullable', 'string', 'max:255'],
        ];
    }
}


