<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SchoolUndepositedFund extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id',
        'invoice_student_id',
        'school_account_id',
        'amount',
        'currency',
        'received_at',
        'notes',
        'status',
        'deposited_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'received_at' => 'datetime',
        'deposited_at' => 'datetime',
    ];

    public const STATUS_UNDEPOSITED = 'undeposited';
    public const STATUS_PENDING = 'pending';
    public const STATUS_DEPOSITED = 'deposited';

    public function invoiceStudent(): BelongsTo
    {
        return $this->belongsTo(InvoiceStudent::class);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(SchoolAccount::class, 'school_account_id');
    }

    public function deposits(): BelongsToMany
    {
        return $this->belongsToMany(
            SchoolUndepositedDeposit::class,
            'school_undeposited_deposit_items',
            'school_undeposited_fund_id',
            'school_undeposited_deposit_id'
        )->withTimestamps();
    }
}


