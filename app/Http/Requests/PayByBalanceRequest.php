<?php

namespace App\Http\Requests;

class PayByBalanceRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }



    public function rules(): array
    {
        return [
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'amount' => ['required_without:pay_via_credit', 'numeric', 'min:0.01'],
            'date' => ['required_without:pay_via_credit', 'date'],
            'pay_via_credit' => ['sometimes','boolean'],
            'currency' => ['required_without:pay_via_credit', 'string', 'exists:currencies,code'],
            'bank_account' => ['required_without:pay_via_credit', 'integer', 'exists:school_accounts,id'],
        ];
    }
}


