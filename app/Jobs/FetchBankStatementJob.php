<?php

namespace App\Jobs;

use App\Models\SchoolAccount;
use App\Models\Currency;
use App\Models\Transaction;
use App\Services\SyncTransactionService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;

class FetchBankStatementJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $accountId;
    public ?string $startDate;
    public ?string $endDate;
    public int $defaultDays;

    public function __construct(int $accountId, ?string $startDate = null, ?string $endDate = null, int $defaultDays = 8)
    {
        $this->accountId = $accountId;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->defaultDays = $defaultDays;
    }

    public function handle(): void
    {
        $account = SchoolAccount::find($this->accountId);
        if (!$account || $account->type !== SchoolAccount::TYPE_ACCOUNT) {
            return;
        }

        if (empty($account->account_password)) {
            return;
        }

        $endpoint = config('services.bank_statement.endpoint');
        if (empty($endpoint)) {
            return;
        }

        $password = SchoolAccount::decryptAccountPassword($account->account_password);
        if ($password === null || $password === '') {
            return;
        }

        $endDate = $this->endDate
            ? Carbon::parse($this->endDate)->toDateString()
            : now()->toDateString();
        $startDate = $this->startDate
            ? Carbon::parse($this->startDate)->toDateString()
            : now()->subDays($this->defaultDays)->toDateString();

        $response = Http::timeout(30)
            ->acceptJson()
            ->post($endpoint, [
                'startDate' => $startDate,
                'endDate' => $endDate,
                'accountNumber' => (string) $account->account_number,
                'password' => $password,
            ]);

        if (!$response->ok()) {
            return;
        }

        $payload = $response->json();
        if (!is_array($payload) || empty($payload['transactions']) || !is_array($payload['transactions'])) {
            return;
        }

        foreach ($payload['transactions'] as $item) {
            if (!is_array($item)) {
                continue;
            }

            $flag = strtoupper((string) ($item['debitCreditFlag'] ?? ''));
            $type = $flag === 'D' ? Transaction::DEBIT : Transaction::CREDIT;
            $amount = $type === Transaction::DEBIT
                ? (float) ($item['amountDebit'] ?? 0)
                : (float) ($item['amountCredit'] ?? 0);

            if ($amount <= 0) {
                continue;
            }

            $txCurrency = strtoupper((string) ($item['isoCurrencyCode'] ?? ''));
            $defaultCode = strtolower((string) optional($account->school?->defaultCurrency)->code);
            if (!$defaultCode) {
                $defaultCode = strtolower((string) optional(Currency::default()->first())->code) ?: Transaction::CURRENCY_USD;
            }
            $matchedCurrency = Currency::query()
                ->whereRaw('UPPER(code) = ?', [$txCurrency])
                ->first();
            $currency = $matchedCurrency ? strtolower((string) $matchedCurrency->code) : $defaultCode;

            $bankTransactionId = (string) ($item['transactionId']);
            $reference = (string) ($item['reference']);
            $transactedAt = null;
            if (!empty($item['transactionDate'])) {
                try {
                    $transactedAt = Carbon::parse($item['transactionDate']);
                } catch (\Throwable $e) {
                    $transactedAt = now();
                }
            } else {
                $transactedAt = now();
            }

            $existing = null;
            $existing = Transaction::query()
                ->where('bank_transaction_id', $bankTransactionId)
                ->first();

            if ($existing) {
                continue;
            }

            $transaction = Transaction::create([
                'reference' => $item['narration'],
                'type' => $type,
                'method' => Transaction::METHOD_BANK_TRANSFER,
                'currency' => $currency,
                'account_number' => (string) $account->account_number,
                'bank_name' => $account->bank_name,
                'school_account_id' => $account->id,
                'amount' => $amount,
                'reason' => (string) ($item['transactionDetails'] ?? $item['description'] ?? null),
                'status' => Transaction::STATUS_RECEIVED,
                'actor' => Transaction::ACTOR_AUTOMATIC,
                'transacted_at' => $transactedAt,
                'bank_payload' => $item,
                'bank_transaction_id' => $bankTransactionId,
            ]);

            app(SyncTransactionService::class)->sync($transaction);
        }

        $account->last_bank_sync_at = now();
        $account->save();
    }
}
