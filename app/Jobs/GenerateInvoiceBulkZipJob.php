<?php

namespace App\Jobs;

use App\Models\Invoice;
use App\Models\InvoiceBulkExport;
use App\Models\InvoiceStudent;
use App\Models\StudentTransaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GenerateInvoiceBulkZipJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 1200;
    public int $tries = 3;


    public function __construct(public int $exportId)
    {
    }

    public function handle(): void
    {
        /** @var InvoiceBulkExport|null $export */
        $export = InvoiceBulkExport::query()->find($this->exportId);
        if (!$export) return;

        $tmpDir = storage_path('app/tmp');
        $dompdfTmp = null;
        $zipTmpPath = null;
        $zip = null;

        try {
            $invoice = Invoice::query()->with(['items', 'term', 'schoolSession'])->find($export->invoice_id);
            if (!$invoice) {
                $export->update(['status' => InvoiceBulkExport::STATUS_FAILED, 'error' => 'Invoice not found.']);
                return;
            }

            $export->update([
                'status' => InvoiceBulkExport::STATUS_PROCESSING,
                'processed' => 0,
                'error' => null,
                'file_path' => null,
            ]);

            $baseQuery = InvoiceStudent::query()
                ->where('school_id', $export->school_id)
                ->where('invoice_id', $invoice->id);

            if (!empty($export->filter_status) && $export->filter_status !== 'all') {
                $baseQuery->where('payment_status', $export->filter_status);
            }

            $total = (clone $baseQuery)->count();
            $export->update(['total' => $total]);

            File::ensureDirectoryExists($tmpDir);
            // Use a UNIQUE temp directory per export so cleanup doesn't affect other running jobs
            $dompdfTmp = $tmpDir.'/dompdf_export_'.$export->id;
            File::ensureDirectoryExists($dompdfTmp);

            $zipTmpPath = $tmpDir.'/bulk_invoices_'.$invoice->id.'_export_'.$export->id.'_'.time().'.zip';
            $zip = new \ZipArchive();
            if ($zip->open($zipTmpPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
                throw new \RuntimeException('Unable to create zip file.');
            }

            $addedNames = [];
            $processed = 0;
            $chunkSize = 50;

            $baseQuery->orderBy('id')->chunkById($chunkSize, function ($chunk) use (
                $invoice,
                $export,
                $zip,
                &$addedNames,
                &$processed,
                $dompdfTmp,
                $zipTmpPath
            ) {
                $chunkTempFiles = [];

                try {
                    $chunk->load([
                        'student',
                        'student.studentSession' => function ($q) {
                            $q->with(['schoolClass', 'schoolSection', 'schoolSession'])->orderByDesc('id');
                        },
                    ]);

                    $invoiceStudentIds = $chunk->pluck('id')->map(fn ($v) => (int) $v)->values()->all();
                    $txRows = StudentTransaction::query()
                        ->select([
                            'id',
                            'invoice_student_id',
                            'transaction_id',
                            'amount',
                            'original_amount',
                            'currency',
                            'fx_rate',
                            'fx_from_code',
                            'fx_to_code',
                            'fx_used_date',
                            'method_type',
                            'payment_date',
                        ])
                        ->with(['transaction:id,reference,method'])
                        ->whereIn('invoice_student_id', $invoiceStudentIds)
                        ->orderByDesc('payment_date')
                        ->get()
                        ->groupBy('invoice_student_id')
                        ->map(fn ($rows) => $rows->take(10)->values());

                    foreach ($chunk as $invoiceStudent) {
                        $student = $invoiceStudent->student;
                        if (!$student) continue;

                $sessions = optional($student)->studentSession ?? collect();
                $invSchoolSessionId = (int) ($invoice->school_session_id ?? 0);
                $matched = null;
                if (!empty($invSchoolSessionId)) {
                    $matched = $sessions->first(fn ($ss) => (int) ($ss->school_session_id ?? 0) === $invSchoolSessionId);
                }
                $latestSession = $matched ?: $sessions->first();
                $classSection = $latestSession
                    ? trim(
                        (optional($latestSession->schoolClass)->name ?? 'N/A')
                        .' ('
                        .(optional($latestSession->schoolSection)->name ?? 'N/A')
                        .')'
                    )
                    : null;

                $timelineRows = $txRows->get((int) $invoiceStudent->id, collect());
                $timeline = $timelineRows->map(function (StudentTransaction $st) use ($invoiceStudent) {
                    return [
                        'date' => optional($st->payment_date)->format('Y-m-d'),
                        'amount' => (float) $st->amount,
                        'method' => (string) ($st->method_type ?? optional($st->transaction)->method ?? ''),
                        'reference' => (string) (optional($st->transaction)->reference ?? $invoiceStudent->code),
                        'original_amount' => $st->original_amount,
                        'currency' => $st->currency,
                        'fx_rate' => $st->fx_rate,
                        'fx_from_code' => $st->fx_from_code,
                        'fx_to_code' => $st->fx_to_code,
                        'fx_used_date' => $st->fx_used_date,
                    ];
                })->values()->all();

                $currency = strtoupper((string) ($invoice->currency ?? 'USD'));
                $school  = $invoiceStudent->school;
                $data = [
                    'invoiceStudent' => $invoiceStudent,
                    'invoice' => $invoice,
                    'student' => $student,
                    'items' => $invoice->items ?? collect(),
                    'currency' => $currency,
                    'timeline' => $timeline,
                    'net' => (float) ($invoiceStudent->overpaid_amount ?? 0) - (float) ($invoiceStudent->remaining_amount ?? 0),
                    'classSection' => $classSection,
                    'includeStudentBalance' => (bool) ($export->include_student_balance ?? false),
                    'studentBalance' => (float) ($student->balance ?? 0),
                    'studentBalanceCurrency' => strtoupper((string) ($student->currency ?? $currency)),
                    'customNote' => (string) ($export->note ?? ''),
                    'school' => $school,
                ];

                $adm = (string) ($student->admission_no ?? $student->id);
                $titleSlug = Str::slug((string) ($invoice->title ?? 'invoice'), '_');
                $baseName = sprintf('%s_%s.pdf', $adm, ($titleSlug ?: 'invoice'));
                $name = $baseName;
                if (isset($addedNames[$name])) {
                    $name = sprintf('%s_%d.pdf', rtrim($baseName, '.pdf'), (int) $invoiceStudent->id);
                }
                $addedNames[$name] = true;

                        // Write PDF to a temp file (low memory)
                        $tmpPdfPath = $dompdfTmp.'/inv_'.$invoiceStudent->id.'_'.microtime(true).'.pdf';
                        $pdf = Pdf::loadView('dashboard.invoices.pdf.bulk', $data);
                        $pdf->setOption('tempDir', $dompdfTmp);
                        $pdf->save($tmpPdfPath);
                        unset($pdf);

                        // Add by file path. Do NOT unlink until after zip close.
                        $zip->addFile($tmpPdfPath, $name);
                        $chunkTempFiles[] = $tmpPdfPath;

                $processed++;
                if ($processed % 25 === 0) {
                    $export->update(['processed' => $processed]);
                }

                // Help PHP free memory in long-running loops
                if ($processed % 25 === 0) {
                    gc_collect_cycles();
                }
            }

                    $export->update(['processed' => $processed]);

                    // Close + reopen zip so we can delete temp PDFs for this chunk.
                    $zip->close();
                    foreach ($chunkTempFiles as $f) {
                        @unlink($f);
                    }
                    if ($zip->open($zipTmpPath, \ZipArchive::CREATE) !== true) {
                        throw new \RuntimeException('Unable to reopen zip file.');
                    }

                    unset($txRows);
                    gc_collect_cycles();
                    return true;
                } catch (\Throwable $e) {
                    // Ensure temp PDFs are deleted if the chunk fails mid-way.
                    foreach ($chunkTempFiles as $f) {
                        @unlink($f);
                    }
                    try { $zip->close(); } catch (\Throwable $e2) {}
                    throw $e;
                }
            });

            // If the chunker marked export failed, stop here (cleanup happens in finally)
            $export->refresh();
            if ($export->status === InvoiceBulkExport::STATUS_FAILED) {
                return;
            }

            // Final close (if open)
            try { $zip->close(); } catch (\Throwable $e) {}

            $disk = Storage::disk('public');
            $dir = 'exports/invoices/'.$invoice->id;
            $disk->makeDirectory($dir);
            $zipName = 'bulk_export_'.$export->id.'.zip';
            $diskPath = $dir.'/'.$zipName;

            $stream = fopen($zipTmpPath, 'rb');
            if ($stream === false) {
                throw new \RuntimeException('Unable to open zip for streaming.');
            }
            $ok = $disk->writeStream($diskPath, $stream);
            if (is_resource($stream)) {
                fclose($stream);
            }
            if ($ok !== true) {
                throw new \RuntimeException('Failed to write zip to storage.');
            }

            @unlink($zipTmpPath);

            $export->update([
                'status' => InvoiceBulkExport::STATUS_READY,
                'file_path' => $diskPath,
                'expires_at' => now()->addDays(2),
                'processed' => $processed,
            ]);
        } catch (\Throwable $e) {
            $export->update([
                'status' => InvoiceBulkExport::STATUS_FAILED,
                'error' => $e->getMessage(),
            ]);
        } finally {
            // Always cleanup temp artifacts if job fails/stops
            try { if ($zip instanceof \ZipArchive) { $zip->close(); } } catch (\Throwable $e) {}
            if (!empty($zipTmpPath) && file_exists($zipTmpPath)) {
                @unlink($zipTmpPath);
            }
            if (!empty($dompdfTmp) && is_dir($dompdfTmp)) {
                @File::deleteDirectory($dompdfTmp);
            }
        }
    }
}


