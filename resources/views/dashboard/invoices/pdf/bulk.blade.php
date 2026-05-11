<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice - {{ $invoice->code }}</title>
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
            color: #4F69D4;
            margin-top: 2px;
            margin-bottom: 2px;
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
        $statusClass = match($invoiceStudent->payment_status) {
            \App\Models\InvoiceStudent::STATUS_PAID => 'success',
            \App\Models\InvoiceStudent::STATUS_PARTIALLY_PAID => 'warning',
            default => 'danger'
        };
        $statusLabel = (string) $invoiceStudent->payment_status;
        $isOverDue = $invoiceStudent->payment_status === \App\Models\InvoiceStudent::STATUS_UNPAID
            && !empty($invoice->due_date)
            && \Carbon\Carbon::parse($invoice->due_date)->isPast();
        $total = (float) ($invoiceStudent->total_amount ?? 0);
        $paid = (float) ($invoiceStudent->total_paid ?? 0);
        $remaining = (float) ($invoiceStudent->remaining_amount ?? max(0, $total - $paid));
        $overpaid = (float) ($invoiceStudent->overpaid_amount ?? 0);
        $net = (float) $overpaid - (float) $remaining;

        $includeStudentBalance = (bool) ($includeStudentBalance ?? false);
        $customNote = trim((string) ($customNote ?? ''));
        $studentBalance = (float) ($studentBalance ?? ($student->balance ?? 0));
        $studentBalanceCurrency = strtoupper((string) ($studentBalanceCurrency ?? ($student->currency ?? $currency)));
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
                                <h2>INVOICE</h2>
                                <div class="terms">{{ $invoice->title }}</div>
                                <div class="invoice-number">{{ $invoice->code }}</div>
                                <div class="status {{$statusClass}}">{{$statusLabel}} {{ $isOverDue ? '(Overdue)' : '' }}</div>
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
                        <div class="important-box">
                            <h2 class="">IMPORTANT PAYMENT INSTRUCTIONS ⚠️</h2>
                            <p>When making a payment, use TEXT below as your payment reference:</p>
                            <div class="reference-holder">{{ $invoiceStudent->code }}</div>
                            <p>Do not change anything. This ensures your payment is correctly credited.
                            Payments without the correct reference may be delayed.</p>
                            @if($customNote !== '')
                                <p>
                                    {{ $customNote }}
                                </p>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div class="customer-details-holder">
                            <div class="bill-to">
                                <h2>Bill To:</h2>
                                <p>{{ trim(($student->first_name ?? '').' '.($student->last_name ?? '')) }} {{ $student->admission_no ? '('.$student->admission_no . ')' : '' }}</p>
                                <p>{{ $classSection ?? '' }}</p>
                            </div>

                            <div class="dates">
                                <p>Issue Date: {{ optional($invoiceStudent->created_at)->format('Y-m-d') }}</p>
                                <p>Due Date: {{ (string) $invoice->due_date }}</p>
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
                    <th style="text-align:right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $it)
                <tr>
                    <td class="capitalize">{{ $it->title }}</td>
                    <td style="text-align:right;">{{ $currency }} {{ number_format((float) $it->amount, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <table class="totals">
            <tr>
                <td>Total Amount:</td>
                <td class="total">{{ $currency }} {{ number_format($total, 2) }}</td>
            </tr>
            <tr>
                <td>Amount Paid:</td>
                <td class="paid">{{ $currency }} {{ number_format($paid, 2) }}</td>
            </tr>
            <tr>
                <td class="balance-head">Balance Due:</td>
                <td class="balance {{ $net < 0 ? 'danger' : 'success' }}">{{ $net > 0 ? '+' : ($net < 0 ? '-' : '') }} {{ $currency }} {{ number_format(abs($net), 2) }}</td>
            </tr>
            @if($includeStudentBalance)
            <tr>
                <td class="total">Wallet Balance:</td>
                <td class="paid">{{ $studentBalanceCurrency }} {{ number_format($studentBalance, 2) }}</td>
            </tr>
            @endif
        </table>

        <div class="divider"></div>

        @if(!empty($timeline) && count($timeline) > 0)
        <div class="payment-history">
            <h2>Payment History</h2>
            <table class="ph-table">
                <thead>
                    <tr>
                        <th class="no-left-pad">Date</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th class="text-right">Reference</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($timeline as $row)
                    <tr>
                        <td class="no-left-pad">{{ $row['date'] }}</td>
                        <td>
                            {{ strtoupper($currency) }} {{ $row['amount'] }}
                        @php
                            $fxFrom = strtoupper((string)($row['fx_from_code'] ?? ''));
                            $fxTo = strtoupper((string)($row['fx_to_code'] ?? $currency));
                        @endphp
                        @if($fxFrom && $fxTo && $fxFrom !== $fxTo)
                            <div class="muted" style="font-size:10px; color:#DC2626;">
                                Converted {{ $fxFrom }} {{ $row['original_amount'] ?? '' }}
                                @if(!empty($row['fx_rate'])) * {{ rtrim(rtrim((string)$row['fx_rate'], '0'), '.') }} @endif
                                @if(!empty($row['fx_used_date'])) on {{ $row['fx_used_date'] }} @endif
                                → {{ $fxTo }} {{ $row['amount'] }}
                            </div>
                        @endif
                        </td>
                        <td class="capitalize">{{ $row['method'] }}</td>
                        <td class="text-right">{{ $row['reference'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
        {{-- <div class="bank-details">
        <strong>Banking Details</strong>
        Bank Name: FBC Bank<br>
        Currency: USD<br>
        Account Name: Nuclass High School<br>
        Account Number: 6820376559690<br>
        Branch Name: RG Mugabe, Bulawayo<br>
        Branch Code: 8305
    </div> --}}

    </div>
</body>
</html>

