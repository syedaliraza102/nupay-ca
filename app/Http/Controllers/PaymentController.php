<?php

namespace App\Http\Controllers;

use App\Models\InvoiceStudent;
use App\Models\PaymentGatewayTransaction;
use App\Models\SchoolIncome;
use App\Models\StudentTransaction;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    //
    public function invoiceOnlinePayment($id){

        $id = decrypt($id);
        $invoiceStudent = \App\Models\InvoiceStudent::findOrFail($id);
        $invoiceStudent->load('invoice', 'student');
        $map = [
            InvoiceStudent::STATUS_PAID => ['paid', 'success'],
            InvoiceStudent::STATUS_PARTIALLY_PAID => ['partially paid', 'warning'],
            InvoiceStudent::STATUS_UNPAID => ['unpaid', 'danger'],
        ];
        // if($invoiceStudent->payment_status === InvoiceStudent::STATUS_PAID){
        //     return redirect()->back()->with('error', 'This invoice is already paid!');
        // }
        $invoiceCurrency = strtoupper((string) optional($invoiceStudent->invoice)->currency ?? 'USD');
        $amountDue = abs((float) ($invoiceStudent->overpaid_amount ?? 0) - (float) ($invoiceStudent->remaining_amount ?? 0));
        $payCurrency = $invoiceCurrency;
        $displayPayAmount = $amountDue;
        $fxNote = null;
        if (!in_array($invoiceCurrency, ['USD', 'ZWG'], true)) {
            $payCurrency = 'USD';
            try {
                $conv = app(\App\Services\CurrencyService::class)->convertByCode(
                    $amountDue,
                    $invoiceCurrency,
                    $payCurrency,
                    \App\Models\School::findOrFail($invoiceStudent->school_id),
                    now()
                );
                $displayPayAmount = (float) $conv['amount'];
                $fxNote = 'Converted '.$invoiceCurrency.' '.number_format($amountDue, 2).' → '.$payCurrency.' '.number_format($displayPayAmount, 2);
            } catch (\Throwable $e) {
                $fxNote = 'Conversion unavailable. Payment will proceed in USD.';
            }
        }

        return view('payment.index', compact('invoiceStudent', 'map', 'payCurrency', 'displayPayAmount', 'fxNote'));
    }

    public function initiateInvoiceOnlinePayment(Request $request)
    {
        $validated = $request->validate([
            'invoice_id' => ['required'],
            'first_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'mobile_phone_number' => ['nullable', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255'],
            // 'payment_method' => ['required', 'string', 'max:50'],
        ]);

        $invoiceStudentId = decrypt($validated['invoice_id']);
        $invoiceStudent = InvoiceStudent::findOrFail($invoiceStudentId);
        $invoiceStudent->load('invoice', 'student', 'school');

        if ($invoiceStudent->payment_status === InvoiceStudent::STATUS_PAID) {
            return redirect()->back()->with('error', 'This invoice is already paid.');
        }

        $amountDue = abs((float) ($invoiceStudent->overpaid_amount ?? 0) - (float) ($invoiceStudent->remaining_amount ?? 0));
        if ($amountDue <= 0) {
            return redirect()->back()->with('error', 'There is no remaining amount to pay.');
        }

        $invoiceCurrency = strtoupper((string) optional($invoiceStudent->invoice)->currency ?? 'USD');
        $currencyCode = $this->mapCurrencyCode($invoiceCurrency);
        $paymentAmount = $amountDue;
        $fxRate = null;
        $fxUsedDate = null;
        $fxFrom = null;
        $fxTo = null;
        if (!in_array($invoiceCurrency, ['USD', 'ZWG'], true)) {
            $currencyCode = $this->mapCurrencyCode('USD');
            try {
                $conv = app(\App\Services\CurrencyService::class)->convertByCode(
                    $amountDue,
                    $invoiceCurrency,
                    'USD',
                    \App\Models\School::findOrFail($invoiceStudent->school_id),
                    now()
                );
                $paymentAmount = (float) ($conv['amount'] ?? $amountDue);
                $fxRate = $conv['rate'] ?? null;
                $fxUsedDate = $conv['used_date'] ?? null;
                $fxFrom = $invoiceCurrency;
                $fxTo = 'USD';
            } catch (\Throwable $e) {
                $paymentAmount = $amountDue;
            }
        }
        $orderReference = $invoiceStudent->code.'-'.Str::uuid()->toString();
        $resultUrl = app()->environment('local')
            ? config('services.smile.webhook_site_url')
            : route('payments.smile.result');
        $payload = [
            'orderReference' => $orderReference,
            'amount' => $paymentAmount,
            'returnUrl' => route('payments.smile.return', ['orderReference' => $orderReference]),
            'resultUrl' => $resultUrl,
            'itemName' => (string) ($invoiceStudent->invoice?->code ?? 'Invoice Payment'),
            'itemDescription' => (string) ($invoiceStudent->invoice?->description ?? $invoiceStudent->invoice?->title ?? 'Invoice payment'),
            'currencyCode' => $currencyCode,
            'firstName' => (string) ($validated['first_name'] ?? $invoiceStudent->student?->first_name ?? ''),
            'lastName' => (string) ($validated['last_name'] ?? $invoiceStudent->student?->last_name ?? ''),
            'mobilePhoneNumber' => (string) ($validated['mobile_phone_number'] ?? ''),
            'email' => (string) $validated['email'],
            // 'paymentMethod' => (string) $validated['payment_method'],
            'cancelUrl' => route('payments.smile.cancel', ['orderReference' => $orderReference]),
            'failureUrl' => route('payments.smile.failed', ['orderReference' => $orderReference]),
        ];
        $gatewayTxn = PaymentGatewayTransaction::create([
            'invoice_student_id' => $invoiceStudent->id,
            'school_id' => $invoiceStudent->school_id,
            'student_id' => $invoiceStudent->student_id,
            'provider' => 'smile',
            'order_reference' => $orderReference,
            'amount' => $paymentAmount,
            'original_amount' => $amountDue,
            'fx_rate' => $fxRate,
            'fx_from_code' => $fxFrom,
            'fx_to_code' => $fxTo,
            'fx_used_date' => $fxUsedDate,
            'currency_code' => (string) $currencyCode,
            'status' => PaymentGatewayTransaction::STATUS_INITIATED,
            'request_payload' => $payload,
        ]);

        $endpoint = config('services.smile.endpoint');
        $key = config('services.smile.key');
        $secret = config('services.smile.secret');

        $requestBuilder = Http::acceptJson();
        if (!empty($key)) {
            $requestBuilder = $requestBuilder->withHeaders(['x-api-key' => $key]);
        }
        if (!empty($secret)) {
            $requestBuilder = $requestBuilder->withHeaders(['x-api-secret' => $secret]);
        }

        $response = $requestBuilder->post($endpoint, $payload);
        $gatewayTxn->response_payload = $response->json();
        if (!$response->ok()) {
            $gatewayTxn->status = PaymentGatewayTransaction::STATUS_FAILED;
            $gatewayTxn->error_message = 'Failed to initiate payment.';
            $gatewayTxn->save();
            return redirect()
                ->route('payments.smile.response', ['orderReference' => $orderReference, 'status' => 'failed'])
                ->with('error', 'Failed to initiate payment.');
        }

        $resp = $response->json();
        $responseCode = (string) ($resp['responseCode'] ?? '');
        $responseMessage = (string) ($resp['responseMessage'] ?? '');
        if ($responseCode !== '' && $responseCode !== '00') {
            $gatewayTxn->status = PaymentGatewayTransaction::STATUS_FAILED;
            $gatewayTxn->error_message = $responseMessage ?: 'Failed to initiate payment.';
            $gatewayTxn->save();
            return redirect()
                ->route('payments.smile.response', ['orderReference' => $orderReference, 'status' => 'failed'])
                ->with('error', $responseMessage ?: 'Failed to initiate payment.');
        }

        $gatewayTxn->transaction_reference = $resp['transactionReference'] ?? null;
        $redirectUrl = $resp['paymentUrl'] ?? $resp['redirectUrl'] ?? $resp['payment_url'] ?? $resp['url'] ?? null;

        $gatewayTxn->redirect_url = $redirectUrl;
        $gatewayTxn->status = $redirectUrl
            ? PaymentGatewayTransaction::STATUS_PENDING
            : PaymentGatewayTransaction::STATUS_INITIATED;
        $gatewayTxn->save();

        if ($redirectUrl) {
            return redirect()->away($redirectUrl);
        }

        $gatewayTxn->status = PaymentGatewayTransaction::STATUS_FAILED;
        $gatewayTxn->error_message = 'Payment initiation response missing redirect url.';
        $gatewayTxn->save();
        return redirect()
            ->route('payments.smile.response', ['orderReference' => $orderReference, 'status' => 'failed'])
            ->with('error', 'Payment initiation response missing redirect url.');
    }

    public function handleSmileReturn(Request $request, string $orderReference)
    {
//        $txn = PaymentGatewayTransaction::where('order_reference', $orderReference)->first();
//        if (!$txn) {
//            return redirect()->route('payments.smile.response', ['orderReference' => $orderReference, 'status' => 'return']);
//
//        }
        return redirect()->route('payments.smile.response', ['orderReference' => $orderReference, 'status' => 'return']);
    }

    public function handleSmileCancel(string $orderReference)
    {
        return $this->redirectCancelledPayment($orderReference, 'cancelled', 'Payment was cancelled.');

    }

    public function handleSmileFailed(string $orderReference)
    {
        return $this->redirectCancelledPayment($orderReference, 'failed', 'Payment failed.');
    }

    private function redirectCancelledPayment(string $orderReference, string $status, string $message)
    {
        $txn = PaymentGatewayTransaction::where('order_reference', $orderReference)->first();
        if (!$txn) {
            return redirect('/')->with('error', 'Payment reference not found.');
        }

        if ($txn->status !== PaymentGatewayTransaction::STATUS_PAID) {
            $txn->status = $status === 'cancelled'
                ? PaymentGatewayTransaction::STATUS_CANCELLED
                : PaymentGatewayTransaction::STATUS_FAILED;
            $txn->save();
        }

        return redirect()
            ->route('payments.smile.response', ['orderReference' => $orderReference, 'status' => $status])
            ->with('error', $message);
    }

    public function showSmileResponse(string $orderReference, string $status)
    {
        $txn = PaymentGatewayTransaction::where('order_reference', $orderReference)->first();
        $status = strtolower($status);
        $message = match ($status) {
            'cancel', 'cancelled' => 'Payment was cancelled. You can close this page.',
            'failed' => 'Payment failed. You can close this page.',
            'return' => 'Payment submitted. You can close this page.',
            'paid' => 'Payment completed. You can close this page.',
            default => 'Payment update received. You can close this page.',
        };

        return view('payment.response', [
            'message' => $message,
            'status' => $status,
            'transaction' => $txn,
        ]);
    }

    public function applyInvoicePayment(PaymentGatewayTransaction $gatewayTxn): void
    {
        DB::transaction(function () use ($gatewayTxn) {
            $invoiceStudent = InvoiceStudent::findOrFail($gatewayTxn->invoice_student_id);
            $invoiceStudent->loadMissing('invoice');
            if ($invoiceStudent->payment_status === InvoiceStudent::STATUS_PAID) {
                return;
            }

            $paymentAmount = (float) $gatewayTxn->amount;
            $totalAmount = (float) $invoiceStudent->total_amount;
            $invoiceCurrency = strtoupper((string) optional($invoiceStudent->invoice)->currency ?? 'USD');
            $paymentCurrency = match ((string) $gatewayTxn->currency_code) {
                '840' => 'USD',
                '924' => 'ZWG',
                default => $invoiceCurrency,
            };
            $appliedAmount = (float) ($gatewayTxn->original_amount ?? $paymentAmount);
            $fxRate = null;
            $fxUsedDate = $gatewayTxn->fx_used_date;
            $fxFrom = null;
            $fxTo = null;

            if ($paymentCurrency !== $invoiceCurrency) {
                $fxFrom = $paymentCurrency;
                $fxTo = $invoiceCurrency;
                if ($gatewayTxn->fx_rate && $gatewayTxn->fx_from_code && $gatewayTxn->fx_to_code) {
                    $rate = (float) $gatewayTxn->fx_rate;
                    if (
                        strtoupper((string) $gatewayTxn->fx_from_code) === $invoiceCurrency
                        && strtoupper((string) $gatewayTxn->fx_to_code) === $paymentCurrency
                        && $rate > 0
                    ) {
                        $fxRate = round(1 / $rate, 8);
                    } else {
                        $fxRate = $rate;
                    }
                }
            }

            $newTotalPaid = (float) $invoiceStudent->total_paid + $appliedAmount;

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

            StudentTransaction::create([
                'school_id' => $invoiceStudent->school_id,
                'student_id' => $invoiceStudent->student_id,
                'transaction_id' => null,
                'payment_gateway_transaction_id' => $gatewayTxn->id,
                'invoice_student_id' => $invoiceStudent->id,
                'amount' => $appliedAmount,
                'original_amount' => $paymentAmount,
                'currency' => $invoiceCurrency,
                'fx_rate' => $fxRate,
                'fx_from_code' => $fxFrom,
                'fx_to_code' => $fxTo,
                'fx_used_date' => $fxUsedDate,
                'type' => StudentTransaction::TYPE_SMILE_PAYMENT,
                'method_type' => (string) $gatewayTxn->payment_method ?: Transaction::METHOD_ONLINE_BANKING,
                'payment_date' => now(),
            ]);

            SchoolIncome::create([
                'school_id' => $invoiceStudent->school_id,
                'transaction_id' => null,
                'payment_gateway_transaction_id' => $gatewayTxn->id,
                'category_id' => \App\Models\Category::defaultIdForSchool($invoiceStudent->school_id, \App\Models\Category::TYPE_INCOME),
                'invoice_student_id' => $invoiceStudent->id,
                'source' => SchoolIncome::SOURCE_SMILE_PAYMENT,
                'type' => SchoolIncome::TYPE_SMILE_PAYMENT,
                'amount' => $appliedAmount,
                'original_amount' => $paymentAmount,
                'fx_rate' => $fxRate,
                'fx_from_code' => $fxFrom,
                'fx_to_code' => $fxTo,
                'fx_used_date' => $fxUsedDate,
                'currency' => $invoiceCurrency,
                'method' => (string) $gatewayTxn->payment_method ?: Transaction::METHOD_ONLINE_BANKING,
                'is_undeposite_funds' => false,
                'received_at' => now(),
                'notes' => 'Smile payment',
            ]);
        });
    }

    private function mapCurrencyCode(string $code): string
    {
        $upper = strtoupper(trim($code));
        return match ($upper) {
            'USD' => '840',
            'ZWG', 'ZWL' => '924',
            default => '840',
        };
    }


    public function handleSmileResult(Request $request)
    {
        $payload = $request->all();
        $orderReference = $payload['orderReference']  ?? null;
        $transactionReference = $payload['reference'] ?? null;
        if (!$orderReference && !$transactionReference) {
            return response()->json(['message' => 'Missing order reference'], 422);
        }

        $txn = PaymentGatewayTransaction::query()
            ->when($orderReference, fn ($q) => $q->where('order_reference', $orderReference))
            ->when(!$orderReference && $transactionReference, fn ($q) => $q->where('transaction_reference', $transactionReference))
            ->first();
        if (!$txn) {
            return response()->json(['message' => 'Reference not found'], 404);
        }

        $txn->result_payload = $payload;
        $status = strtolower((string) ($payload['status'] ?? $payload['paymentStatus'] ?? $payload['transactionStatus'] ?? ''));
        $webhookMethod = (string) ($payload['paymentOption']);
        if ($webhookMethod !== '') {
            $txn->payment_method = $webhookMethod;
        }
        if (in_array($status, ['success', 'successful', 'paid', 'completed', 'approved'], true)) {
            if ($txn->status !== PaymentGatewayTransaction::STATUS_PAID) {
                $this->applyInvoicePayment($txn);
                $txn->status = PaymentGatewayTransaction::STATUS_PAID;
            }
        } elseif (in_array($status, ['cancel', 'cancelled', 'failed'], true)) {
            $txn->status = in_array($status, ['cancel', 'cancelled'], true)
                ? PaymentGatewayTransaction::STATUS_CANCELLED
                : PaymentGatewayTransaction::STATUS_FAILED;
            $txn->save();
            return response()->json(['message' => 'ok']);
        } elseif ($status !== '') {
            $txn->status = $status;
        }
        $txn->save();

        return response()->json(['message' => 'ok']);
    }

}
