<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use App\Models\School;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\SchoolAccount;
use App\Services\SyncTransactionService;
use Illuminate\Support\Carbon;
use App\Http\Requests\StoreTransactionRequest;

class TransactionController extends Controller
{
    //
    public function index(){
        $transactions = Transaction::with(['schools.accounts'])->latest()->get();

        $schools = \App\Models\School::query()->orderBy('name')->pluck('name');
        $statuses = collect(Transaction::statuses());
        $currencies = Currency::all();
        $methods = collect(Transaction::methods());
        $actors = collect(Transaction::actors());

        $total_usd = Transaction::where('currency', 'usd')->sum('amount');


        return view('dashboard.transactions.index', compact('transactions', 'schools', 'statuses', 'currencies', 'methods', 'actors', 'total_usd'));
    }

    public function store(StoreTransactionRequest $request)
    {
        $validated = $request->validated();
        $transactedAt = !empty($request->datetime)
            ? Carbon::parse($request->datetime)
            : now();


        $transaction = Transaction::create([
            'reference' => $validated['reference'],
            'type' => $validated['type'],
            'method' => $validated['method'],
            'currency' => $validated['currency'],
            'account_number' => $validated['account_number'],
            'bank_name' => $validated['bank_name'],
            'amount' => $validated['amount'],
            'reason' => $validated['reason'] ?? null,
            'status' => Transaction::STATUS_RECEIVED,
            'actor' => $validated['actor'] ?? 'automatic',
            'transacted_at' => $transactedAt,
        ]);
        // Defer all matching logic to service and surface errors
        try {
            app(SyncTransactionService::class)->sync($transaction);
            return redirect()->back()->with('success', 'Transaction created successfully.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Failed to process transaction: ' . $e->getMessage());
        }
    }
}
