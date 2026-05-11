<?php

namespace App\Models;

use App\Traits\FormatsFx;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolIncome extends Model
{
    use HasFactory , FormatsFx;

    protected $table = 'school_incomes';

    public const SOURCE_BANKFEED = 'bank feed';
    public const SOURCE_MANUAL = 'manual';
    public const SOURCE_BY_BALANCE = 'pay by balance';
    public const SOURCE_SMILE_PAYMENT = 'smile payment';
    public const TYPE_AUTO = 'auto';
    public const TYPE_MARK_OTHER = 'mark as other';
    public const TYPE_ALLOCATE_STUDENT = 'allocate to student';
    public const TYPE_ALLOCATE_UDF = 'allocate to undeposited funds';
    public const TYPE_ALLOCATE_MULTI = 'allocate to multi student';
    public const TYPE_PAY_BY_CREDIT = 'pay by credit';
    public const TYPE_MANUAL_CREATED = 'manual created';
    public const TYPE_SMILE_PAYMENT = 'smile payment';

    protected $fillable = [
        'school_id',
        'transaction_id',
        'payment_gateway_transaction_id',
        'category_id',
        'invoice_student_id',
        'school_undeposited_deposit_id',
        'source',
        'type',
        'amount',
        'original_amount',
        'fx_rate',
        'fx_from_code',
        'fx_to_code',
        'fx_used_date',
        'currency',
        'method',
        'payer_name',
        'is_undeposite_funds',
        'received_at',
        'notes',
    ];

    protected $casts = [
        'amount' => 'float',
        'original_amount' => 'float',
        'fx_rate' => 'decimal:8',
        'received_at' => 'datetime',
        'fx_used_date' => 'date',
    ];

    public static function sources(): array
    {
        return [
            self::SOURCE_MANUAL,
            self::SOURCE_BANKFEED,
            self::SOURCE_BY_BALANCE,
            self::SOURCE_SMILE_PAYMENT,
        ];
    }

    public static function types(): array
    {
        return [
            self::TYPE_AUTO,
            self::TYPE_MARK_OTHER,
            self::TYPE_ALLOCATE_STUDENT,
            self::TYPE_ALLOCATE_UDF,
            self::TYPE_ALLOCATE_MULTI,
            self::TYPE_PAY_BY_CREDIT,
            self::TYPE_MANUAL_CREATED,
            self::TYPE_SMILE_PAYMENT,
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function invoiceStudent(): BelongsTo
    {
        return $this->belongsTo(InvoiceStudent::class);
    }

    public function undepositedDeposit(): BelongsTo
    {
        return $this->belongsTo(SchoolUndepositedDeposit::class, 'school_undeposited_deposit_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(SchoolIncomeAttachment::class, 'school_income_id');
    }
}


