<?php

namespace App\Traits;

use App\Models\InvoiceStudent;
use App\Models\School;
use App\Models\Student;
use App\Models\StudentBalanceHistory;
use App\Models\Transaction;
use App\Models\Currency;

trait LogsStudentBalance
{
    /**
     * Log a student balance change.
     */
    protected function logStudentBalanceChange(
        Student $student,
        School $school,
        ?InvoiceStudent $invoiceStudent,
        bool $isAdded,
        string $description = null,
        float $amount = 0.0,
        ?int $transactionId = null,
        ?string $currencyCode = null,
        ?int $studentTransactionId = null
    ): void
    {
        $before = (float) ($student->balance ?? 0);
        $after = $isAdded ? $before + (float) $amount : max(0.0, $before - (float) $amount);

        // Persist the student's new balance here
        $student->balance = $after;
        // Set student balance currency if not set
        if (empty($currencyCode)) {
            $currencyCode = optional($school->defaultCurrency)->code
                ?: optional(Currency::where('is_default', true)->first())->code
                ?: 'USD';
        }
        $student->currency = $currencyCode;
        $student->save();


        StudentBalanceHistory::create([
            'school_id' => $school->id,
            'student_id' => $student->id,
            'invoice_student_id' => $invoiceStudent?->id,
            'transaction_id' => $transactionId,
            'student_transaction_id' => $studentTransactionId,
            'is_added' => $isAdded,
            'amount' => $amount,
            'currency' => strtoupper((string)$currencyCode),
            'balance_before' => $before,
            'balance_after' => $after,
            'description' => $description,
        ]);
    }
}


