<?php

namespace App\Console\Commands;

use App\Models\InvoiceBulkExport;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class CleanupInvoiceBulkExports extends Command
{
    protected $signature = 'invoices:cleanup-bulk-exports';
    protected $description = 'Delete expired invoice bulk export zip files and their records.';

    public function handle(): int
    {
        $expired = InvoiceBulkExport::query()
            ->where(function ($q) {
                $q->whereNotNull('expires_at')
                    ->where('expires_at', '<', now());
            })
            ->orWhere(function ($q) {
                $q->whereNull('expires_at')
                    ->where('created_at', '<', now()->subDays(2));
            })
            ->get();

        foreach ($expired as $ex) {
            if ($ex->file_path) {
                Storage::disk('public')->delete($ex->file_path);
            }
            $ex->delete();
        }

        $this->info('Deleted '.$expired->count().' expired exports.');
        return Command::SUCCESS;
    }
}


