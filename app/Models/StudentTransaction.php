<?php

namespace App\Models;

use App\Traits\FormatsFx;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentTransaction extends Model
{
    use HasFactory , FormatsFx;

    const TYPE_ADMIN_TRANSACTION = 'admin transaction';
    const TYPE_PAY_BY_BALANCE = 'pay by balance';
    const TYPE_ALLOCATED = 'allocated';
    const TYPE_UNDEPOSITED_FUNDS = 'undeposited funds';
    const TYPE_SMILE_PAYMENT = 'smile payment';

    protected $fillable = [
        'school_id',
        'student_id',
        'transaction_id',
        'payment_gateway_transaction_id',
        'invoice_student_id',
        'school_undeposited_fund_id',
        'amount',
        'original_amount',
        'currency',
        'fx_rate',
        'fx_from_code',
        'fx_to_code',
        'fx_used_date',
        'type',
        'method_type',
        'payment_date',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'original_amount' => 'decimal:2',
        'fx_rate' => 'decimal:8',
        'payment_date' => 'datetime',
        'fx_used_date' => 'date',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function invoiceStudent(): BelongsTo
    {
        return $this->belongsTo(InvoiceStudent::class, 'invoice_student_id');
    }

    public function undepositedFund(): BelongsTo
    {
        return $this->belongsTo(SchoolUndepositedFund::class, 'school_undeposited_fund_id');
    }
}


