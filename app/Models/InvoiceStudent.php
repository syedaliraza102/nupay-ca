<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InvoiceStudent extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'student_id',
        'school_id',
        'total_amount',
        'total_paid',
        'remaining_amount',
        'overpaid_amount',
        'payment_status',
        'is_undeposite_funds',
        'code',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'total_paid' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'overpaid_amount' => 'decimal:2',
        'is_undeposite_funds' => 'boolean',
    ];

    // Payment status constants
    public const STATUS_UNPAID = 'unpaid';
    public const STATUS_PARTIALLY_PAID = 'partially-paid';
    public const STATUS_PAID = 'paid';

    public static function getStatusOptions(): array
    {
        return [
            self::STATUS_UNPAID => 'Unpaid',
            self::STATUS_PARTIALLY_PAID => 'Partially Paid',
            self::STATUS_PAID => 'Paid',
        ];
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function latestTransaction(): HasOne
    {
        return $this->hasOne(\App\Models\StudentTransaction::class, 'invoice_student_id')->latestOfMany('payment_date');
    }

    public function studentTransactions(): HasMany
    {
        return $this->hasMany(\App\Models\StudentTransaction::class, 'invoice_student_id');
    }
}
