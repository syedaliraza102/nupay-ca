<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Undeposited Fund Receipt</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #111827; font-size: 12px; }
        .container { width: 100%; }
        .section { margin-bottom: 16px; }
        .grid { display: table; width: 100%; table-layout: fixed; }
        .col { display: table-cell; vertical-align: top; }
        .col-6 { width: 50%; }
        .muted { color: #6B7280; }
        .title { font-weight: 600; margin: 0 0 8px; }
        .val { font-size: 14px; font-weight: 600; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 999px; font-size: 11px; background: #FEF3C7; color: #92400E; }
        .box { border: 1px solid #E5E7EB; border-radius: 6px; padding: 12px; }
        .row { margin-bottom: 10px; }
    </style>
</head>
<body>
<div class="container">
    <h2 class="title">Undeposited Fund Details</h2>
    <div class="box">
        <div class="grid">
            <div class="col col-6">
                <div class="row">
                    <div class="muted">Receipt ID</div>
                    <div class="val">UDF-{{ $fund->id }}</div>
                </div>
                <div class="row">
                    <div class="muted">Date / Time</div>
                    <div>{{ optional($fund->received_at)->format('Y-m-d H:i') }}</div>
                </div>
                <div class="row">
                    <div class="muted">Account Type</div>
                    <div>{{ $accountType ?? '-' }}</div>
                </div>
                <div class="row">
                    <div class="muted">Payment Method</div>
                    <div>{{ $paymentMethod ?? 'Cash' }}</div>
                </div>
            </div>
            <div class="col col-6">
                <div class="row">
                    <div class="muted">Amount</div>
                    <div class="val">{{ strtoupper((string) $fund->currency) }} {{ number_format((float) $fund->amount, 2) }}</div>
                </div>
                <div class="row">
                    <div class="muted">Reference</div>
                    <div>{{ $reference }}</div>
                </div>
                <div class="row">
                    <div class="muted">Status</div>
                    <span class="badge">{{ $status }}</span>
                </div>
                <div class="row">
                    <div class="muted">Student</div>
                    <div>
                        @if($student)
                            {{ trim(($student->first_name ?? '').' '.($student->last_name ?? '')) }}
                            @if(!empty($student->admission_no)) / ADM{{ $student->admission_no }} @endif
                        @else
                            —
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

