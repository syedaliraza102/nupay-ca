<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentBalanceHistory extends Model
{
    use HasFactory;

    protected $table = 'student_balance_history';

    protected $fillable = [
        'school_id',
        'student_id',
        'invoice_student_id',
        'transaction_id',
        'student_transaction_id',
        'is_added',
        'amount',
        'currency',
        'balance_before',
        'balance_after',
        'description',
    ];

    protected $casts = [
        'is_added' => 'boolean',
        'amount' => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after' => 'decimal:2',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function invoiceStudent(): BelongsTo
    {
        return $this->belongsTo(InvoiceStudent::class, 'invoice_student_id');
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Transaction::class);
    }

    public function studentTransaction(): BelongsTo
    {
        return $this->belongsTo(\App\Models\StudentTransaction::class, 'student_transaction_id');
    }
}

