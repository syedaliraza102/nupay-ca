<?php

namespace App\Console\Commands;

use App\Models\Transaction;
use Illuminate\Console\Command;
use App\Services\SyncTransactionService;

class RetryLinkTransactions extends Command
{
    protected $signature = 'transactions:retry-link {--limit=200 : Max transactions to process}';
    protected $description = 'Retry linking transactions by re-running local sync for received and school_matched statuses.';

    public function handle(): int
    {
        $limit = (int) $this->option('limit');
        $query = Transaction::query()
            ->where(function($q){
                $q->where(function($qq){
                    $qq->where('type', Transaction::DEBIT)
                       ->whereIn('status', [
                           Transaction::STATUS_RECEIVED,
                           Transaction::STATUS_FAILED,
                       ]);
                })
                ->orWhere(function($qq){
                    $qq->where('type', Transaction::CREDIT)
                       ->whereIn('status', [
                           Transaction::STATUS_RECEIVED,
                           Transaction::STATUS_SCHOOL_MATCHED,
                           Transaction::STATUS_FAILED,
                       ]);
                });
            })
            ->orderBy('id');

        $service = app(SyncTransactionService::class);
        $processed = 0;
        $failed = 0;
        $query->chunkById(200, function ($chunk) use ($service, &$processed, &$failed, $limit) {
            foreach ($chunk as $tx) {
                if ($processed >= $limit) {
                    return false;
                }
                try {
                    $service->sync($tx);
                } catch (\Throwable $e) {
                    $failed++;
                    $this->error('TX '.$tx->id.' failed: '.$e->getMessage());
                }
                $processed++;
            }
        });

        $this->info('Retry complete. Processed: '.$processed.' | Failed: '.$failed);
        return Command::SUCCESS;
    }
}


