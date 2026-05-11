<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Casts\Attribute;

trait FormatsFx
{
    /**
     * Accessor: trims trailing zeros for amount (max 2 decimals)
     */
    public function amount(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->trimZeros($value, 2),
        );
    }

    /**
     * Accessor: trims trailing zeros for original_amount (max 2 decimals)
     */
    public function originalAmount(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->trimZeros($value, 2),
        );
    }

    /**
     * Accessor: trims trailing zeros for fx_rate (max 4 decimals)
     */
    public function fxRate(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->trimZeros($value, 4),
        );
    }


    /**
     * Trim trailing zeros for a numeric value with a given max precision.
     */
    public function trimZeros($value, int $maxDecimals): ?string
    {
        if ($value === null || $value === '' || !is_numeric($value)) {
            return null;
        }
        $num = (float) $value;
        $fixed = number_format($num, $maxDecimals, '.', '');
        $trimmed = rtrim(rtrim($fixed, '0'), '.');
        return $trimmed === '' ? '0' : $trimmed;
    }
}


