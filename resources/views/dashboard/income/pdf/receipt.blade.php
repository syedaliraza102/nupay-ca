<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Income Receipt</title>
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
        .badge { display: inline-block; padding: 3px 8px; border-radius: 999px; font-size: 11px; background: #EEF2FF; color: #1D4ED8; }
        .box { border: 1px solid #E5E7EB; border-radius: 6px; padding: 12px; }
        .row { margin-bottom: 10px; }
    </style>
</head>
<body>
<div class="container">
    <h2 class="title">Transaction Details</h2>
    <div class="box">
        <div class="grid">
            <div class="col col-6">
                <div class="row">
                    <div class="muted">Transaction ID</div>
                    <div class="val">INC-{{ $income->id }}</div>
                </div>
                <div class="row">
                    <div class="muted">Date / Time</div>
                    <div>{{ optional($income->received_at)->format('Y-m-d H:i') }}</div>
                </div>
                <div class="row">
                    <div class="muted">Source</div>
                    <div>{{ $income->source }}</div>
                </div>
                <div class="row">
                    <div class="muted">Bank</div>
                    <div>{{ $bank }}</div>
                </div>
                <div class="row">
                    <div class="muted">Payment Method</div>
                    <div>{{ $income->method }}</div>
                </div>
            </div>
            <div class="col col-6">
                <div class="row">
                    <div class="muted">Amount</div>
                    <div class="val">
                        {{ $income->amount }}
                        @php
                            $fxFrom = strtoupper((string)($income->fx_from_code ?? ''));
                            $fxTo = strtoupper((string)($income->fx_to_code ?? $income->currency));
                        @endphp
                        @if($fxFrom && $fxTo && $fxFrom !== $fxTo)
                            <div class="muted" style="font-size:10px; color:#DC2626; font-weight: normal;">
                                Converted {{ $fxFrom }} {{ $income->original_amount ?? '' }}
                                @if(!empty($income->fx_rate)) * {{ rtrim(rtrim((string)$income->fx_rate, '0'), '.') }} @endif
                                → {{ $fxTo }} {{ $income->amount }}
                            </div>
                        @endif
                    </div>
                </div>
                <div class="row">
                    <div class="muted">Currency</div>
                    <div>{{ strtoupper($income->currency) }}</div>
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
                    <div class="muted">Current Student</div>
                    <div>
                        @if($student)
                            {{ trim(($student->first_name ?? '').' '.($student->last_name ?? '')) }}
                            @if(!empty($student->admission_no)) / ADM{{ $student->admission_no }} @endif
                        @else
                            —
                        @endif
                    </div>
                </div>
                <div class="row">
                    <div class="muted">Current Category</div>
                    <div>{{ optional($income->category)->name ?? '—' }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>


