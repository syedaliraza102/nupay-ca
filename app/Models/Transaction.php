<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class Transaction extends Model
{
    use HasFactory;

    // Status constants
    public const STATUS_RECEIVED = 'received';
    public const STATUS_SCHOOL_MATCHED = 'school matched';
    public const STATUS_STUDENT_MATCHED = 'student matched';
    public const STATUS_STUDENT_MATCHED_WITHOUT_INVOICE = 'student matched without invoice';
    public const STATUS_MANUAL_ALLOCATED = 'manual allocated';
    public const STATUS_NEED_REVIEW = 'need review';
    public const STATUS_OTHER_INCOME = 'allocated as other income';
    public const STATUS_ADMIN_NEED_REVIEW = 'admin need review';
    public const STATUS_FAILED = 'failed';
    public const STATUS_UNDEPOSITED = 'undeposited';
    public const STATUS_DEPOSITED = 'deposited';
    public const STATUS_SMILE_PAID = 'student matched smile paid';

    // Actor constants
    public const ACTOR_AUTOMATIC = 'automatic';
    public const ACTOR_MANUAL = 'manual';

    // Currency constants
    public const CURRENCY_USD = 'usd';
    public const CURRENCY_ZWL = 'zwl';

    // Method constants
    public const METHOD_BANK_TRANSFER = 'bank transfer';
    public const METHOD_MOBILE_MONEY = 'mobile money';
    public const METHOD_CARD_PAYMENT = 'card payment';
    public const METHOD_CASH_DEPOSIT = 'cash deposit';
    public const METHOD_ONLINE_BANKING = 'online banking';
    public const METHOD_DIRECT_DEBIT = 'direct debit';
    public const PAY_BY_CREDIT = 'pay by credit';
    public const METHOD_CASH = 'cash';

    //Type constants
    public const CREDIT = 'credit';
    public const DEBIT = 'debit';
    protected $fillable = [
        'reference',
        'type',
        'method',
        'currency',
        'account_number',
        'bank_name',
        'school_account_id',
        'amount',
        'reason',
        'status',
        'actor',
        'transacted_at',
        'matching_percentage',
        'mismatch_reason',
        'error_message',
        'bank_payload',
        'bank_transaction_id',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transacted_at' => 'datetime',
        'bank_payload' => 'array',
    ];

    public function schoolAccount()
    {
        return $this->belongsTo(SchoolAccount::class);
    }

    /**
     * Get the list of allowable statuses.
     *
     * @return array<int, string>
     */
    public static function statuses(): array
    {
        return [
            self::STATUS_RECEIVED,
            self::STATUS_SCHOOL_MATCHED,
            self::STATUS_STUDENT_MATCHED,
            self::STATUS_NEED_REVIEW,
            self::STATUS_FAILED,
            self::STATUS_STUDENT_MATCHED_WITHOUT_INVOICE,
            self::STATUS_MANUAL_ALLOCATED,
            self::STATUS_ADMIN_NEED_REVIEW,
        ];
    }

    /**
     * Get the list of allowable statuses for schools only.
     *
     * @return array<int, string>
     */
    public static function schoolStatuses(): array
    {
        return [
            self::STATUS_STUDENT_MATCHED,
            self::STATUS_NEED_REVIEW,
            self::STATUS_STUDENT_MATCHED_WITHOUT_INVOICE,
            self::STATUS_MANUAL_ALLOCATED,
        ];
    }

    /**
     * Get the list of allowable currencies.
     *
     * @return array<int, string>
     */
    public static function currencies(): array
    {
        return [
            self::CURRENCY_USD,
            self::CURRENCY_ZWL,
        ];
    }

    /**
     * Get the list of allowable methods.
     *
     * @return array<int, string>
     */
    public static function methods(): array
    {
        return [
            self::METHOD_BANK_TRANSFER,
            self::METHOD_MOBILE_MONEY,
            self::METHOD_CARD_PAYMENT,
            self::METHOD_CASH_DEPOSIT,
            self::METHOD_ONLINE_BANKING,
            self::METHOD_DIRECT_DEBIT,
            self::PAY_BY_CREDIT,
            self::METHOD_CASH,
        ];
    }

    /**
     * Get the list of allowable actors.
     *
     * @return array<int, string>
     */
    public static function actors(): array
    {
        return [
            self::ACTOR_AUTOMATIC,
            self::ACTOR_MANUAL,
        ];
    }

    public function schools(): BelongsToMany
    {
        return $this->belongsToMany(School::class, 'school_transaction')
            ->using(SchoolTransaction::class)
            ->withPivot('student_id')
            ->withTimestamps();
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'student_transaction')
            ->withTimestamps();
    }

    public function studentTransactions()
    {
        return $this->hasMany(\App\Models\StudentTransaction::class);
    }

    public function school(): HasOneThrough
    {
        return $this->hasOneThrough(School::class, SchoolTransaction::class, 'transaction_id', 'id', 'id', 'school_id');
    }

    public function student(): HasOneThrough
    {
        return $this->hasOneThrough(Student::class, SchoolTransaction::class, 'transaction_id', 'id', 'id', 'student_id');
    }
}


