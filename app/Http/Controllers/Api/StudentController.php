<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InvoiceStudent;
use App\Models\School;
use App\Models\Student;
use App\Models\StudentTransaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    //
    public function getInvoiceDetails(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'base_url' => ['required', 'string', 'max:255'],
            'student_id' => ['required', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $school = School::where('base_url', $data['base_url'])->first();
        if(!$school){
            return response()->json([
                'status' => 'error',
                'message' => 'School not found!',
            ], 404);
        }
        $student = Student::where('external_id', $data['student_id'])->where('school_id', $school->id)->first();
        if(!$student){
            return response()->json([
                'status' => 'error',
                'message' => 'Student not found for this school!',
            ], 404);
        }
        $invoicesQuery = InvoiceStudent::query()
            ->where('school_id', $school->id)
            ->where('student_id', $student->id);
        $totalInvoices = (clone $invoicesQuery)->count();
        $totalPayments = (float) (clone $invoicesQuery)->sum('total_paid');
        $outstandingBalance = (float) (clone $invoicesQuery)->sum('remaining_amount');
        $availableCredits = (float) ($student->balance ?? 0);
        $map = [
            InvoiceStudent::STATUS_PAID => ['success','paid', InvoiceStudent::STATUS_PAID],
            InvoiceStudent::STATUS_PARTIALLY_PAID => ['warning','partially paid', InvoiceStudent::STATUS_PARTIALLY_PAID],
            InvoiceStudent::STATUS_UNPAID => ['danger','unpaid', InvoiceStudent::STATUS_UNPAID],
        ];

        return response()->json([
            'status' => 'success',
            'data' => [
                'invoices_summary' => [
                    'total_invoices' => $totalInvoices,
                    'total_payments' => $totalPayments,
                    'outstanding_balance' => $outstandingBalance,
                    'available_credits' => $availableCredits,
                ],
                'invoices' => $invoicesQuery->with('invoice')->get()->map(function ($invoiceStudent) use ($map) {
                    return [
                        'invoice_no' => $invoiceStudent->invoice?->code,
                        'due_date' => $invoiceStudent->invoice?->due_date,
                        'issue_date' => $invoiceStudent->invoice?->created_at,
                        'amount' => strtoupper(optional($invoiceStudent->invoice)->currency ?? 'USD').' '.number_format((float)$invoiceStudent->total_amount, 2),
                        'total_paid' => strtoupper(optional($invoiceStudent->invoice)->currency ?? 'USD').' '.number_format((float)$invoiceStudent->total_paid, 2),
                        'remaining_amount' => strtoupper(optional($invoiceStudent->invoice)->currency ?? 'USD').' '.number_format(abs((float) ($invoiceStudent->overpaid_amount ?? 0) - (float) ($invoiceStudent->remaining_amount ?? 0)), 2),
                        'status' => $map[$invoiceStudent->payment_status],
                        'is_overdue' => $invoiceStudent->payment_status === InvoiceStudent::STATUS_UNPAID && !empty(optional($invoiceStudent->invoice)->due_date) && \Carbon\Carbon::parse($invoiceStudent->invoice->due_date)->isPast(),
                        'description' => $invoiceStudent->description,
                        'title' => $invoiceStudent->invoice?->title,
                        'payment_link' => $invoiceStudent->payment_status !== InvoiceStudent::STATUS_PAID ? route('invoice.payment.online', ['id' => encrypt($invoiceStudent->id)]) : null,
                        'download_link' => route('api.invoices.student.download.pdf', ['invoiceStudent' => $invoiceStudent->id]),
                    ];
                }),
                'invoice_status_options' => collect(InvoiceStudent::getStatusOptions())
                    ->map(fn($label, $value) => ['value' => $value, 'label' => $label])
                    ->values(),
            ],
        ]);
    }

    public function downloadStudentInvoicePdf(InvoiceStudent $invoiceStudent)
    {

        // Load relationships similar to modal payload
        $invoiceStudent->load([
            'invoice.items',
            'invoice.term',
            'invoice.schoolSession',
            'student',
            'student.studentSession' => function ($q) {
                $q
                    ->with(['schoolClass', 'schoolSection', 'schoolSession'])
                    ->orderByDesc('id');
            },
            'studentTransactions' => function ($q) {
                $q->with('transaction')->orderByDesc('payment_date');
            },
        ]);

        $invoice = $invoiceStudent->invoice;
        $student = $invoiceStudent->student;
        $school  = $invoiceStudent->school;
        $items = $invoice->items ?? collect();
        $currency = strtoupper((string) $invoice->currency);

        $sessions = optional($student)->studentSession ?? collect();
        $invSchoolSessionId = (int) ($invoice?->school_session_id ?? 0);
        $matched = null;
        if (!empty($invSchoolSessionId)) {
            $matched = $sessions->first(function ($ss) use ($invSchoolSessionId) {
                return (int) ($ss->school_session_id ?? 0) === (int) $invSchoolSessionId;
            });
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

        $timeline = $invoiceStudent->studentTransactions->map(function (StudentTransaction $st) use ($invoiceStudent) {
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
        })->values();

        $data = [
            'invoiceStudent' => $invoiceStudent,
            'invoice' => $invoice,
            'student' => $student,
            'items' => $items,
            'currency' => $currency,
            'timeline' => $timeline,
            'net' => (float) ($invoiceStudent->overpaid_amount ?? 0) - (float) ($invoiceStudent->remaining_amount ?? 0),
            'classSection' => $classSection,
            'school' => $school,
        ];

        $pdf = Pdf::loadView('dashboard.invoices.pdf.student', $data);

        $fileName = sprintf('%s_%s.pdf', $invoice->code, $student->admission_no ?? $student->id);
        return $pdf->download($fileName);
    }
}
