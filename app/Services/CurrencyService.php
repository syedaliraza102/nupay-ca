<?php

namespace App\Services;

use App\Models\Currency;
use App\Models\CurrencyDailyRate;
use App\Models\School;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CurrencyService
{
    /**
     * Convert an amount from one currency code to another using the school's base currency (or global base),
     * leveraging currency_daily_rates with fallback to the latest prior date if exact date is missing.
     *
     * @param float $amount
     * @param string $fromCode e.g. 'USD'
 * @param string $toCode e.g. 'AUD'
 * @param \App\Models\School $school
 * @param \DateTimeInterface|string $atDate date of transaction/rate (Y-m-d or DateTime)
 * @return array{amount: float, rate: float, used_date: string, base_currency_id: int}
 * @throws \Exception
 */
    public function convertByCode(float $amount, string $fromCode, string $toCode, School $school, \DateTimeInterface|string $atDate): array
    {
        $fromCode = strtoupper(trim($fromCode));
        $toCode = strtoupper(trim($toCode));
        if ($fromCode === '' || $toCode === '') {
            throw new \Exception('Currency code missing for conversion.');
        }
        if ($fromCode === $toCode) {
            return ['amount' => round($amount, 2), 'rate' => 1.0, 'used_date' => $this->normalizeDate($atDate), 'base_currency_id' => $this->resolveBaseCurrencyId($school)];
        }

        $from = Currency::whereRaw('LOWER(code) = ?', [Str::lower($fromCode)])->first();
        $to = Currency::whereRaw('LOWER(code) = ?', [Str::lower($toCode)])->first();
        if (!$from || !$to) {
            throw new \Exception("Unknown currency code(s): from={$fromCode}, to={$toCode}");
        }

        $baseId = $this->resolveBaseCurrencyId($school);
        $date = $this->normalizeDate($atDate);

        // rP: units of from per 1 base; rT: units of to per 1 base
        $rP = $from->id === $baseId ? 1.0 : $this->getUnitsPerBase($from->id, $baseId, $school->default_currency_id ? $school->id : null, $date);
        $rT = $to->id === $baseId ? 1.0 : $this->getUnitsPerBase($to->id, $baseId, $school->default_currency_id ? $school->id : null, $date, $usedDate);

        // If from is base and to is base, set usedDate to requested date
        if (!isset($usedDate)) {
            $usedDate = $date;
        }

        if ($rP <= 0 || $rT <= 0) {
            throw new \Exception('Invalid FX rate for conversion.');
        }

        $cross = $rT / $rP;
        $converted = round($amount * $cross, 2);

        return ['amount' => $converted, 'rate' => $cross, 'used_date' => $usedDate, 'base_currency_id' => $baseId];
    }

    /**
     * Get the number of units of $currencyId per 1 unit of $baseCurrencyId at or before $date.
     * If no school-specific rate exists and $schoolId is provided, fallback to global (NULL) rates.
     *
     * @param int $currencyId
     * @param int $baseCurrencyId
     * @param int|null $schoolId
     * @param string $date Y-m-d
     * @param string|null $usedDate (by-ref) the actual rate_date used
     * @return float
     * @throws \Exception
     */
    public function getUnitsPerBase(int $currencyId, int $baseCurrencyId, ?int $schoolId, string $date, ?string &$usedDate = null): float
    {
        // First try scoped to school if provided
        $query = CurrencyDailyRate::query()
            ->where('currency_id', $currencyId)
            ->where('base_currency_id', $baseCurrencyId)
            ->when($schoolId !== null, fn($q) => $q->where('school_id', $schoolId))
            ->whereDate('rate_date', '<=', $date)
            ->orderByDesc('rate_date');

        $row = $query->first();
        if (!$row && $schoolId !== null) {
            // Fallback to global rates if no school-specific rate exists
            $row = CurrencyDailyRate::query()
                ->where('currency_id', $currencyId)
                ->where('base_currency_id', $baseCurrencyId)
                ->whereNull('school_id')
                ->whereDate('rate_date', '<=', $date)
                ->orderByDesc('rate_date')
                ->first();
        }

        if (!$row) {
            throw new \Exception('No FX rate found for currency ID '.$currencyId.' vs base '.$baseCurrencyId.' on or before '.$date);
        }

        $usedDate = $row->rate_date->format('Y-m-d');
        return (float) $row->units_per_base;
    }

    /**
     * Resolve the base currency id for a school (school default if present, else global default).
     *
     * @param \App\Models\School $school
     * @return int
     * @throws \Exception
     */
    public function resolveBaseCurrencyId(School $school): int
    {
        if ($school->default_currency_id) {
            return (int) $school->default_currency_id;
        }
        $global = Currency::where('is_default', true)->first();
        if (!$global) {
            throw new \Exception('No global base currency configured.');
        }
        return (int) $global->id;
    }

    private function normalizeDate(\DateTimeInterface|string $at): string
    {
        if ($at instanceof \DateTimeInterface) {
            return $at->format('Y-m-d');
        }
        return substr((string)$at, 0, 10);
    }
}


