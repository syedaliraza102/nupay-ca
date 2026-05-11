<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentGatewayTransaction extends Model
{
    use HasFactory;

    public const STATUS_INITIATED = 'initiated';
    public const STATUS_PENDING = 'pending';
    public const STATUS_PAID = 'paid';
    public const STATUS_FAILED = 'failed';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'invoice_student_id',
        'school_id',
        'student_id',
        'provider',
        'order_reference',
        'transaction_reference',
        'amount',
        'original_amount',
        'fx_rate',
        'fx_from_code',
        'fx_to_code',
        'fx_used_date',
        'currency_code',
        'payment_method',
        'status',
        'redirect_url',
        'error_message',
        'last_status_check_at',
        'next_status_check_at',
        'request_payload',
        'response_payload',
        'result_payload',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'original_amount' => 'decimal:2',
        'fx_rate' => 'decimal:8',
        'fx_used_date' => 'date',
        'last_status_check_at' => 'datetime',
        'next_status_check_at' => 'datetime',
        'request_payload' => 'array',
        'response_payload' => 'array',
        'result_payload' => 'array',
    ];

    public function invoiceStudent(): BelongsTo
    {
        return $this->belongsTo(InvoiceStudent::class);
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
