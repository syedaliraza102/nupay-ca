<?php

namespace App\Console\Commands;

use App\Jobs\FetchBankStatementJob;
use App\Models\SchoolAccount;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class FetchBankStatements extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'banks:fetch-statements';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Dispatch bank statement fetch jobs for accounts';

    public function handle(): int
    {
        $accounts = SchoolAccount::query()
            ->where('type', SchoolAccount::TYPE_ACCOUNT)
            ->whereNotNull('account_password')
            ->where('account_password', '!=', '')
            ->get();

        $now = now();
        $dispatched = 0;
        foreach ($accounts as $account) {
            $last = $account->last_bank_sync_at ? Carbon::parse($account->last_bank_sync_at) : null;
            $jitter = (crc32((string) $account->id) % 13) - 6; // -6..6 minutes
            $dueAt = $last ? $last->copy()->addHours(2)->addMinutes($jitter) : $now->copy()->subMinute();

            if ($now->lt($dueAt)) {
                continue;
            }

            FetchBankStatementJob::dispatch((int) $account->id);
            $dispatched++;
        }

        $this->info('Dispatched bank statement jobs: ' . $dispatched);

        return Command::SUCCESS;
    }
}
