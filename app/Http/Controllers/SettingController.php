<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Currency;
use App\Models\User;
use App\Http\Requests\StoreCurrencyRequest;
use App\Http\Requests\UpdateCurrencyRequest;
use App\Http\Requests\SetSchoolDefaultCurrencyRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\School;
use App\Http\Requests\SetAdminDefaultCurrencyRequest;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreExchangeRatesRequest;
use App\Models\CurrencyDailyRate;

class SettingController extends Controller
{
    //
    public function index()
    {
        $title = 'General Settings';
        return view('dashboard.settings.general', compact('title'));
    }

    public function currencies()
    {
        $user = Auth::user();
        if (!$user->hasRole(User::ROLE_SCHOOL_ADMIN) && !$user->hasRole(User::ROLE_ADMIN)) {
            abort(403, 'Only school admins can access currencies.');
        }
        $title = 'Currency Settings';
        $currencies = Currency::orderBy('created_at', 'desc')->get();
        $school = null;
        $baseCurrency = null;
        $rateCurrencies = collect();
        if (Auth::check() && Auth::user()->school_id) {
            $school = School::find(Auth::user()->school_id);
        }
        if (Auth::check()) {
            if (Auth::user()->hasRole(User::ROLE_ADMIN)) {
                $baseCurrency = Currency::where('is_default', true)->first();
            } elseif ($school && $school->default_currency_id) {
                $baseCurrency = Currency::find($school->default_currency_id);
            }
        }
        if ($baseCurrency) {
            $rateCurrencies = Currency::where('id', '!=', $baseCurrency->id)->orderBy('code')->get();
        }
        return view('dashboard.settings.currencies', compact('title', 'currencies', 'school', 'baseCurrency', 'rateCurrencies'));
    }

    public function storeCurrency(StoreCurrencyRequest $request)
    {
        $user = $request->user();

        if (!$user || !$user->hasRole(User::ROLE_ADMIN)) {
            abort(403, 'Only admin can create currencies.');
        }

        $data = $request->validated();
        $data['symbol_position'] = $data['symbol_position'] ?? 'left';
        $data['is_active'] = $data['is_active'] ?? true;
        $data['is_default'] = $data['is_default'] ?? false;
        Currency::create($data);

        return redirect()->back()->with('success', 'Currency created successfully.');
    }

    public function setSchoolDefaultCurrency(SetSchoolDefaultCurrencyRequest $request)
    {
        $user = $request->user();
        if (!$user || !$user->hasRole(User::ROLE_SCHOOL_ADMIN)) {
            abort(403, 'Only school admin can set default currency.');
        }
        $school = School::findOrFail($user->school_id);
        if ($school->default_currency_id) {
            return redirect()->back()->with('error', 'Default currency already set.');
        }
        $school->default_currency_id = $request->validated()['currency_id'];
        $school->save();
        return redirect()->back()->with('success', 'Default currency set successfully.');
    }

    public function setAdminDefaultCurrency(SetAdminDefaultCurrencyRequest $request)
    {
        $user = $request->user();
        if (!$user || !$user->hasRole(User::ROLE_ADMIN)) {
            abort(403, 'Only admin can change base currency.');
        }
        $currencyId = $request->validated()['currency_id'];
        DB::transaction(function () use ($currencyId) {
            Currency::query()->update(['is_default' => false]);
            Currency::where('id', $currencyId)->update(['is_default' => true]);
        });
        return redirect()->back()->with('success', 'Base currency updated successfully.');
    }

    public function storeExchangeRates(StoreExchangeRatesRequest $request)
    {
        $user = $request->user();
        $isAdmin = $user && $user->hasRole(User::ROLE_ADMIN);
        $isSchoolAdmin = $user && $user->hasRole(User::ROLE_SCHOOL_ADMIN);
        if (!$isAdmin && !$isSchoolAdmin) {
            abort(403, 'Unauthorized');
        }

        $date = $request->validated()['selected_date'];
        $rates = $request->validated()['rates'] ?? [];

        // Determine base currency and scope
        $schoolId = null;
        if ($isAdmin) {
            $baseCurrency = Currency::where('is_default', true)->firstOrFail();
        } else {
            $school = School::findOrFail($user->school_id);
            if (!$school->default_currency_id) {
                return redirect()->back()->with('error', 'Set school default currency first.');
            }
            $baseCurrency = Currency::findOrFail($school->default_currency_id);
            $schoolId = $school->id;
        }

        // Build upsert rows
        $rows = [];
        foreach ($rates as $currencyId => $unitsPerBase) {
            if (!$unitsPerBase) {
                continue;
            }
            if ((int)$currencyId === (int)$baseCurrency->id) {
                continue;
            }
            $rows[] = [
                'currency_id' => (int)$currencyId,
                'base_currency_id' => (int)$baseCurrency->id,
                'school_id' => $schoolId,
                'rate_date' => $date,
                'units_per_base' => $unitsPerBase,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if (empty($rows)) {
            return redirect()->back()->with('error', 'Please provide at least one rate.');
        }

        DB::table('currency_daily_rates')->upsert(
            $rows,
            ['currency_id', 'base_currency_id', 'school_id', 'rate_date'],
            ['units_per_base', 'updated_at']
        );

        return redirect()->back()->with('success', 'Exchange rates saved.');
    }

    public function fetchExchangeRates(Request $request)
    {
        $request->validate([
            'date' => ['required', 'date'],
        ]);
        $user = $request->user();
        $isAdmin = $user && $user->hasRole(User::ROLE_ADMIN);
        $isSchoolAdmin = $user && $user->hasRole(User::ROLE_SCHOOL_ADMIN);
        if (!$isAdmin && !$isSchoolAdmin) {
            abort(403, 'Unauthorized');
        }
        $date = $request->input('date');

        $schoolId = null;
        if ($isAdmin) {
            $baseCurrency = Currency::where('is_default', true)->first();
        } else {
            $school = School::find($user->school_id);
            $baseCurrency = $school && $school->default_currency_id ? Currency::find($school->default_currency_id) : null;
            $schoolId = $school?->id;
        }

        if (!$baseCurrency) {
            return response()->json([
                'success' => true,
                'base_currency_id' => null,
                'rates' => [],
            ]);
        }

        $rows = CurrencyDailyRate::query()
            ->where('base_currency_id', $baseCurrency->id)
            ->where('rate_date', $date)
            ->when(!$isAdmin, fn($q) => $q->where('school_id', $schoolId))
            ->get(['currency_id', 'units_per_base']);

        // If no rates on that date, fallback to the latest previous date
        if ($rows->isEmpty()) {
            $prevDate = CurrencyDailyRate::query()
                ->where('base_currency_id', $baseCurrency->id)
                ->when(!$isAdmin, fn($q) => $q->where('school_id', $schoolId))
                ->where('rate_date', '<', $date)
                ->max('rate_date');

            if ($prevDate) {
                $rows = CurrencyDailyRate::query()
                    ->where('base_currency_id', $baseCurrency->id)
                    ->where('rate_date', $prevDate)
                    ->when(!$isAdmin, fn($q) => $q->where('school_id', $schoolId))
                    ->get(['currency_id', 'units_per_base']);
            }
        }

        $rates = [];
        foreach ($rows as $row) {
            $rates[(int)$row->currency_id] = (string)$row->units_per_base;
        }

        return response()->json([
            'success' => true,
            'base_currency_id' => $baseCurrency->id,
            'rates' => $rates,
            'used_date' => $rows->isEmpty() ? null : ($rows->first()?->rate_date?->format('Y-m-d') ?? $date),
        ]);
    }
    public function updateCurrency(UpdateCurrencyRequest $request, Currency $currency)
    {
        $user = $request->user();
        if (!$user || !$user->hasRole(User::ROLE_ADMIN)) {
            abort(403, 'Only admin can update currencies.');
        }
        $data = $request->validated();
        $data['symbol_position'] = $data['symbol_position'] ?? 'left';
        $currency->update($data);
        return redirect()->back()->with('success', 'Currency updated successfully.');
    }

    public function destroyCurrency(Request $request, Currency $currency)
    {
        $user = $request->user();
        if (!$user || !$user->hasRole(User::ROLE_ADMIN)) {
            abort(403, 'Only admin can delete currencies.');
        }
        // Prevent delete if any school is using this as default
        $inUse = School::where('default_currency_id', $currency->id)->exists();
        if ($inUse) {
            return redirect()->back()->with('error', 'Cannot delete currency: one or more schools are using it as their default currency.');
        }
        $currency->delete();
        return redirect()->back()->with('success', 'Currency deleted successfully.');
    }
}
