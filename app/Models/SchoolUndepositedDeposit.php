<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SchoolUndepositedDeposit extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id',
        'reference_code',
        'currency',
        'total_amount',
        'total_paid',
        'remaining_amount',
        'overpaid_amount',
        'status',
        'total_items',
        'created_by',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'total_paid' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'overpaid_amount' => 'decimal:2',
        'total_items' => 'integer',
    ];

    public const STATUS_UNPAID = 'unpaid';
    public const STATUS_PARTIAL = 'partial paid';
    public const STATUS_PAID = 'paid';

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function items(): BelongsToMany
    {
        return $this->belongsToMany(
            SchoolUndepositedFund::class,
            'school_undeposited_deposit_items',
            'school_undeposited_deposit_id',
            'school_undeposited_fund_id'
        )->withTimestamps();
    }

    public function income(): HasOne
    {
        return $this->hasOne(SchoolIncome::class, 'school_undeposited_deposit_id');
    }
}


