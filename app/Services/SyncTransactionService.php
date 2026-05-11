<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\InvoiceStudent;
use App\Models\School;
use App\Models\Currency;
use App\Models\SchoolAccount;
use App\Models\SchoolIncome;
use App\Models\SchoolExpense;
use App\Models\Category;
use App\Models\Student;
use App\Models\StudentTransaction;
use App\Models\Transaction;
use App\Models\SchoolUndepositedDeposit;
use App\Models\SchoolUndepositedFund;
use App\Models\PaymentGatewayTransaction;
use App\Traits\LogsStudentBalance;
use App\Services\CurrencyService;

class SyncTransactionService
{
    use LogsStudentBalance;
    private function computeMatchMeta(bool $codeMatch, bool $invoiceCodeMatch, bool $firstNameMatch, bool $admissionMatch): array
    {
        // exact code match dominates
        if ($codeMatch) {
            return [100, 'exact_code'];
        }

        $signals = [];
        if ($invoiceCodeMatch) { $signals[] = 'invoice_code'; }
        if ($firstNameMatch) { $signals[] = 'first_name'; }
        if ($admissionMatch) { $signals[] = 'admission_no'; }

        $trueCount = count($signals);
        $percentage = (int) round(($trueCount / 3) * 100);
        $reason = $trueCount > 0 ? 'matched: ' . implode(' + ', $signals) : 'no match signals';
        return [$percentage, $reason];
    }

    public function sync(Transaction $transaction)
    {
        // Route debit transactions to a simpler handler (attach only to school)
        if ($transaction->type === Transaction::DEBIT) {
           $this->handleDebitTransaction($transaction);
           return;
        }

        \DB::beginTransaction();
        try {
            // 0) If this reference is a banking code (Undeposited Funds deposit),
            // mark linked undeposited funds as deposited and stop further processing.
            if ($this->handleUndepositedBankingCode($transaction)) {
                \DB::commit();
                return;
            }

            // 1) Resolve school: if already linked, reuse; otherwise match by account number
            $school = $transaction->school; // via hasOneThrough
            $account = null;
            if (!$school) {
                $account = SchoolAccount::where('account_number', $transaction->account_number)->first();
                $school = $account?->school;

                if (!$school) {
                    $transaction->status = Transaction::STATUS_ADMIN_NEED_REVIEW;
                    $transaction->save();
                    \DB::commit();
                    return;
                }

                // Ensure single school per transaction
                $transaction->schools()->sync([$school->id]);
                if ($account && (int) $account->school_id === (int) $school->id) {
                    $transaction->school_account_id = $account->id;
                }
                $transaction->status = Transaction::STATUS_SCHOOL_MATCHED;
                $transaction->save();
            } else {
                $account = SchoolAccount::where('account_number', $transaction->account_number)->first();
                if ($account && (int) $account->school_id === (int) $school->id) {
                    $transaction->school_account_id = $account->id;
                    $transaction->save();
                }
            }

            // Create or update school income record for bank-feed credit
            $this->upsertSchoolIncome($transaction, $school->id, null);

            // 2) Try to match student
            $reference = trim((string)$transaction->reference);
            if ($reference === '') {
                \DB::commit();
                throw new \Exception('No reference provided.');
            }

            // 2.1) Exact match by InvoiceStudent code
            $invoiceStudent = InvoiceStudent::where('code', $reference)
                ->where('school_id', $school->id)
                ->first();
        if ($invoiceStudent) {
            $student = $invoiceStudent->student;

            $gatewayTxn = PaymentGatewayTransaction::where('invoice_student_id', $invoiceStudent->id)
                ->where('status', PaymentGatewayTransaction::STATUS_PAID)
                ->orderByDesc('id')
                ->first();
            if ($gatewayTxn) {
                $transaction->schools()->updateExistingPivot($school->id, ['student_id' => $student->id]);
                $transaction->status = Transaction::STATUS_SMILE_PAID;
                $transaction->save();
                \DB::commit();
                return;
            }

            // Update invoice_student aggregates
            $appliedAmount = (float) $transaction->amount;
            // Resolve target currency: invoice → school default → system default
            $invoiceCurrency = (string) optional($invoiceStudent->invoice)->currency;
            if (!$invoiceCurrency) {
                $invoiceCurrency = optional($school->defaultCurrency)->code;
            }
            if (!$invoiceCurrency) {
                $invoiceCurrency = optional(\App\Models\Currency::where('is_default', true)->first())->code ?: 'USD';
            }
            $txCurrency = (string) $transaction->currency;
            $fxRate = null;
            $fxUsedDate = null;
            if (strtoupper($invoiceCurrency) !== strtoupper($txCurrency)) {
                $conv = app(CurrencyService::class)
                    ->convertByCode((float)$transaction->amount, $txCurrency, $invoiceCurrency, $school, $transaction->transacted_at);
                $appliedAmount = $conv['amount'];
                $fxRate = $conv['rate'];
                $fxUsedDate = $conv['used_date'];
            }
            $newTotalPaid = (float) $invoiceStudent->total_paid + $appliedAmount;
            $totalAmount = (float) $invoiceStudent->total_amount;
            $invoiceStudent->total_paid = $newTotalPaid;
            if ($newTotalPaid >= $totalAmount) {
                $invoiceStudent->remaining_amount = 0;
                $invoiceStudent->overpaid_amount = max(0, $newTotalPaid - $totalAmount);
                $invoiceStudent->payment_status = InvoiceStudent::STATUS_PAID;
            } else {
                $invoiceStudent->remaining_amount = max(0, $totalAmount - $newTotalPaid);
                $invoiceStudent->overpaid_amount = 0;
                $invoiceStudent->payment_status = InvoiceStudent::STATUS_PARTIALLY_PAID;
            }
            $invoiceStudent->save();

            // Attach invoice student to income
            $this->upsertSchoolIncome($transaction, $school->id, $invoiceStudent->id);

            // Link and ledger
            $transaction->schools()->updateExistingPivot($school->id, ['student_id' => $student->id]);
            $studentTxn = StudentTransaction::create([
                'school_id' => $school->id,
                'student_id' => $student->id,
                'transaction_id' => $transaction->id,
                'invoice_student_id' => $invoiceStudent->id,
                // amount in invoice/target currency
                'amount' => $appliedAmount,
                // original amount paid in tx currency
                'original_amount' => (float)$transaction->amount,
                'currency' => strtoupper($invoiceCurrency),
                'fx_rate' => $fxRate,
                'fx_from_code' => strtoupper($txCurrency),
                'fx_to_code' => strtoupper($invoiceCurrency),
                'fx_used_date' => $fxUsedDate,
                'type' => StudentTransaction::TYPE_ADMIN_TRANSACTION,
                'method_type' => $transaction->method,
                'payment_date' => $transaction->transacted_at,
            ]);

            // If overpaid, add to student's balance
            if ((float) $invoiceStudent->overpaid_amount > 0) {
                $this->logStudentBalanceChange(
                    $student,
                    $school,
                    $invoiceStudent,
                    true,
                    'Overpayment allocated to balance',
                    (float) $invoiceStudent->overpaid_amount,
                    $transaction->id,
                    strtoupper($invoiceCurrency),
                    $studentTxn->id
                );
            }

                // exact code → 100%
                [$percent, $reason] = $this->computeMatchMeta(true, false, false, false);
                $transaction->matching_percentage = $percent;
                $transaction->mismatch_reason = $reason;

                $transaction->status = Transaction::STATUS_STUDENT_MATCHED;
                $transaction->save();
                \DB::commit();
                return;
            }

            // 2.2) Parse and try invoice_code + first_name + admission_no
            $parts = parseStudentInvoiceCode($reference);
            $firstName = $parts['firstname'] ?? null;
            $admissionNo = $parts['admission_no'] ?? null;
            $invoiceCode = $parts['invoice_id'] ?? null;

            if ($firstName && $admissionNo && $invoiceCode) {
                $invoice = Invoice::where('id', $invoiceCode)
                    ->where('school_id', $school->id)
                    ->first();
                if ($invoice) {
                    $candidate = Student::where('school_id', $school->id)
                        ->whereRaw('LOWER(first_name) = ?', [strtolower($firstName)])
                        ->whereRaw('LOWER(admission_no) = ?', [strtolower((string)$admissionNo)])
                        ->first();
                    if ($candidate) {
                        $invoiceStudent = InvoiceStudent::where('invoice_id', $invoice->id)
                            ->where('school_id', $school->id)
                            ->where('student_id', $candidate->id)
                            ->first();
                        if ($invoiceStudent) {
                            $gatewayTxn = PaymentGatewayTransaction::where('invoice_student_id', $invoiceStudent->id)
                                ->where('status', PaymentGatewayTransaction::STATUS_PAID)
                                ->orderByDesc('id')
                                ->first();
                            if ($gatewayTxn) {
                                $transaction->schools()->updateExistingPivot($school->id, ['student_id' => $candidate->id]);
                                $transaction->status = Transaction::STATUS_SMILE_PAID;
                                $transaction->save();
                                \DB::commit();
                                return;
                            }
                            // Update invoice_student aggregates
                            $appliedAmount = (float) $transaction->amount;
                            // Resolve target currency: invoice → school default → system default
                            $invoiceCurrency = (string) optional($invoiceStudent->invoice)->currency;
                            if (!$invoiceCurrency) {
                                $invoiceCurrency = optional($school->defaultCurrency)->code;
                            }
                            if (!$invoiceCurrency) {
                                $invoiceCurrency = optional(\App\Models\Currency::where('is_default', true)->first())->code ?: 'USD';
                            }
                            $txCurrency = (string) $transaction->currency;
                            $fxRate = null;
                            $fxUsedDate = null;
                            if (strtoupper($invoiceCurrency) !== strtoupper($txCurrency)) {
                                $conv = app(CurrencyService::class)
                                    ->convertByCode((float)$transaction->amount, $txCurrency, $invoiceCurrency, $school, $transaction->transacted_at);
                                $appliedAmount = $conv['amount'];
                                $fxRate = $conv['rate'];
                                $fxUsedDate = $conv['used_date'];
                            }
                            $newTotalPaid = (float)$invoiceStudent->total_paid + $appliedAmount;
                            $totalAmount = (float)$invoiceStudent->total_amount;
                            $invoiceStudent->total_paid = $newTotalPaid;
                            if ($newTotalPaid >= $totalAmount) {
                                $invoiceStudent->remaining_amount = 0;
                                $invoiceStudent->overpaid_amount = max(0, $newTotalPaid - $totalAmount);
                                $invoiceStudent->payment_status = \App\Models\InvoiceStudent::STATUS_PAID;
                            } else {
                                $invoiceStudent->remaining_amount = max(0, $totalAmount - $newTotalPaid);
                                $invoiceStudent->overpaid_amount = 0;
                                $invoiceStudent->payment_status = \App\Models\InvoiceStudent::STATUS_PARTIALLY_PAID;
                            }
                            $invoiceStudent->save();

                            // Attach invoice student to income
                            $this->upsertSchoolIncome($transaction, $school->id, $invoiceStudent->id);

                        // Link and ledger
                            $transaction->schools()->updateExistingPivot($school->id, ['student_id' => $candidate->id]);
                            $studentTxn = StudentTransaction::create([
                                'school_id' => $school->id,
                                'student_id' => $candidate->id,
                                'transaction_id' => $transaction->id,
                                'invoice_student_id' => $invoiceStudent->id,
                                // amount in invoice/target currency
                                'amount' => $appliedAmount,
                                // original amount paid in tx currency
                                'original_amount' => (float)$transaction->amount,
                                'currency' => strtoupper($invoiceCurrency),
                                'fx_rate' => $fxRate,
                                'fx_from_code' => strtoupper($txCurrency),
                                'fx_to_code' => strtoupper($invoiceCurrency),
                                'fx_used_date' => $fxUsedDate,
                                'type' => StudentTransaction::TYPE_ADMIN_TRANSACTION,
                                'method_type' => $transaction->method,
                                'payment_date' => $transaction->transacted_at,
                            ]);

                        // If overpaid, add to student's balance
                        if ((float) $invoiceStudent->overpaid_amount > 0) {
                            $this->logStudentBalanceChange(
                                $candidate,
                                $school,
                                $invoiceStudent,
                                true,
                                'Overpayment allocated to balance',
                                (float) $invoiceStudent->overpaid_amount,
                                $transaction->id,
                                strtoupper($invoiceCurrency),
                                $studentTxn->id
                            );
                        }

                            // invoice_code + first_name + admission_no → 100%
                            [$percent, $reason] = $this->computeMatchMeta(false, true, true, true);
                            $transaction->matching_percentage = $percent;
                            $transaction->mismatch_reason = $reason;

                            $transaction->status = Transaction::STATUS_STUDENT_MATCHED;
                            $transaction->save();
                            \DB::commit();
                            return;
                        }
                    }
                }
            }

            // 2.3) Fallback: first_name + admission_no (no invoice)
            if ($firstName && $admissionNo) {
                $candidate = Student::where('school_id', $school->id)
                    ->whereRaw('LOWER(first_name) = ?', [strtolower($firstName)])
                    ->whereRaw('LOWER(admission_no) = ?', [strtolower((string)$admissionNo)])
                    ->first();
                if ($candidate) {
                    $transaction->schools()->updateExistingPivot($school->id, ['student_id' => $candidate->id]);
                    // Convert to school default currency (or system default) for no-invoice case
                    $targetCurrency = optional($school->defaultCurrency)->code
                        ?: optional(\App\Models\Currency::where('is_default', true)->first())->code
                        ?: 'USD';
                    $txCurrency = (string) $transaction->currency;
                    $appliedAmount = (float) $transaction->amount;
                    $fxRate = null;
                    $fxUsedDate = null;
                    if (strtoupper((string)$targetCurrency) !== strtoupper($txCurrency)) {
                        $conv = app(CurrencyService::class)
                            ->convertByCode((float)$transaction->amount, $txCurrency, (string)$targetCurrency, $school, $transaction->transacted_at);
                        $appliedAmount = $conv['amount'];
                        $fxRate = $conv['rate'];
                        $fxUsedDate = $conv['used_date'];
                    }
                    $studentTxn = StudentTransaction::create([
                        'school_id' => $school->id,
                        'student_id' => $candidate->id,
                        'transaction_id' => $transaction->id,
                        'invoice_student_id' => null,
                        // amount converted to school default currency
                        'amount' => $appliedAmount,
                        'original_amount' => (float)$transaction->amount,
                        'currency' => strtoupper((string)$targetCurrency),
                        'fx_rate' => $fxRate,
                        'fx_from_code' => strtoupper($txCurrency),
                        'fx_to_code' => strtoupper((string)$targetCurrency),
                        'fx_used_date' => $fxUsedDate,
                        'type' => StudentTransaction::TYPE_ADMIN_TRANSACTION,
                        'method_type' => $transaction->method,
                        'payment_date' => $transaction->transacted_at,
                    ]);

                    // Log converted amount in school default currency
                    $this->logStudentBalanceChange(
                        $candidate,
                        $school,
                        null,
                        true,
                        'No invoice found added to student balance',
                        (float) $appliedAmount,
                        $transaction->id,
                        strtoupper((string)$targetCurrency),
                        $studentTxn->id
                    );

                    // first_name + admission_no → ~67%
                    [$percent, $reason] = $this->computeMatchMeta(false, false, true, true);
                    $transaction->matching_percentage = $percent;
                    $transaction->mismatch_reason = $reason;

                    $transaction->status = Transaction::STATUS_STUDENT_MATCHED_WITHOUT_INVOICE;
                    $transaction->save();
                    \DB::commit();
                    return;
                }
            }

            // 2.4) Partial signals → need_review
            if ($firstName || $admissionNo) {
                // Check partial signal matches against school roster
                $firstNameMatched = false;
                $admissionMatched = false;

                if ($firstName) {
                    $firstNameMatched = Student::where('school_id', $school->id)
                        ->whereRaw('LOWER(first_name) = ?', [strtolower($firstName)])
                        ->exists();
                }

                if ($admissionNo) {
                    $admissionMatched = Student::where('school_id', $school->id)
                        ->whereRaw('LOWER(admission_no) = ?', [strtolower((string)$admissionNo)])
                        ->exists();
                }

                [$percent, $reason] = $this->computeMatchMeta(false, false, $firstNameMatched, $admissionMatched);
                $transaction->matching_percentage = $percent;
                $transaction->mismatch_reason = $reason;
                $transaction->status = Transaction::STATUS_NEED_REVIEW;
                $transaction->save();
                \DB::commit();
            }
            $transaction->matching_percentage = 0;
            $transaction->mismatch_reason = "Reference Mismatch.";
            $transaction->status = Transaction::STATUS_NEED_REVIEW;
            $transaction->save();
            \DB::commit();
        }
        catch (\Throwable $e) {
            \DB::rollBack();
            Transaction::whereId($transaction->id)->update([
                'status' => Transaction::STATUS_FAILED,
                'error_message' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Banking code flow:
     * - If transaction reference matches a generated banking code, mark all linked UDF rows as deposited.
     * - Sets transaction status to "deposited" and attaches transaction to the school from the banking code.
     */
    private function handleUndepositedBankingCode(Transaction $transaction): bool
    {
        $reference = trim((string) $transaction->reference);
        if ($reference === '') {
            return false;
        }

        $deposit = SchoolUndepositedDeposit::where('reference_code', $reference)->first();
        if (! $deposit) {
            return false;
        }

        $schoolId = (int) $deposit->school_id;
        if ($schoolId > 0) {
            $transaction->schools()->sync([$schoolId]);
            $account = SchoolAccount::where('account_number', $transaction->account_number)->first();
            if ($account && (int) $account->school_id === $schoolId) {
                $transaction->school_account_id = $account->id;
            }
        }

        // // Validate currency matches the banking code (optional safety)
        // $txCur = strtoupper((string) $transaction->currency);
        // $depCur = strtoupper((string) $deposit->currency);
        // if ($txCur !== '' && $depCur !== '' && $txCur !== $depCur) {
        //     $transaction->status = Transaction::STATUS_ADMIN_NEED_REVIEW;
        //     $transaction->mismatch_reason = "Banking code currency mismatch: code={$depCur}, tx={$txCur}";
        //     $transaction->save();
        //     return true;
        // }

        $fundIds = \DB::table('school_undeposited_deposit_items')
            ->where('school_undeposited_deposit_id', $deposit->id)
            ->pluck('school_undeposited_fund_id')
            ->map(fn ($v) => (int) $v)
            ->filter()
            ->values()
            ->all();

        if (empty($fundIds)) {
            $transaction->status = Transaction::STATUS_ADMIN_NEED_REVIEW;
            $transaction->mismatch_reason = 'Banking code has no linked undeposited funds';
            $transaction->save();
            return true;
        }

        $school = School::findOrFail($schoolId);

        $funds = SchoolUndepositedFund::query()
            ->with(['invoiceStudent'])
            ->where('school_id', $schoolId)
            ->whereIn('id', $fundIds)
            ->lockForUpdate()
            ->get();

        // Allow repeat deposits on the same code.
        // Only process funds that are still pending; already-deposited items are skipped.
        $pendingFunds = $funds->filter(function ($f) {
            return strtolower((string) ($f->status ?? '')) === SchoolUndepositedFund::STATUS_PENDING;
        });

        // Create ONE income record for this bank deposit transaction (no invoice-student linking)
        $income = $this->upsertSchoolIncome($transaction, $schoolId, null);
        $income->is_undeposite_funds = false;
        $income->school_undeposited_deposit_id = $deposit->id;
        $income->notes = 'Deposited via banking code '.$deposit->reference_code;
        $income->save();

        $touchedInvoiceStudentIds = [];

        foreach ($pendingFunds as $fund) {
            $invoiceStudent = $fund->invoiceStudent;
            if (!$invoiceStudent) {
                continue;
            }
            $touchedInvoiceStudentIds[] = (int) $invoiceStudent->id;
        }

        // Link all undeposited StudentTransactions (created at time of receipt) to this bank deposit transaction
        StudentTransaction::query()
            ->whereIn('school_undeposited_fund_id', $fundIds)
            ->whereNull('transaction_id')
            ->update(['transaction_id' => $transaction->id]);

        // Mark only pending linked UDF rows as deposited
        if ($pendingFunds->isNotEmpty()) {
            $pendingIds = $pendingFunds->pluck('id')->all();
            SchoolUndepositedFund::where('school_id', $schoolId)
                ->whereIn('id', $pendingIds)
                ->update([
                    'status' => SchoolUndepositedFund::STATUS_DEPOSITED,
                    'deposited_at' => $transaction->transacted_at ?? now(),
                ]);
        }

        // Update deposit totals/status based on received amount
        $paidSoFar = (float) ($deposit->total_paid ?? 0) + (float) ($transaction->amount ?? 0);
        $totalAmount = (float) ($deposit->total_amount ?? 0);
        $remaining = max(0, $totalAmount - $paidSoFar);
        $overpaid = max(0, $paidSoFar - $totalAmount);
        $status = SchoolUndepositedDeposit::STATUS_UNPAID;
        if ($paidSoFar > 0 && $remaining > 0) {
            $status = SchoolUndepositedDeposit::STATUS_PARTIAL;
        } elseif ($remaining == 0 && $paidSoFar > 0) {
            $status = SchoolUndepositedDeposit::STATUS_PAID;
        }
        $deposit->total_paid = $paidSoFar;
        $deposit->remaining_amount = $remaining;
        $deposit->overpaid_amount = $overpaid;
        $deposit->status = $status;
        $deposit->save();

        // Recompute invoice-student flag: if any remaining UDF rows exist for that invoice-student, keep true.
        $touchedInvoiceStudentIds = array_values(array_unique(array_filter($touchedInvoiceStudentIds)));
        foreach ($touchedInvoiceStudentIds as $isId) {
            $hasPending = SchoolUndepositedFund::where('invoice_student_id', $isId)
                ->whereIn('status', [SchoolUndepositedFund::STATUS_UNDEPOSITED, SchoolUndepositedFund::STATUS_PENDING])
                ->exists();
            InvoiceStudent::where('id', $isId)->update(['is_undeposite_funds' => $hasPending]);
        }

        $transaction->status = Transaction::STATUS_DEPOSITED;
        $transaction->mismatch_reason = $pendingFunds->isEmpty()
            ? 'Deposited via banking code (no pending items)'
            : 'Deposited via banking code';
        $transaction->matching_percentage = 100;
        $transaction->save();

        return true;
    }

    private function handleDebitTransaction(Transaction $transaction)
    {
        \DB::beginTransaction();
        try {
            // If already has a school, nothing else to do
            $school = $transaction->school;
            $account = null;
            if (!$school) {
                $account = SchoolAccount::where('account_number', $transaction->account_number)->first();
                $school = $account?->school;
                if (!$school) {
                    $transaction->status = Transaction::STATUS_ADMIN_NEED_REVIEW;
                    $transaction->save();
                    \DB::commit();
                    return;
                }
                $transaction->schools()->sync([$school->id]);
                if ($account && (int) $account->school_id === (int) $school->id) {
                    $transaction->school_account_id = $account->id;
                }
            } else {
                $account = SchoolAccount::where('account_number', $transaction->account_number)->first();
                if ($account && (int) $account->school_id === (int) $school->id) {
                    $transaction->school_account_id = $account->id;
                }
            }

            $transaction->status = Transaction::STATUS_SCHOOL_MATCHED;
            $transaction->save();

            // Create expense from debit transaction
            $account = $account ?: SchoolAccount::where('account_number', $transaction->account_number)->first();
            $schoolAccountId = $account && (int) $account->school_id === (int) $school->id
                ? $account->id
                : null;

            $targetCurrency = optional($school->defaultCurrency)->code
                ?: optional(Currency::where('is_default', true)->first())->code
                ?: 'USD';
            $txCurrency = (string) $transaction->currency;
            $appliedAmount = (float) $transaction->amount;
            $fxRate = null;
            $fxUsedDate = null;
            if (strtoupper($targetCurrency) !== strtoupper($txCurrency)) {
                $conv = app(CurrencyService::class)
                    ->convertByCode((float) $transaction->amount, $txCurrency, $targetCurrency, $school, $transaction->transacted_at);
                $appliedAmount = $conv['amount'];
                $fxRate = $conv['rate'];
                $fxUsedDate = $conv['used_date'];
            }

            $expense = SchoolExpense::firstOrCreate(
                [
                    'school_id' => $school->id,
                    'transaction_id' => $transaction->id,
                ],
                [
                    'vendor_id' => null,
                    'category_id' => null,
                    'source' => SchoolExpense::SOURCE_BANKFEED,
                    'status' => SchoolExpense::STATUS_NEED_REVIEW,
                    'school_account_id' => $schoolAccountId,
                    'method' => (string) $transaction->method,
                    'reference' => (string) $transaction->reference,
                    'amount' => $appliedAmount,
                    'currency' => strtoupper((string) $targetCurrency),
                    'original_amount' => (float) $transaction->amount,
                    'fx_rate' => $fxRate,
                    'fx_from_code' => strtoupper((string) $txCurrency),
                    'fx_to_code' => strtoupper((string) $targetCurrency),
                    'fx_used_date' => $fxUsedDate,
                    'received_at' => $transaction->transacted_at,
                    'notes' => (string) $transaction->reason,
                ]
            );

            \DB::commit();
            return;
        } catch (\Throwable $e) {
            \DB::rollBack();
            Transaction::whereId($transaction->id)->update([
                'status' => Transaction::STATUS_FAILED,
                'error_message' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    private function upsertSchoolIncome(Transaction $transaction, int $schoolId, ?int $invoiceStudentId = null): SchoolIncome
    {
        // Compute FX context:
        // - If linked to an invoice student, target currency = invoice currency
        // - Else, target currency = school's default currency (if set) or system default currency
        $originalAmount = (float) $transaction->amount;
        $convertedAmount = $originalAmount;
        $fxRate = null;
        $fxUsedDate = null;
        $fxFrom = strtoupper((string)$transaction->currency);
        $fxTo = $fxFrom;
        $school = \App\Models\School::findOrFail($schoolId);

        // Resolve target currency code
        $targetCurrencyCode = null;
        if ($invoiceStudentId) {
            $invoiceStudent = \App\Models\InvoiceStudent::find($invoiceStudentId);
            $invCode = (string) optional($invoiceStudent?->invoice)->currency;
            if (!empty($invCode)) {
                $targetCurrencyCode = $invCode;
            }
        }
        if (!$targetCurrencyCode) {
            $targetCurrencyCode = optional($school->defaultCurrency)->code;
        }
        if (!$targetCurrencyCode) {
            $targetCurrencyCode = optional(Currency::where('is_default', true)->first())->code ?: 'USD';
        }

        $fxTo = strtoupper((string)$targetCurrencyCode);
        if ($fxTo !== $fxFrom) {
            $conv = app(CurrencyService::class)
                ->convertByCode((float)$transaction->amount, (string)$transaction->currency, $targetCurrencyCode, $school, $transaction->transacted_at);
            $convertedAmount = $conv['amount'];
            $fxRate = $conv['rate'];
            $fxUsedDate = $conv['used_date'];
        }

        $income = SchoolIncome::firstOrCreate(
            [
                'school_id' => $schoolId,
                'transaction_id' => $transaction->id,
            ],
            [
                'category_id' => Category::defaultIdForSchool($schoolId, Category::TYPE_INCOME),
                'invoice_student_id' => $invoiceStudentId,
                'source' => SchoolIncome::SOURCE_BANKFEED,
                'type' => SchoolIncome::TYPE_AUTO,
                // amount in target currency for reporting
                'amount' => $convertedAmount,
                // original amount paid in tx currency
                'original_amount' => $originalAmount,
                'fx_rate' => $fxRate,
                'fx_from_code' => $fxFrom,
                'fx_to_code' => $fxTo,
                'fx_used_date' => $fxUsedDate,
                // store target currency for reporting
                'currency' => $fxTo,
                'method' => (string) $transaction->method,
                'is_undeposite_funds' => false,
                'received_at' => $transaction->transacted_at,
                'notes' => $transaction->reason,
            ]
        );

        if ($invoiceStudentId) {
            $dirty = false;
            if (!$income->invoice_student_id) {
                $income->invoice_student_id = $invoiceStudentId;
                $dirty = true;
            }
            if (!$income->type) {
                $income->type = SchoolIncome::TYPE_AUTO;
                $dirty = true;
            }
            // Backfill FX fields and amounts if needed
            if ($income->original_amount === null || $income->fx_from_code === null || $income->fx_to_code === null || $income->currency !== $fxTo || (float)$income->amount !== (float)$convertedAmount) {
                $income->original_amount = $originalAmount;
                $income->amount = $convertedAmount;
                $income->fx_rate = $fxRate;
                $income->fx_from_code = $fxFrom;
                $income->fx_to_code = $fxTo;
                $income->fx_used_date = $fxUsedDate;
                $income->currency = $fxTo;
                $dirty = true;
            }
            if ($dirty) {
                $income->save();
            }
        }

        return $income;
    }

    public function attachTransactionToStudent(Transaction $transaction, Student $student, School $school): void
    {
        \DB::beginTransaction();
        try {
            if ($transaction->school && $transaction->school->id !== $school->id) {
                throw new \Exception('Transaction must belong to the same school');
            }

            if ($transaction->type != Transaction::CREDIT) {
                throw new \Exception('Transaction must be Credit type');
            }

            // link transaction pivot to student
            $transaction->schools()->syncWithoutDetaching([$school->id => ['student_id' => $student->id]]);

            $targetCurrency = optional($school->defaultCurrency)->code
                ?: optional(Currency::where('is_default', true)->first())->code
                ?: 'USD';
            $txCurrency = (string) $transaction->currency;
            $appliedAmount = (float) $transaction->amount;
            $fxRate = null;
            $fxUsedDate = null;
            if (strtoupper($targetCurrency) !== strtoupper($txCurrency)) {
                $conv = app(CurrencyService::class)
                    ->convertByCode((float) $transaction->amount, $txCurrency, $targetCurrency, $school, $transaction->transacted_at);
                $appliedAmount = $conv['amount'];
                $fxRate = $conv['rate'];
                $fxUsedDate = $conv['used_date'];
            }

            // record student transaction in school default currency
            $studentTxn = StudentTransaction::create([
                'school_id' => $school->id,
                'student_id' => $student->id,
                'transaction_id' => $transaction->id,
                'invoice_student_id' => null,
                // no invoice target; store in school default currency
                'amount' => $appliedAmount,
                'original_amount' => (float) $transaction->amount,
                'currency' => strtoupper((string) $targetCurrency),
                'fx_rate' => $fxRate,
                'fx_from_code' => strtoupper((string) $txCurrency),
                'fx_to_code' => strtoupper((string) $targetCurrency),
                'fx_used_date' => $fxUsedDate,
                'type' => StudentTransaction::TYPE_ALLOCATED,
                'method_type' => (string) $transaction->method,
                'payment_date' => $transaction->transacted_at,
            ]);

            // credit student balance
            $this->logStudentBalanceChange(
                $student,
                $school,
                null,
                true,
                'Allocated income attached to student (no invoice)',
                $appliedAmount,
                $transaction->id,
                strtoupper((string) $targetCurrency),
                $studentTxn->id
            );

            $transaction->status = Transaction::STATUS_MANUAL_ALLOCATED;
            $transaction->save();

            \DB::commit();
        } catch (\Throwable $e) {
            \DB::rollBack();
            throw $e;
        }
    }

    public function attachTransactionToStudentInvoice(
        Transaction $transaction,
        Student $student,
        School $school,
        InvoiceStudent $invoiceStudent
    ): void {
        \DB::beginTransaction();
        try {
            if ($transaction->school && $transaction->school->id !== $school->id) {
                throw new \Exception('Transaction must belong to the same school');
            }
            if ((int) $invoiceStudent->school_id !== (int) $school->id || (int) $invoiceStudent->student_id !== (int) $student->id) {
                throw new \Exception('Invoice student must belong to the same school and student');
            }
            if ($transaction->type != Transaction::CREDIT) {
                throw new \Exception('Transaction must be Credit type');
            }

            $invoiceCurrency = (string) optional($invoiceStudent->invoice)->currency;
            if (!$invoiceCurrency) {
                $invoiceCurrency = optional($school->defaultCurrency)->code;
            }
            if (!$invoiceCurrency) {
                $invoiceCurrency = optional(Currency::where('is_default', true)->first())->code ?: 'USD';
            }

            $txCurrency = (string) $transaction->currency;
            $appliedAmount = (float) $transaction->amount;
            $fxRate = null;
            $fxUsedDate = null;
            if (strtoupper($invoiceCurrency) !== strtoupper($txCurrency)) {
                $conv = app(CurrencyService::class)
                    ->convertByCode((float)$transaction->amount, $txCurrency, $invoiceCurrency, $school, $transaction->transacted_at);
                $appliedAmount = $conv['amount'];
                $fxRate = $conv['rate'];
                $fxUsedDate = $conv['used_date'];
            }

            $newTotalPaid = (float) $invoiceStudent->total_paid + $appliedAmount;
            $totalAmount = (float) $invoiceStudent->total_amount;
            $invoiceStudent->total_paid = $newTotalPaid;
            if ($newTotalPaid >= $totalAmount) {
                $invoiceStudent->remaining_amount = 0;
                $invoiceStudent->overpaid_amount = max(0, $newTotalPaid - $totalAmount);
                $invoiceStudent->payment_status = InvoiceStudent::STATUS_PAID;
            } else {
                $invoiceStudent->remaining_amount = max(0, $totalAmount - $newTotalPaid);
                $invoiceStudent->overpaid_amount = 0;
                $invoiceStudent->payment_status = InvoiceStudent::STATUS_PARTIALLY_PAID;
            }
            $invoiceStudent->save();

            $this->upsertSchoolIncome($transaction, $school->id, $invoiceStudent->id);
            $transaction->schools()->updateExistingPivot($school->id, ['student_id' => $student->id]);
            $studentTxn = StudentTransaction::create([
                'school_id' => $school->id,
                'student_id' => $student->id,
                'transaction_id' => $transaction->id,
                'invoice_student_id' => $invoiceStudent->id,
                'amount' => $appliedAmount,
                'original_amount' => (float) $transaction->amount,
                'currency' => strtoupper((string) $invoiceCurrency),
                'fx_rate' => $fxRate,
                'fx_from_code' => strtoupper((string) $txCurrency),
                'fx_to_code' => strtoupper((string) $invoiceCurrency),
                'fx_used_date' => $fxUsedDate,
                'type' => StudentTransaction::TYPE_ALLOCATED,
                'method_type' => $transaction->method,
                'payment_date' => $transaction->transacted_at,
            ]);

            if ((float) $invoiceStudent->overpaid_amount > 0) {
                $this->logStudentBalanceChange(
                    $student,
                    $school,
                    $invoiceStudent,
                    true,
                    'Overpayment allocated to balance',
                    (float) $invoiceStudent->overpaid_amount,
                    $transaction->id,
                    strtoupper((string) $invoiceCurrency),
                    $studentTxn->id
                );
            }

            $transaction->status = Transaction::STATUS_MANUAL_ALLOCATED;
            $transaction->save();

            \DB::commit();
        } catch (\Throwable $e) {
            \DB::rollBack();
            throw $e;
        }
    }
}



