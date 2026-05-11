<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolExpense extends Model
{
    use HasFactory;

    public const SOURCE_BANKFEED = 'bank feed';
    public const SOURCE_MANUAL = 'manual';

    public const STATUS_DONE = 'done';
    public const STATUS_NEED_REVIEW = 'need review';
    public const STATUS_CASH_IN_HAND = 'cash in hand';

    protected $fillable = [
        'school_id', 'transaction_id', 'vendor_id', 'category_id',
        'source', 'status', 'method', 'reference', 'school_account_id',
        'amount', 'currency', 'received_at', 'notes',
        'original_amount', 'fx_rate', 'fx_from_code', 'fx_to_code', 'fx_used_date',
    ];

    protected $casts = [
        'amount' => 'float',
        'received_at' => 'datetime',
        'original_amount' => 'float',
        'fx_rate' => 'decimal:8',
        'fx_used_date' => 'date',
    ];

    public static function statuses(): array
    {
        return [
            self::STATUS_NEED_REVIEW,
            self::STATUS_DONE,
            self::STATUS_CASH_IN_HAND,
        ];
    }

    public function school(): BelongsTo { return $this->belongsTo(School::class); }
    public function transaction(): BelongsTo { return $this->belongsTo(Transaction::class); }
    public function schoolAccount(): BelongsTo { return $this->belongsTo(SchoolAccount::class, 'school_account_id'); }
    public function vendor(): BelongsTo { return $this->belongsTo(SchoolVendor::class, 'vendor_id'); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function attachments(): HasMany { return $this->hasMany(SchoolExpenseAttachment::class, 'school_expense_id'); }
}


