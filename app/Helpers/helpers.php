<?php

use App\Models\SchoolAccount;
use App\Models\SchoolExpense;
use App\Models\User;
use App\Models\Invoice;
use App\Models\Transaction;

if (!function_exists('getTotalAmount')) {
    function getTotalAmount($account_no, $type = 'credit')
    {
        $amount = Transaction::where('account_number', $account_no)->where('type', $type)->sum('amount');
        return $amount;
    }
}

if (!function_exists('getTotalAmountForCashInHand')) {
    function getTotalAmountForCashInHand($account_id)
    {
        $account = SchoolAccount::with('currency')->find($account_id);
        $currencyCode = strtoupper($account->currency->code) ?? 'USD';
        $expenses = SchoolExpense::where('school_account_id', $account_id)->where('status', SchoolExpense::STATUS_CASH_IN_HAND)->get();
        $expensesDeducted = SchoolExpense::where('school_account_id', $account_id)->where('status', SchoolExpense::STATUS_DONE)->where('source', SchoolExpense::SOURCE_MANUAL)->get();
        $totalAmount = 0;
        foreach ($expenses as $expense) {
            if ($expense->fx_to_code === null || strtoupper($expense->fx_to_code) === $currencyCode) {
                $totalAmount += $expense->amount;
            }else if(strtoupper($expense->fx_from_code) === $currencyCode){
                $totalAmount += $expense->original_amount;
            }
        }
        foreach ($expensesDeducted as $expense) {
            if ($expense->fx_to_code === null || strtoupper($expense->fx_to_code) === $currencyCode) {
                $totalAmount -= $expense->amount;
            }else if(strtoupper($expense->fx_from_code) === $currencyCode){
                $totalAmount -= $expense->original_amount;
            }
        }
        return $totalAmount;
    }
}


/**
 * Generate a unique invoice code like: invoice-{schoolId}-{NN}-{YYYY}
 * Returns an array with `code` and the parsed parts for convenience.
 */
if (!function_exists('generateInvoiceUniqueCode')) {
    function generateInvoiceUniqueCode(int $schoolId): array
    {
        $year = (int)date('Y');
        $prefix = "Inv-{$schoolId}-";
        $yearSuffix = "-{$year}";

        $characters = '0123456789abcdefghijkmnprstuvwxyz';
        $length = random_int(2, 3);
        $uniquePart = '';

        for ($i = 0; $i < $length; $i++) {
            $uniquePart .= $characters[random_int(0, strlen($characters) - 1)];
        }

        $code = "{$prefix}{$uniquePart}{$yearSuffix}";
        if (Invoice::where('code', $code)->exists()) {
           return generateInvoiceUniqueCode($schoolId);
        }

        return [
            'code' => $code,
            'name' => 'Inv',
            'school_id' => $schoolId,
            'number' => $uniquePart,
            'year' => $year,
        ];
    }

}


/**
 * Parse codes like Inv-12-03-2025 into its parts.
 * Returns: [name, school_id, number, year]
 */
if (!function_exists('parseInvoiceCode')) {
    function parseInvoiceCode(string $code): array
    {
        $parts = explode('-', trim($code));

        $result['name'] = $parts[0] ?? null;
        $result['school_id'] = isset($parts[1]) && ctype_digit($parts[1]) ? (int)$parts[1] : null;
        $result['number'] = $parts[2] ?? null;
        $result['year'] = isset($parts[3]) && ctype_digit($parts[3]) ? (int)$parts[3] : null;

        return $result;
    }

}

/**
 * Generate student invoice code like: {firstname}-{student_id}-{invoice_id}-{5random}-{invoice_code}
 */
if (!function_exists('generateStudentInvoiceCode')) {
    function generateStudentInvoiceCode(string $studentFirstName, int $invoiceId, string $admissionNo): string
    {
        $cleanFirstName = strtolower(preg_replace('/[^a-z0-9]/i', '', $studentFirstName));

        do {
            $characters = '0123456789abcdefghijkmnprstuvwxyz';
            $length = random_int(2, 4);
            $uniquePart = '';

            for ($i = 0; $i < $length; $i++) {
                $uniquePart .= $characters[random_int(0, strlen($characters) - 1)];
            }
            $code = "{$cleanFirstName}-{$admissionNo}-{$invoiceId}-{$uniquePart}";
            $exists = \App\Models\InvoiceStudent::where('code', $code)->exists();
        } while ($exists);

        return $code;
    }
}

/**
 * Parse student invoice code like: {firstname}-{student_id}-{invoice_id}-{5random}-{invoice_code}
 */
if (!function_exists('parseStudentInvoiceCode')) {
    function parseStudentInvoiceCode(string $code): array
    {
        $parts = explode('-', trim($code));
        $result = [
            'firstname' => $parts[0] ?? null,
            'admission_no' => $parts[1] ?? null,
            'invoice_id' => isset($parts[2]) && ctype_digit($parts[2]) ? (int)$parts[2] : null,
            'random' => $parts[3] ?? null,
        ];

        return $result;
    }
}
if(!function_exists('getCurrentSessionExternalId')){
    function getCurrentSessionExternalId()
    {
        $currentSessionId = session('current_session_id');
        if ($currentSessionId) {
            $session = \App\Models\SchoolSession::find($currentSessionId);
            return $session ? $session->external_id : null;
        }
        return null;
    }
}
if (!function_exists('userCanDirect')) {
    function userCanDirect(User $user, string $permission): bool
    {
        return $user->hasRole(User::ROLE_ADMIN)
            || $user->getDirectPermissions()->pluck('name')->contains($permission);
    }
}
