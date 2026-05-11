<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\SchoolAccount;
use App\Models\SchoolExpense;
use App\Models\SchoolVendor;
use App\Models\Transaction;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\AllocateExpenseRequest;
use App\Http\Requests\StoreExpenseRequest;
use App\Services\AttachmentService;
use App\Services\CurrencyService;
use App\Models\Currency;
use App\Models\SchoolExpenseAttachment;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class ExpenseController extends Controller
{
    //
    public function index(){
        $this->authorize('canView', SchoolExpense::class);
        $schoolId = Auth::user()->school_id;
        $user = Auth::user();
        $expensesQuery = SchoolExpense::where('school_id', $schoolId)
            ->with(['transaction', 'vendor', 'category', 'schoolAccount'])
            ->orderByDesc('received_at')
            ->orderByDesc('id');
        $banksQuery = SchoolAccount::where('school_id', $schoolId)
            ->where('type', '!=' ,SchoolAccount::TYPE_UNDEPOSITED_FUNDS);
        $bankAccountQuery = SchoolAccount::with('currency')
            ->where('school_id', $schoolId)
            ->where('type', SchoolAccount::TYPE_CASH_ON_HAND);
        if (! $user->hasRole([User::ROLE_ADMIN, User::ROLE_SCHOOL_ADMIN])) {
            $allowedIds = $user->accounts()
                ->where('school_id', $schoolId)
                ->pluck('school_accounts.id')
                ->all();
            $expensesQuery->whereIn('school_account_id', $allowedIds ?: [-1]);
            $banksQuery->whereIn('id', $allowedIds ?: [-1]);
            $bankAccountQuery->whereIn('id', $allowedIds ?: [-1]);
        }
        $expenses = $expensesQuery->get();
        $banks = $banksQuery->get();
        $bank_account = $bankAccountQuery->get();

        $vendors = SchoolVendor::where('school_id', $schoolId)->orderBy('name')->get(['id','name']);
        $categories = Category::where('school_id', $schoolId)->where('type', Category::TYPE_EXPENSE)->orderBy('name')->get(['id','name']);
        $currencies = collect(Transaction::currencies());
        $statuses = collect(\App\Models\SchoolExpense::statuses());
        $school = School::where('id', $schoolId)->first();
        $schoolCashInHand = $school->hand_in_cash;

        return view('dashboard.expense.index', compact('expenses','banks', 'bank_account', 'vendors','categories','currencies','statuses','schoolCashInHand'));
    }

    public function details(Request $request)
    {
        $user = Auth::user();
        $schoolId = $user->school_id;
        $id = $request->expense;

        $row = SchoolExpense::with(['transaction', 'vendor', 'category'])
            ->where('school_id', $schoolId)
            ->findOrFail($id);

        $status = (string) $row->status;
        $statusClass = match($status){
            \App\Models\SchoolExpense::STATUS_DONE => 'success',
            \App\Models\SchoolExpense::STATUS_CASH_IN_HAND => 'info',
            default => 'warning',
        };

        return response()->json([
            'id' => $row->id,
            'received_at' => optional($row->received_at)->format('Y-m-d H:i'),
            'source' => (string) $row->source,
            'bank' => (string) ($row->schoolAccount->account_show_name ?? $row->schoolAccount->bank_name ?? '-'),
            'method' => (string) ($row->method ?? ''),
            'amount' => (float) $row->amount,
            'currency' => (string) $row->currency,
            'original_amount' => $row->original_amount,
            'fx_rate' => $row->fx_rate,
            'fx_from_code' => $row->fx_from_code,
            'fx_to_code' => $row->fx_to_code,
            'fx_used_date' => $row->fx_used_date,
            'reference' => (string) ($row->reference ?? ''),
            'status' => [ 'value' => $status, 'class' => $statusClass ],
            'vendor_name' => (string) optional($row->vendor)->name,
            'category' => (string) optional($row->category)->name,
            'notes' => (string) ($row->notes ?? ''),
            'show_allocate_form' => $row->status === SchoolExpense::STATUS_NEED_REVIEW,
        ]);
    }

    public function store(StoreExpenseRequest $request)
    {
        $user = Auth::user();
        $storedPath = null;
        $this->authorize('create', SchoolExpense::class);

        DB::beginTransaction();
        try {
            $school = School::findOrFail($user->school_id);
            $amount = (float) $request->input('amount');

            if (($school->hand_in_cash ?? 0) <= 0) {
                throw new \Exception('Insufficient cash on hand.');
            }
            if ($amount > (float) $school->hand_in_cash) {
                throw new \Exception('Amount exceeds available cash on hand.');
            }

            // validate belongs-to-school constraints
            $vendor = SchoolVendor::where('school_id', $user->school_id)->findOrFail((int) $request->input('vendor_id'));
            $category = Category::where('school_id', $user->school_id)
                ->where('type', Category::TYPE_EXPENSE)
                ->findOrFail((int) $request->input('category'));

            $accountId = (int) $request->input('bank_account');
            $account = SchoolAccount::where('school_id', $user->school_id)->findOrFail($accountId);

            $targetCurrency = optional($school->defaultCurrency)->code
                ?: optional(Currency::where('is_default', true)->first())->code
                ?: 'USD';
            $sourceCurrency = (string) ($account->currency->code ?? $targetCurrency);
            $appliedAmount = $amount;
            $fxRate = null;
            $fxUsedDate = null;
            if (strtoupper($targetCurrency) !== strtoupper($sourceCurrency)) {
                $conv = app(CurrencyService::class)
                    ->convertByCode($amount, $sourceCurrency, $targetCurrency, $school, $request->input('date'));
                $appliedAmount = $conv['amount'];
                $fxRate = $conv['rate'];
                $fxUsedDate = $conv['used_date'];
            }

            $expense = SchoolExpense::create([
                'school_id' => $user->school_id,
                'transaction_id' => null,
                'vendor_id' => $vendor->id,
                'category_id' => $category->id,
                'source' => SchoolExpense::SOURCE_MANUAL,
                'status' => SchoolExpense::STATUS_DONE,
                'school_account_id' => $account->id,
                'method' => (string) $request->input('method'),
                'reference' => (string) ($request->input('reference') ?? ''),
                'amount' => $appliedAmount,
                'currency' => strtoupper((string) $targetCurrency),
                'original_amount' => $amount,
                'fx_rate' => $fxRate,
                'fx_from_code' => strtoupper((string) $sourceCurrency),
                'fx_to_code' => strtoupper((string) $targetCurrency),
                'fx_used_date' => $fxUsedDate,
                'received_at' => $request->input('date'),
                'notes' => (string) ($request->input('notes') ?? ''),
            ]);

            // deduct from school's hand in cash
            $school->hand_in_cash = (float) $school->hand_in_cash - $amount;
            $school->save();

            if ($request->hasFile('receipt')) {
                $file = $request->file('receipt');
                $path = 'attachments/schools/' . $user->school_id . '/expense';
                $customFilename = 'expense_' . $expense->id . '_' . str_replace('.', '', microtime(true)) . '.' . $file->getClientOriginalExtension();

                $attachmentService = app(\App\Services\AttachmentService::class);
                $uploadData = $attachmentService->upload($file, $path, $customFilename);
                $storedPath = $uploadData['path'];

                SchoolExpenseAttachment::create([
                    'school_id' => $user->school_id,
                    'school_expense_id' => $expense->id,
                    'path' => $uploadData['path'],
                    'original_name' => $uploadData['original_name'],
                    'mime' => $uploadData['mime'],
                    'size' => $uploadData['size'],
                ]);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Expense created successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            try {
                if ($storedPath) {
                    app(AttachmentService::class)->delete($storedPath);
                }
            } catch (\Throwable $e2) {}

            return redirect()->back()->with('error', 'Failed to create expense: ' . $e->getMessage());
        }
    }

    public function allocate(AllocateExpenseRequest $request)
    {
        $user = Auth::user();
        $storedPath = null;

        DB::beginTransaction();
        try {
            $expenseId = (int) $request->input('expense_id');
            $expense = SchoolExpense::where('school_id', $user->school_id)
                ->where('status' , SchoolExpense::STATUS_NEED_REVIEW)
                ->findOrFail($expenseId);
            $this->authorize('canAllocate', $expense);
            // validate category belongs to this school and is an expense type
            $category = Category::where('school_id', $user->school_id)
                ->where('type', Category::TYPE_EXPENSE)
                ->findOrFail((int) $request->input('category_id'));

            $isCashOnHand = $request->cash_on_hand;

            if ($isCashOnHand) {
                $expense->vendor_id = null;
                $expense->status = \App\Models\SchoolExpense::STATUS_CASH_IN_HAND;
                if ($request->filled('bank_account')) {
                    $accountId = (int) $request->input('bank_account');
                    $account = SchoolAccount::where('school_id', $user->school_id)->find($accountId);
                    if ($account) {
                        $expense->school_account_id = $account->id;
                    }
                }

                // increase school's hand_in_cash by expense amount
                $school = School::findOrFail($expense->school_id);
                $school->hand_in_cash = (float) ($school->hand_in_cash ?? 0) + (float) $expense->amount;
                $school->save();
            } else {
                $vendorId = (int) $request->input('vendor_id');
                $vendor = SchoolVendor::where('school_id', $user->school_id)->findOrFail($vendorId);
                $expense->vendor_id = $vendor->id;
                $expense->status = \App\Models\SchoolExpense::STATUS_DONE;
            }

            $expense->category_id = $category->id;
            $expense->notes = (string) ($request->input('notes') ?? $expense->notes);
            $expense->save();

            // Optional receipt upload
            if ($request->hasFile('receipt')) {
                $file = $request->file('receipt');
                $path = 'attachments/schools/' . $expense->school_id . '/expense';
                $customFilename = 'expense_' . $expense->id . '_' . str_replace('.', '', microtime(true)) . '.' . $file->getClientOriginalExtension();

                $attachmentService = app(AttachmentService::class);
                $uploadData = $attachmentService->upload($file, $path, $customFilename);
                $storedPath = $uploadData['path'];

                SchoolExpenseAttachment::create([
                    'school_id' => $expense->school_id,
                    'school_expense_id' => $expense->id,
                    'path' => $uploadData['path'],
                    'original_name' => $uploadData['original_name'],
                    'mime' => $uploadData['mime'],
                    'size' => $uploadData['size'],
                ]);
            }
            DB::commit();
            return redirect()->back()->with('success', 'Expense allocated successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            try {
                if ($storedPath) {
                    app(AttachmentService::class)->delete($storedPath);
                }
            } catch (\Throwable $e2) {}

            return redirect()->back()->with('error', 'Failed to allocate expense: ' . $e->getMessage());
        }
    }


    public function assignCategory(\App\Http\Requests\AssignExpenseCategoryRequest $request)
    {
        $user = Auth::user();

        DB::beginTransaction();
        try {
            $expenseId = $request->input('expense_id');
            $categoryId = (int) $request->input('category');

            $expense = SchoolExpense::where('school_id', $user->school_id)->findOrFail($expenseId);
            $this->authorize('update', $expense);

            $category = Category::where('school_id', $user->school_id)
                ->where('type', Category::TYPE_EXPENSE)
                ->findOrFail($categoryId);

            $expense->category_id = $category->id;
            $expense->save();

            DB::commit();
            return redirect()->back()->with('success', 'Category assigned successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to assign category: '.$e->getMessage());
        }
    }
}
