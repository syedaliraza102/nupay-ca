<?php

namespace App\Console\Commands;

use App\Http\Controllers\PaymentController;
use App\Models\PaymentGatewayTransaction;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class CheckSmilePaymentStatus extends Command
{
    protected $signature = 'payments:smile-check-status';
    protected $description = 'Check Smile pending transactions status';

    public function handle(PaymentController $paymentController): int
    {
        $now = now();
        $pendingStatuses = [
            PaymentGatewayTransaction::STATUS_PENDING,
            PaymentGatewayTransaction::STATUS_INITIATED,
        ];

        $txns = PaymentGatewayTransaction::query()
            ->whereIn('status', $pendingStatuses)
            ->where(function ($q) use ($now) {
                $q->whereNull('next_status_check_at')
                    ->orWhere('next_status_check_at', '<=', $now);
            })
            ->orderBy('id')
            ->limit(50)
            ->get();

        $checked = 0;
        foreach ($txns as $txn) {
            $checked++;
            $txn->last_status_check_at = $now;

            $endpoint = (string) config('services.smile.status_endpoint');
            $endpoint = str_replace('{orderReference}', $txn->order_reference, $endpoint);

            $request = Http::acceptJson();
//            $key = (string) config('services.smile.key');
//            $secret = (string) config('services.smile.secret');
//            if ($key !== '') {
//                $request = $request->withHeaders(['x-api-key' => $key]);
//            }
//            if ($secret !== '') {
//                $request = $request->withHeaders(['x-api-secret' => $secret]);
//            }

            $response = $request->get($endpoint);
            $payload = $response->json();
            if (is_array($payload)) {
                $txn->result_payload = $payload;
            }

            if (!$response->ok()) {
                $txn->error_message = 'Status check failed';
                $txn->next_status_check_at = $now->copy()->addHours(4);
                $txn->save();
                continue;
            }

            $status = strtolower((string) ($payload['status'] ?? ''));
            if (in_array($status, ['success', 'successful', 'paid', 'completed', 'approved'], true)) {
                app()->call([$paymentController, 'applyInvoicePayment'], ['gatewayTxn' => $txn]);
                $txn->status = PaymentGatewayTransaction::STATUS_PAID;
                $txn->save();
                continue;
            }

            if (in_array($status, ['cancel', 'cancelled', 'failed'], true)) {
                $txn->status = in_array($status, ['cancel', 'cancelled'], true)
                    ? PaymentGatewayTransaction::STATUS_CANCELLED
                    : PaymentGatewayTransaction::STATUS_FAILED;
                $txn->save();
                continue;
            }

            if ($txn->next_status_check_at) {
                // second check after 24h still pending → cancel
                $cancelEndpoint = (string) config('services.smile.cancel_endpoint');
                $cancelEndpoint = str_replace('{orderReference}', $txn->order_reference, $cancelEndpoint);
                $cancelResp = $request->post($cancelEndpoint);
                $cancelPayload = $cancelResp->json();
                if (is_array($cancelPayload)) {
                    $txn->response_payload = array_merge($txn->response_payload ?? [], ['cancel' => $cancelPayload]);
                }
                $txn->status = PaymentGatewayTransaction::STATUS_CANCELLED;
                $txn->error_message = 'Auto-cancelled after 4 hours pending';
                $txn->save();
                continue;
            }

            $txn->next_status_check_at = $now->copy()->addHours(4);
            $txn->save();
        }

        $this->info('Checked: '.$checked);

        return Command::SUCCESS;
    }
}
