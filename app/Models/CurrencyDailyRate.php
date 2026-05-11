<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CurrencyDailyRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'currency_id',
        'base_currency_id',
        'school_id',
        'rate_date',
        'units_per_base',
    ];

    protected $casts = [
        'rate_date' => 'date',
        'units_per_base' => 'decimal:8',
    ];

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function baseCurrency(): BelongsTo
    {
        return $this->belongsTo(Currency::class, 'base_currency_id');
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}


