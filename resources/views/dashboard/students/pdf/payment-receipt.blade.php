<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Payment Receipt</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
            font-size: 14px;
            color: #000;
            margin: 0;
            padding: 30px;
        }

        .container {
            width: 100%;
        }

        .header {
            margin-bottom: 30px;
        }

        .school-details {
            line-height: 1.5;
        }

        .school-details .title {
            font-size: 16px;
            font-weight: bold;
        }

        .muted {
            font-size: 10px;
            font-weight: medium;
        }

        .invoice-title {
            text-align: right;
        }

        .invoice-title h2 {
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 2em;
        }

        .invoice-title .terms {
            font-size: 12px;
            font-weight: bold;
        }

        .invoice-number {
            font-size: 12px;
            font-size: 10px;
            font-weight: bold;
            /* color: #4F69D4; */
            margin-top: 2px;
            margin-bottom: 2px;
        }

        .invoice-number span {
            color: #4F69D4;
        }

        .status {
            font-size: 10px;
            font-weight: medium;
            text-transform: uppercase;
        }

        .warning {
            color: #fd8905 !important;
        }

        .success {
            color: #1C6C09 !important;
        }

        .danger {
            color: #B81800 !important;
        }

        .details {
            margin-bottom: 30px;
        }

        .important-box {
            border: 1px solid #CBD0DD;
            border-radius: 4px;
            padding: 8px;
            min-width: 350px;
            text-align: center;
        }

        .important-box h2 {
            font-size: 12px;
            font-weight: bold;
            color: #B81800;
            margin-bottom: 4px;
            text-transform: uppercase;
        }

        .important-box p{
            font-size: 10px;
            font-weight: medium;
            margin: 0;
        }

        .important-box .reference-holder {
            /* width: 100%; */
            padding: 4px;
            border: 1px solid #9FA6BC;
            font-size: 12px;
            font-weight: bold;
            margin-top: 4px;
            margin-bottom: 4px;
        }

        .payment-id{
            margin-top: 4px;
            padding: 8px;
            border: 1px dashed #000;
            min-width: 185px;
            display: inline-block;
            font-size: 14px;
            font-weight: bold;
        }

        .customer-details-holder {
            min-width: 180px;
        }

        .bill-to {
            text-align: right;
            margin-bottom: 9px;
        }

        .bill-to h2 {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .bill-to p {
            font-size: 12px;
            font-weight: medium;
            margin-bottom: 4px;
        }

        .dates {
            text-align: right;
        }

        .dates p {
            font-size: 10px;
            font-weight: medium;
            margin-bottom: 4px;
        }

        .large-dates{
            text-align: left;
        }

        .large-dates p{
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .items th,
        .items td {
            padding: 4px 8px;
            border-bottom: 1px solid #E5E7EB;
            text-align: left;
        }

        .items th {
            background: #E3E6ED;
            font-size: 14px;
            font-weight: bold;
            line-height: 15px;
            border-top: 1px solid #3E465B;
        }

        .items td {
            font-size: 12px;
            color: #222834;
        }

        .items tr:last-child td {
            border-bottom: 0;
        }

        .totals {
            margin-top: 10px;
            width: 40%;
            margin-left: auto;
        }

        .totals td {
            padding: 4px 8px;
            border: none;
            font-size: 12px;
            color: #222834;
            text-align: right;
        }

        .totals .paid {
            color: #1C6C09;
        }

        .totals .balance-head {
            font-weight: bold;
        }

        .totals .balance {
            font-weight: bold;
        }

        .divider {
            width: 100%;
            height: 8px;
            background-color: #3E465B;
        }

        .payment-history {
            margin-top: 36px;
        }

        .payment-history h2 {
            font-size: 12px;
            font-weight: semibold;
            margin-bottom: 12px;
        }

        .ph-table th {
            text-align: left;
            padding: 5px 8px;
            font-weight: bold;
            font-size: 11px;
            color: #374151;
            border-bottom: 1px solid #E5E7EB;
        }

        .ph-table td {
            padding: 4px 8px;
            font-size: 11px;
            color: #222834;
            border-top: 1px solid #E5E7EB;
        }

        .no-left-pad {
            padding-left: 0 !important;
        }

        .text-right {
            text-align: right !important;
        }

        .uppercase{
            text-transform: uppercase !important;
        }

        .capitalize{
            text-transform: capitalize !important;
        }

        .bank-details {
            margin-top: 30px;
            font-size: 13px;
            line-height: 1.6;
        }

        .bank-details strong {
            display: block;
            margin-bottom: 8px;
        }

        @media print {
            body {
                -webkit-print-color-adjust: exact;
            }
        }

    </style>
</head>

<body>
    @php
        $school = $item->school;
        $student = $item->student;
        $reference =
                    $item->transaction?->reference ??
                    $item->invoiceStudent?->code
                    ?? '';
    @endphp
    <div class="container">

        <div class="header">
            <table>
                <tbody>
                    <tr>
                        <td>
                            <div class="school-details">
                                <h2 class="title">{{$school->name ?? '-'}}</h2>
                                <div class="muted">{{$school->sch_address ?? '-'}}</div>
                                <div class="muted">Email: {{$school->admin_email ?? '-'}}</div>
                            </div>
                        </td>
                        <td>
                            <div class="invoice-title">
                                <h2>PAYMENT RECEIPT</h2>
                                {{-- <div class="terms">{{ optional($invoice->term)->name ?? '' }} {{ optional($invoice->schoolSession)->name ?? '' }}</div> --}}
                                <div class="terms">{{ optional(optional($item->invoiceStudent)->invoice)->title ?? '-' }}</div>
                                <div class="invoice-number">Invoice Number: <span>{{ optional($item->invoiceStudent)->invoice->code ?? '-' }}</span></div>
                                {{-- <div class="status {{$statusClass}}">{{$statusLabel}} {{ $isOverDue ? '(Overdue)' : '' }}</div> --}}
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>


        <table class="details">
            <tbody>
                <tr>
                    <td>
                        {{-- <div class="important-box">
                            <h2 class="">IMPORTANT PAYMENT INSTRUCTIONS ⚠️</h2>
                            <p>When making a payment, use TEXT below as your payment reference:</p>
                            <div class="reference-holder">{{ $invoiceStudent->code }}</div>
                            <p>Do not change anything. This ensures your payment is correctly credited.
                            Payments without the correct reference may be delayed.</p>
                        </div> --}}
                        <div class="dates large-dates">
                            <p>Date: {{optional($item->payment_date)->format('Y-m-d') ?? ''}}</p>
                            {{-- <p>Due Date: {{ (string) $invoice->due_date }}</p> --}}
                        </div>
                        <div class="payment-id">PAYMENT ID: {{ $reference }}</div>
                    </td>
                    <td>
                        <div class="customer-details-holder">
                            <div class="bill-to">
                                <h2>Student Details:</h2>
                                <p>{{trim(($student->first_name ?? '').' '.($student->last_name ?? '')) ?: '-'}} {{ $student->admission_no ? '('.$student->admission_no . ')' : '' }}</p>
                                <p>
                                    @php $sessions = $student->studentSession; @endphp
                                    @if(($sessions ?? collect())->count() > 0)
                                    {{ $sessions->map(fn($s) => trim((optional($s->schoolClass)->name ?? 'N/A').' ('.(optional($s->schoolSection)->name ?? 'N/A').')'))->implode(', ') }}
                                    @else
                                    -
                                    @endif
                                </p>
                            </div>


                        </div>
                    </td>
                </tr>
            </tbody>
        </table>

        <table class="items">
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Mode</th>
                    <th style="text-align:right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="capitalize">{{ optional(optional($item->invoiceStudent)->invoice)->title ?? 'Manual Payment' }}</td>
                    <td  class="capitalize">{{$item->method_type ?? optional($item->transaction)->method ?? ''}}</td>
                    <td style="text-align:right;">
                        <span class="uppercase">{{optional(optional($item->invoiceStudent)->invoice)->currency ?? 'USD'}}</span> {{number_format(optional($item->invoiceStudent)->total_amount ?? 0, 2)}}</td>
                </tr>
            </tbody>
        </table>

        <table class="totals">
            <tr>
                <td>Amount Paid:</td>
                <td class="paid">{!! optional($item)->paid_amount_html ?? '' !!}</td>
            </tr>
            @if($item?->invoiceStudent?->payment_status === \App\Models\InvoiceStudent::STATUS_PARTIALLY_PAID)
            @php
                $currencyUnit = strtoupper(optional(optional($item->invoiceStudent)->invoice)->currency ?? '');
                $paidAmount = optional($item->invoiceStudent)->total_paid ?? 0;

                $partialRemainingAmount = optional($item->invoiceStudent)->overpaid_amount - optional($item->invoiceStudent)->remaining_amount ?? 0;
            @endphp
            <tr>
                <td class="balance-head">Invoice Balance:</td>
                <td class="balance danger">{{ $currencyUnit }} {{ $partialRemainingAmount }}</td>
            </tr>
            @else
                <tr>
                    <td class="balance-head">Invoice Balance:</td>
                    <td class="balance success"><span class="uppercase">{{optional(optional($item->invoiceStudent)->invoice)->currency ?? 'USD'}}</span> 0.00</td>
                </tr>
            @endif
        </table>

        <div class="divider"></div>

    </div>
</body>
</html>

