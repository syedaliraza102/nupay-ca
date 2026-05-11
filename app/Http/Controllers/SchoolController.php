<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateSchoolAccountRequest;
use App\Models\School;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\SchoolAccount;
use App\Models\SchoolUndepositedFund;
use App\Models\SchoolUndepositedDeposit;
use App\Models\SchoolIncome;
use Yajra\DataTables\DataTables;
use App\Http\Requests\StoreSchoolAccountsRequest;
use App\Http\Requests\StoreSchoolAccountRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\Currency;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\StudentTransaction;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Jobs\FetchBankStatementJob;

class SchoolController extends Controller
{
    //
    public function index(){
        $schools = School::withCount('accounts')
            ->with('accounts')
            ->latest()
            ->get();

        $primaryBanks = SchoolAccount::query()
            ->where('type', SchoolAccount::TYPE_PRIMARY)
            ->whereNotNull('bank_name')
            ->distinct()
            ->orderBy('bank_name')
            ->pluck('bank_name');

        $totalSchools = School::count();
        $activeCount = School::where('status', School::STATUS_ACTIVE)->count();
        $pendingCount = School::where('status', School::STATUS_PENDING)->count();
        $inactiveCount = School::where('status', School::STATUS_INACTIVE)->count();

        return view('dashboard.schools.index', compact('schools', 'primaryBanks', 'totalSchools', 'activeCount', 'pendingCount', 'inactiveCount'));
    }

//    public function storeAccounts(StoreSchoolAccountsRequest $request)
//    {
//        $validated = $request->validated();
//
//        $schoolId = decrypt($validated['school_id']);
//        $school = School::findOrFail($schoolId);
//
//        $map = [
//            SchoolAccount::TYPE_PRIMARY => ['account_no' => $validated['primary_account'] ?? null, 'bank_name' => $validated['primary_bank']??null],
//            SchoolAccount::TYPE_LOCAL => ['account_no' => $validated['local_account'] ?? null, 'bank_name' => $validated['local_bank']??null],
//            SchoolAccount::TYPE_SAVINGS => ['account_no' => $validated['savings_account'] ?? null, 'bank_name' => $validated['savings_bank']??null],
//            SchoolAccount::TYPE_CASH_ON_HAND => ['account_no' => $validated['cash_hand_account'] ?? null, 'bank_name' => $validated['cash_hand_bank']??null],
//        ];
//
//        foreach ($map as $type => $item) {
//            if ($item['account_no'] === null || $item['account_no'] === '') {
//                continue;
//            }
//
//            // If this account number exists for another school, block and show error
//            $linkedToOtherSchool = SchoolAccount::where('account_number', $item['account_no'])
//                ->where('school_id', '!=', $school->id)
//                ->exists();
//
//            if ($linkedToOtherSchool) {
//                return redirect()->back()
//                    ->with('error' , 'Account number '.$item['account_no'].' is already linked to another school.')
//                    ->withInput();
//            }
//
//            // If this account number already exists for this school (any type), skip (no-op)
//            $existsForThisSchool = SchoolAccount::where('account_number', $item['account_no'])
//                ->where('school_id', $school->id)
//                ->exists();
//
//            if ($existsForThisSchool) {
//                continue;
//            }
//
//            // Otherwise create a new record
//            SchoolAccount::create([
//                'school_id' => $school->id,
//                'type' => $type,
//                'account_number' => $item['account_no'],
//                'bank_name' => $item['bank_name'],
//            ]);
//        }
//
//        return redirect()->back()->with('success', 'Accounts saved successfully.');
//    }

    public function details(Request $request){
        $schoolId = decrypt($request->id);
        $school = School::with('accounts')->findOrFail($schoolId);
        $user = Auth::user();
        $transactionsQuery = Transaction::with(['schools.accounts', 'schoolAccount'])
            ->whereHas('schools', function ($q) use ($school) {
                $q->where('schools.id', $school->id);
            });
        // $transactions = $transactionsQuery
        //     ->latest()
        //     ->get();

        $statuses = collect(Transaction::statuses());
        $currencies = Currency::all();
        $methods = collect(Transaction::methods());
        $actors = collect(Transaction::actors());

        $allowedIds = null;
        if (! $user->hasRole([User::ROLE_ADMIN, User::ROLE_SCHOOL_ADMIN])) {
            $allowedIds = $user->accounts()
                ->where('school_id', $schoolId)
                ->pluck('school_accounts.id')
                ->all();
        }
        $accountsForOverview = $school->accounts;
        if (is_array($allowedIds)) {
            $accountsForOverview = $accountsForOverview->whereIn('id', $allowedIds ?: [-1]);
        }

        // For Transactions/Income/Expense tabs, show assigned accounts only
        $banksAllQuery = SchoolAccount::query()
            ->where('school_id', $schoolId);
        if (is_array($allowedIds)) {
            $banksAllQuery->whereIn('id', $allowedIds ?: [-1]);
        }
        $banksAll = $banksAllQuery->orderBy('account_show_name')->get();

        // For Undeposited Funds tab, we need actual undeposited accounts
        $undepositedAccountsQuery = SchoolAccount::query()
            ->where('school_id', $schoolId)
            ->where('type', SchoolAccount::TYPE_UNDEPOSITED_FUNDS)
            ->orderBy('account_show_name');
        // Non admin/school-admin can only see assigned accounts
        if (is_array($allowedIds)) {
            $undepositedAccountsQuery->whereIn('id', $allowedIds ?: [-1]);
        }
        $undepositedAccounts = $undepositedAccountsQuery->get();

        if (is_array($allowedIds)) {
            $transactionsQuery->whereIn('school_account_id', $allowedIds ?: [-1]);
        }

        $total_usd = $transactionsQuery->where('currency', Transaction::CURRENCY_USD)->where('type', 'credit')
        // ->get();
        ->sum('amount');
        // dd($total_usd);
        $cash_in_hand = $school->hand_in_cash;
        $countsQuery = Transaction::query()->whereHas('schools', function ($q) use ($school) {
            $q->where('schools.id', $school->id);
        });
        if (is_array($allowedIds)) {
            $countsQuery->whereIn('school_account_id', $allowedIds ?: [-1]);
        }
        $transactionCount = (clone $countsQuery)->count();
        $transactionIncomeCount = (clone $countsQuery)->where('type', Transaction::CREDIT)->count();
        $transactionExpenseCount = (clone $countsQuery)->where('type', Transaction::DEBIT)->count();

        $udfCountQuery = SchoolUndepositedFund::where('school_id', $school->id);
        if (is_array($allowedIds)) {
            $udfCountQuery->whereIn('school_account_id', $allowedIds ?: [-1]);
        }
        $transactionUndepositedCount = $udfCountQuery->count();
        // dd($transactionCount, $transactionIncomeCount, $transactionExpenseCount);
        // return view('dashboard.transactions.index', compact('transactions', 'statuses', 'currencies', 'methods', 'actors', 'total_usd'));
        return view('dashboard.schools.details', compact('school', 'accountsForOverview', 'transactionCount', 'transactionIncomeCount', 'transactionExpenseCount', 'transactionUndepositedCount', 'statuses', 'currencies', 'methods', 'actors', 'total_usd', 'banksAll', 'undepositedAccounts', 'cash_in_hand'));
    }

    public function storeNewAccount(StoreSchoolAccountRequest $request)
    {
        $validated = $request->validated();
        $schoolId = decrypt($validated['school_id']);
        $school = School::findOrFail($schoolId);

        $type = $validated['account_type'];
        $data = [
            'school_id' => $school->id,
            'type' => $type,
            'account_number' => null,
            'bank_name' => null,
            'account_show_name' => null,
            'currency_id' => null,
        ];

        if ($type === SchoolAccount::TYPE_ACCOUNT) {
            // Check account number uniqueness across schools
            $accountNo = $validated['bank_account_no'] ?? null;
            if (!empty($accountNo)) {
                $existsElsewhere = SchoolAccount::where('account_number', $accountNo)
                    ->exists();
                if ($existsElsewhere) {
                    return redirect()->back()
                        ->with('error' , 'Account number '.$accountNo.' is already linked to school.')
                        ->withInput();
                }
            }
            $data['bank_name'] = $validated['bank_account_name'] ?? null;
            $data['account_show_name'] = $validated['bank_diplay_name'] ?? null;
            $data['account_number'] = $accountNo;
            $data['currency_id'] = $validated['bank_currency'] ?? null;
            $data['account_password'] = SchoolAccount::encryptAccountPassword($validated['bank_account_password']);
        } elseif ($type === SchoolAccount::TYPE_UNDEPOSITED_FUNDS) {
            $data['bank_name'] = null;
            $data['account_show_name'] = $validated['undeposited_account_name'] ?? null;
            $data['currency_id'] = $validated['undeposited_currency'] ?? null;
        } elseif ($type === SchoolAccount::TYPE_CASH_ON_HAND) {
            $data['bank_name'] = null;
            $data['account_show_name'] = $validated['cash_account_name'] ?? null;
            $data['currency_id'] = $validated['cash_currency'] ?? null;
        }

        SchoolAccount::create($data);

        return redirect()->back()->with('success', 'Account created successfully.');
    }
    public function getData(School $school , Request $request, $type){
        if(!$request->ajax()){
            abort(404);
        }

        $schoolId = $school->id;
        if (!$schoolId) {
            return DataTables::of(collect())->make(true);
        }

        // Handle undeposited funds with dummy data
        if ($type === 'undepositedfunds') {
            $this->authorize('accessUndepositedFunds', 'dashboard');
            $user = Auth::user();
            $query = SchoolUndepositedFund::query()
                ->with(['account', 'invoiceStudent.student', 'invoiceStudent.invoice', 'deposits.income'])
                ->where('school_id', $schoolId)
                ->orderByDesc('id');

            // Non admin/school-admin can only see undeposited funds for assigned accounts
            if (! $user->hasRole([User::ROLE_ADMIN, User::ROLE_SCHOOL_ADMIN])) {
                $allowedIds = $user->accounts()
                    ->where('school_id', $schoolId)
                    ->pluck('school_accounts.id')
                    ->all();
                $query->whereIn('school_account_id', $allowedIds ?: [-1]);
            }

            if ($request->filled('timeFilter')) {
                $time = (string) $request->get('timeFilter');
                $now = now();
                if ($time === 'today') {
                    $query->whereDate('received_at', $now->toDateString());
                } elseif ($time === 'last 7 days') {
                    $query->where('received_at', '>=', $now->copy()->subDays(7));
                } elseif ($time === 'last 30 days') {
                    $query->where('received_at', '>=', $now->copy()->subDays(30));
                }
            }

            // Explicit filters (sent from frontend on each AJAX request)
            if ($request->filled('bank_id')) {
                $query->where('school_account_id', (int) $request->get('bank_id'));
            }
            if ($request->filled('currency')) {
                $query->where('currency', (string) $request->get('currency'));
            }
            if ($request->filled('status')) {
                $query->where('status', (string) $request->get('status'));
            }

            return DataTables::of($query)
                ->filter(function ($q) use ($request) {
                    // Global search box
                    $search = (string) ($request->input('search.value') ?? '');
                    if ($search !== '') {
                        $like = "%{$search}%";
                        $q->where(function ($w) use ($like) {
                            $w->where('amount', 'like', $like)
                                ->orWhere('currency', 'like', $like)
                                ->orWhereHas('account', function ($qa) use ($like) {
                                    $qa->where('account_show_name', 'like', $like)
                                        ->orWhere('bank_name', 'like', $like);
                                })
                                ->orWhereHas('invoiceStudent.student', function ($qs) use ($like) {
                                    $qs->where('first_name', 'like', $like)
                                        ->orWhere('last_name', 'like', $like)
                                        ->orWhere('admission_no', 'like', $like);
                                })
                                ->orWhereHas('invoiceStudent.invoice', function ($qi) use ($like) {
                                    $qi->where('code', 'like', $like)
                                        ->orWhere('title', 'like', $like);
                                });
                        });
                    }

                    // Note: explicit filters are applied outside this closure (bank_id/currency/status).
                })
                ->addColumn('checkbox_select', function ($row) {
                    $currency = strtoupper((string) ($row->currency ?? ''));
                    $amount = (float) ($row->amount ?? 0);
                    $accountId = (int) ($row->school_account_id ?? 0);
                    $status = strtolower((string) ($row->status ?? SchoolUndepositedFund::STATUS_UNDEPOSITED));
                    $disabled = $status !== SchoolUndepositedFund::STATUS_UNDEPOSITED ? 'disabled' : '';
                    return '<input type="checkbox" '.$disabled.' class="check-single w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded-[4px] focus:ring-0 disabled:pointer-events-none disabled:opacity-50" value="'.$row->id.'" data-currency="'.$currency.'" data-amount="'.$amount.'" data-account-id="'.$accountId.'" data-status="'.$status.'" />';
                })
                ->addColumn('date_time', function ($row) {
                    $at = $row->received_at ?? $row->created_at;
                    return '
                        <div class="font-mono text-sm">
                            <div class="font-medium">'.optional($at)->format('Y-m-d').'</div>
                            <div class="text-gray-500">'.optional($at)->format('H:i:s').'</div>
                        </div>
                    ';
                })
                ->addColumn('bank_account', function ($row) {
                    return e(optional($row->account)->account_show_name ?? optional($row->account)->bank_name ?? '-');
                })
                ->editColumn('amount', function ($row) {
                    return '<span class="font-mono font-medium">' . number_format((float) $row->amount, 2) .'</span>';
                })
                ->editColumn('currency', function ($row) {
                    $code = strtoupper((string) $row->currency);
                    $currencyClass = $code === 'USD' ? 'success' : 'info';
                    return "<span class='simple-badge ". $currencyClass ."'>".$code."</span>";
                })
                ->editColumn('reference', function ($row) {
                    $student = optional(optional($row->invoiceStudent)->student);
                    $inv = optional(optional($row->invoiceStudent)->invoice);
                    $name = trim(($student->first_name ?? '').' '.($student->last_name ?? '')) ?: '-';
                    $adm = $student->admission_no ?? '-';
                    $invCode = $inv->code ?? '-';
                    return '<div class="text-sm">
                                <div class="font-medium">'.e($name).' - '.e($adm).'</div>
                                <div class="text-xs text-gray-500">'.e($invCode).'</div>
                            </div>';
                })
                ->editColumn('status', function ($row) {
                    $status = strtolower((string) ($row->status ?? SchoolUndepositedFund::STATUS_UNDEPOSITED));
                    $statusClass = match ($status) {
                        SchoolUndepositedFund::STATUS_DEPOSITED => 'success',
                        SchoolUndepositedFund::STATUS_PENDING => 'info',
                        default => 'warning',
                    };
                    return '<span class="status-badge '.$statusClass.'">'.ucfirst($status).'</span>';
                })
                ->addColumn('ref', function ($row) {
                    $status = $row->status;
                    if ($status !== SchoolUndepositedFund::STATUS_DEPOSITED) {
                        return '-';
                    }
                    $deposit = $row->deposits?->first();
                    $incomeId = $deposit?->income?->id;
                    if (! $incomeId) {
                        return '-';
                    }
                    $enc = encrypt($incomeId);
                    $url = route('income.index') . '?income_id=' . $enc;
                    return '<a class="text-blue-600 hover:underline" href="'.e($url).'">INC-'.$incomeId.'</a>';
                })
                ->addColumn('action', function ($row) {
                    return '
                        <div class="action-btns">
                            <a data-id="'.$row->id.'" href="#" class="view-link undeposited-details">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </a>
                        </div>
                    ';
                })
                ->rawColumns(['checkbox_select', 'date_time','bank_account','amount','currency','reference','status','ref','action'])
                ->make(true);
        }

        $query = Transaction::with(['schools.accounts', 'schoolAccount'])
                ->whereHas('schools', function ($q) use ($school) {
                    $q->where('schools.id', $school->id);
                });
        $user = Auth::user();
        if (! $user->hasRole([User::ROLE_ADMIN, User::ROLE_SCHOOL_ADMIN])) {
            $allowedIds = $user->accounts()
                ->where('school_id', $school->id)
                ->pluck('school_accounts.id')
                ->all();
            $query->whereIn('school_account_id', $allowedIds ?: [-1]);
        }
        if ($type === 'transactions') {
            $this->authorize('accessTransactions', 'dashboard');
        }
        if ($type === 'income') {
            $this->authorize('accessIncome', 'dashboard');
            $query->where('type', Transaction::CREDIT);
        }
        if ($type === 'expense') {
            $this->authorize('accessExpenses', 'dashboard');
            $query->where('type', Transaction::DEBIT);
        }
        if (request()->has('timeFilter') && request('timeFilter')) {
            $time = request('timeFilter');
            $now = now();
            if ($time === 'today') {
                $query->whereDate('transacted_at', $now->toDateString());
            } elseif ($time === 'last 7 days') {
                $query->where('transacted_at', '>=', $now->copy()->subDays(7));
            } elseif ($time === 'last 30 days') {
                $query->where('transacted_at', '>=', $now->copy()->subDays(30));
            }
        }
        return DataTables::of($query)
            /* ======================
            COLUMNS
            ======================= */
            ->addColumn('date_time', function ($row) {
                return '
                    <div class="font-mono text-sm">
                        <div class="font-medium">'.$row->transacted_at?->format('Y-m-d').'</div>
                        <div class="text-gray-500">'.$row->transacted_at?->format('H:i:s').'</div>
                    </div>
                ';
            })
            ->addColumn('bank_account', function ($row) {
                $school = $row->schools->first();
                $account = $school?->accounts->where('account_number', $row->account_number)->first();
                $accountName = $account?->account_show_name ?? $account?->bank_name ?? $tx?->bank_name ?? '-';
                // $accountName = optional($row->schoolAccount)->account_show_name
                //     ?: optional($row->schoolAccount)->bank_name
                //     ?: ($row?->bank_name ?? '-');
                $acc = $row?->account_number;
                $maskedAcc = $acc ? ('****' . substr($acc, -4)) : '-';
                return $accountName . ' - ' . $maskedAcc;
            })
            ->editColumn('amount', function ($row) {
                $currency = strtoupper($row->currency) === 'USD' ? '$' : strtoupper($row->currency) . ' ';
                return '<span class="font-mono font-medium">'. $currency . number_format((float) $row->amount, 2) .'</span>';
            })
            ->editColumn('currency', function ($row) {
                $currencyClass = strtoupper($row->currency) === 'USD' ? 'success' : 'info';
                return "<span class='simple-badge ". $currencyClass ."'>".strtoupper($row->currency)."</span>";
            })
            ->editColumn('method', function ($row) {
                return ucwords($row->method);
            })
            ->editColumn('status', function ($row) {
                // $statusClass = match (strtolower($row->status)) {
                //     'failed' => 'danger',
                //     'allocated' => 'info',
                //     default => 'success',
                // };
                $statusClass = match (strtolower($row->status)) {
                    Transaction::STATUS_FAILED => 'danger',
                    Transaction::STATUS_ADMIN_NEED_REVIEW => 'warning',
                    Transaction::STATUS_STUDENT_MATCHED_WITHOUT_INVOICE => 'warning',
                    Transaction::STATUS_NEED_REVIEW => 'warning',
                    Transaction::STATUS_STUDENT_MATCHED => 'success',
                    default => 'warning',
                };
                return '<span class="status-badge '.$statusClass.'">'.ucfirst($row->status).'</span>';
            })
            ->editColumn('reference', function ($row) {
                return '<div class="text-sm">
                            <div class="font-medium">'.$row->reference.'</div>
                        </div>';
            })
            ->editColumn('actor', function ($row) {
                $icon = '<div class="w-4 h-4 bg-green-100 rounded-full flex items-center justify-center">
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                        </div>';
                $text = 'Automatic';
                if ($row->status != Transaction::STATUS_STUDENT_MATCHED) {
                    $icon = '<div class="w-4 h-4 bg-orange-100 rounded-full flex items-center justify-center">
                                <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                            </div>';
                    $text = 'Manual';
                }
                return '<div class="flex items-center gap-2">'. $icon . '<span class="text-sm text-gray-500">'.$text.'</span></div>';
            })
            ->editColumn('type', function ($row) {
                $typeClass = strtolower($row->type) === 'credit' ? 'success' : 'danger';
                return '<span class="simple-badge '. $typeClass .'">'.ucfirst($row->type).'</span>';
            })
            ->addColumn('action', function ($row) {
                return '
                    <div class="action-btns">
                            <a href="#" class="view-link undeposited-details" data-id="'.$row->id.'">
                            <i data-lucide="eye" class="w-4 h-4"></i>
                        </a>
                    </div>
                ';
            })
            /* ======================
            FILTERS (Search Handling)
            ======================= */
            // Search by bank name or account number
            ->filterColumn('bank_account', function ($query, $keyword) {
                $keywordLike = "%{$keyword}%";
                $query->where(function ($q) use ($keywordLike) {
                    // 1) Match bank_name or account_number on the transactions table itself
                    $q->where('transactions.bank_name', 'like', $keywordLike)
                        ->orWhereHas('schoolAccount', function ($qa) use ($keywordLike) {
                            $qa->where('account_show_name', 'like', $keywordLike)
                                ->orWhere('bank_name', 'like', $keywordLike);
                        });
                });
            })
            // Search by date or time
            ->filterColumn('date_time', function ($query, $keyword) {
                $query->whereRaw("DATE_FORMAT(transacted_at, '%Y-%m-%d %H:%i:%s') like ?", ["%{$keyword}%"]);
            })
            // Search by amount (numeric)
            ->filterColumn('amount', function ($query, $keyword) {
                $query->where('amount', 'like', "%{$keyword}%");
            })
            // Search by currency code
            ->filterColumn('currency', function ($query, $keyword) {
                $query->where('currency', 'like', "%{$keyword}%");
            })
            // Search by method
            ->filterColumn('method', function ($query, $keyword) {
                $query->where('method', 'like', "%{$keyword}%");
            })
            // Search by status
            ->filterColumn('status', function ($query, $keyword) {
                $query->where('status', 'like', "%{$keyword}%");
            })
            // Search by reference number
            ->filterColumn('reference', function ($query, $keyword) {
                $query->where('reference', 'like', "%{$keyword}%");
            })
            // Search by actor
            ->filterColumn('actor', function ($query, $keyword) {
                $query->where('actor', 'like', "%{$keyword}%");
            })
            // Search by type
            ->filterColumn('type', function ($query, $keyword) {
                $query->where('type', 'like', "%{$keyword}%");
            })
            ->rawColumns(['date_time','bank_account','amount','currency','method','status','reference','actor','type','action'])
            ->make(true);

    }

    public function previewUndepositedDeposit(School $school, Request $request)
    {
        $this->authorize('accessUndepositedFunds', 'dashboard');
        $user = Auth::user();

        $ids = collect((array) $request->input('ids', []))
            ->filter(fn ($v) => is_numeric($v))
            ->map(fn ($v) => (int) $v)
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return response()->json(['message' => 'No items selected'], 422);
        }

        $query = SchoolUndepositedFund::query()
            ->with(['account', 'invoiceStudent.student', 'invoiceStudent.invoice'])
            ->where('school_id', $school->id)
            ->whereIn('id', $ids);

        if (! $user->hasRole([User::ROLE_ADMIN, User::ROLE_SCHOOL_ADMIN])) {
            $allowedIds = $user->accounts()
                ->where('school_id', $school->id)
                ->pluck('school_accounts.id')
                ->all();
            $query->whereIn('school_account_id', $allowedIds ?: [-1]);
        }

        $rows = $query->get();
        if ($rows->count() !== $ids->count()) {
            return response()->json(['message' => 'Some selected items are not accessible'], 403);
        }

        $currencies = $rows->pluck('currency')->map(fn ($c) => strtoupper((string) $c))->unique()->values();
        if ($currencies->count() !== 1) {
            return response()->json(['message' => 'Selected items must be in the same currency'], 422);
        }

        $currency = $currencies->first();
        $totalAmount = (float) $rows->sum(fn ($r) => (float) $r->amount);

        $items = $rows->map(function (SchoolUndepositedFund $r) {
            $student = optional(optional($r->invoiceStudent)->student);
            $name = trim(($student->first_name ?? '').' '.($student->last_name ?? '')) ?: '-';
            $adm = $student->admission_no ?? '-';
            $at = $r->received_at ?? $r->created_at;
            return [
                'id' => $r->id,
                'date' => optional($at)->format('Y-m-d'),
                'time' => optional($at)->format('H:i:s'),
                'student_name' => $name,
                'admission_no' => $adm,
                'account_name' => optional($r->account)->account_show_name ?? optional($r->account)->bank_name ?? '-',
                'amount' => (float) $r->amount,
                'currency' => strtoupper((string) $r->currency),
            ];
        })->values();

        return response()->json([
            'currency' => $currency,
            'total_items' => $rows->count(),
            'total_amount' => $totalAmount,
            'items' => $items,
        ]);
    }

    public function createUndepositedDeposit(School $school, Request $request)
    {
        $this->authorize('accessUndepositedFunds', 'dashboard');
        $user = Auth::user();

        $ids = collect((array) $request->input('ids', []))
            ->filter(fn ($v) => is_numeric($v))
            ->map(fn ($v) => (int) $v)
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return response()->json(['message' => 'No items selected'], 422);
        }

        DB::beginTransaction();
        try {
            $query = SchoolUndepositedFund::query()
                ->where('school_id', $school->id)
                ->whereIn('id', $ids)
                ->lockForUpdate();

            if (! $user->hasRole([User::ROLE_ADMIN, User::ROLE_SCHOOL_ADMIN])) {
                $allowedIds = $user->accounts()
                    ->where('school_id', $school->id)
                    ->pluck('school_accounts.id')
                    ->all();
                $query->whereIn('school_account_id', $allowedIds ?: [-1]);
            }

            $rows = $query->get();
            if ($rows->count() !== $ids->count()) {
                throw new \Exception('Some selected items are not accessible');
            }

            // Prevent generating multiple codes for same undeposited rows
            $alreadyLinked = DB::table('school_undeposited_deposit_items')
                ->whereIn('school_undeposited_fund_id', $ids->all())
                ->exists();
            if ($alreadyLinked) {
                throw new \Exception('One or more selected items already has a banking code.');
            }

            $currencies = $rows->pluck('currency')->map(fn ($c) => strtoupper((string) $c))->unique()->values();
            if ($currencies->count() !== 1) {
                throw new \Exception('Selected items must be in the same currency');
            }

            $currency = $currencies->first();
            $totalAmount = (float) $rows->sum(fn ($r) => (float) $r->amount);

            // Generate unique reference code
            do {
                $code = sprintf('BNK-%s-%s', now()->format('Ymd'), strtoupper(Str::random(5)));
            } while (SchoolUndepositedDeposit::where('reference_code', $code)->exists());

            $deposit = SchoolUndepositedDeposit::create([
                'school_id' => $school->id,
                'reference_code' => $code,
                'currency' => $currency,
                'total_amount' => $totalAmount,
                'total_paid' => 0,
                'remaining_amount' => $totalAmount,
                'overpaid_amount' => 0,
                'status' => SchoolUndepositedDeposit::STATUS_UNPAID,
                'total_items' => $rows->count(),
                'created_by' => $user->id,
            ]);

            $deposit->items()->sync($ids->all());

            // Mark as ready (code generated). Actual "deposited" status will be set later via transaction flow.
            SchoolUndepositedFund::where('school_id', $school->id)
                ->whereIn('id', $ids)
                ->update([
                    'status' => SchoolUndepositedFund::STATUS_PENDING,
                ]);

            DB::commit();

            return response()->json([
                'reference_code' => $code,
                'deposit_id' => $deposit->id,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }


    public function manageGeneratedCodes(School $school, Request $request)
    {
        $this->authorize('accessUndepositedFunds', 'dashboard');
        $depositId = (int) $request->query('deposit_id');
        $codes = SchoolUndepositedDeposit::query()
            ->where('school_id', $school->id)
            ->when($depositId > 0, function ($q) use ($depositId) {
                $q->where('id', $depositId);
            })
            ->withCount(['items as pending_items_count' => function ($q) {
                $q->where('status', SchoolUndepositedFund::STATUS_PENDING);
            }])
            ->withSum(['items as pending_amount_sum' => function ($q) {
                $q->where('status', SchoolUndepositedFund::STATUS_PENDING);
            }], 'amount')
            ->latest()
            ->get();

        return view('dashboard.schools.undepositedfunds.index', compact('school', 'codes'));
    }

    public function undepositedCodeItems(School $school, SchoolUndepositedDeposit $deposit, Request $request)
    {
        $this->authorize('accessUndepositedFunds', 'dashboard');
        if ((int) $deposit->school_id !== (int) $school->id) {
            abort(404);
        }

        $items = $deposit->items()
            ->with(['account', 'invoiceStudent.student', 'invoiceStudent.invoice'])
            ->get()
            ->map(function (SchoolUndepositedFund $row) {
                $student = optional($row->invoiceStudent)->student;
                $invoice = optional($row->invoiceStudent)->invoice;
                return [
                    'id' => $row->id,
                    'date' => optional($row->received_at)->format('Y-m-d'),
                    'time' => optional($row->received_at)->format('H:i:s'),
                    'student' => trim(($student->first_name ?? '').' '.($student->last_name ?? '')) ?: '-',
                    'adm' => $student->admission_no ?? '-',
                    'invoice' => $invoice->code ?? '-',
                    'account' => optional($row->account)->account_show_name ?? optional($row->account)->bank_name ?? '-',
                    'amount' => number_format((float) $row->amount, 2),
                    'currency' => strtoupper((string) $row->currency),
                ];
            })
            ->values();

        return response()->json([
            'items' => $items,
        ]);
    }

    public function undepositedFundDetails(School $school, SchoolUndepositedFund $fund, Request $request)
    {
        $this->authorize('accessUndepositedFunds', 'dashboard');
        if ((int) $fund->school_id !== (int) $school->id) {
            abort(404);
        }

        $user = Auth::user();
        if (! $user->hasRole([User::ROLE_ADMIN, User::ROLE_SCHOOL_ADMIN])) {
            $allowedIds = $user->accounts()
                ->where('school_id', $school->id)
                ->pluck('school_accounts.id')
                ->all();
            if (!in_array((int) $fund->school_account_id, $allowedIds ?: [-1], true)) {
                abort(403);
            }
        }

        $student = optional($fund->invoiceStudent)->student;
        $invoice = optional($fund->invoiceStudent)->invoice;
        $account = $fund->account;
        $tx = StudentTransaction::where('school_undeposited_fund_id', $fund->id)
            ->orderByDesc('payment_date')
            ->first();

        $accountType = match ((string) ($account->type ?? '')) {
            SchoolAccount::TYPE_PRIMARY => 'Primary Operating',
            SchoolAccount::TYPE_LOCAL => 'Local Currency',
            SchoolAccount::TYPE_SAVINGS => 'Savings Account',
            SchoolAccount::TYPE_UNDEPOSITED_FUNDS => 'Undeposited Funds',
            SchoolAccount::TYPE_CASH_ON_HAND => 'Cash on Hand',
            default => 'Bank Account',
        };

        return response()->json([
            'amount' => number_format((float) $fund->amount, 2),
            'currency' => strtoupper((string) $fund->currency),
            'date' => optional($fund->received_at)->format('Y-m-d'),
            'account_type' => $accountType,
            'student_name' => trim(($student->first_name ?? '').' '.($student->last_name ?? '')) ?: '-',
            'student_adm' => $student->admission_no ?? '-',
            'status' => ucfirst((string) $fund->status),
            'reference' => $invoice->code ?? ($student->admission_no ?? '-'),
            'payment_method' => $tx->method_type ?? 'Cash',
            'collected_by' => '-',
        ]);
    }

    public function downloadUndepositedFundReceipt(School $school, SchoolUndepositedFund $fund, Request $request)
    {
        $this->authorize('accessUndepositedFunds', 'dashboard');
        if ((int) $fund->school_id !== (int) $school->id) {
            abort(404);
        }

        $user = Auth::user();
        if (! $user->hasRole([User::ROLE_ADMIN, User::ROLE_SCHOOL_ADMIN])) {
            $allowedIds = $user->accounts()
                ->where('school_id', $school->id)
                ->pluck('school_accounts.id')
                ->all();
            if (!in_array((int) $fund->school_account_id, $allowedIds ?: [-1], true)) {
                abort(403);
            }
        }

        $student = optional($fund->invoiceStudent)->student;
        $invoice = optional($fund->invoiceStudent)->invoice;
        $account = $fund->account;
        $tx = StudentTransaction::where('school_undeposited_fund_id', $fund->id)
            ->orderByDesc('payment_date')
            ->first();

        $accountType = match ((string) ($account->type ?? '')) {
            SchoolAccount::TYPE_PRIMARY => 'Primary Operating',
            SchoolAccount::TYPE_LOCAL => 'Local Currency',
            SchoolAccount::TYPE_SAVINGS => 'Savings Account',
            SchoolAccount::TYPE_UNDEPOSITED_FUNDS => 'Undeposited Funds',
            SchoolAccount::TYPE_CASH_ON_HAND => 'Cash on Hand',
            default => 'Bank Account',
        };

        $data = [
            'fund' => $fund,
            'student' => $student,
            'reference' => $invoice->code ?? ($student->admission_no ?? '-'),
            'status' => ucfirst((string) $fund->status),
            'accountType' => $accountType,
            'paymentMethod' => $tx->method_type ?? 'Cash',
        ];

        $pdf = Pdf::loadView('dashboard.schools.undepositedfunds.pdf.receipt', $data);
        $fileName = sprintf('udf-%s.pdf', $fund->id);
        return $pdf->download($fileName);
    }

    public function deleteUndepositedCode(School $school, SchoolUndepositedDeposit $deposit, Request $request)
    {
        $this->authorize('accessUndepositedFunds', 'dashboard');
        if ((int) $deposit->school_id !== (int) $school->id) {
            abort(404);
        }
        if ((string) $deposit->status !== SchoolUndepositedDeposit::STATUS_UNPAID) {
            return response()->json(['message' => 'Only unpaid codes can be deleted.'], 422);
        }

        DB::beginTransaction();
        try {
            $fundIds = $deposit->items()->pluck('school_undeposited_fund_id')->map(fn ($v) => (int) $v)->all();
            if ($fundIds) {
                SchoolUndepositedFund::where('school_id', $school->id)
                    ->whereIn('id', $fundIds)
                    ->update([
                        'status' => SchoolUndepositedFund::STATUS_UNDEPOSITED,
                        'deposited_at' => null,
                    ]);
            }

            $deposit->items()->detach();
            $deposit->delete();

            DB::commit();
            return response()->json(['message' => 'Code deleted successfully.']);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function accountDetails(Request $request){
        if(!$request->ajax()){
            abort(404);
        }
        $id = decrypt($request->id);

        $account = SchoolAccount::find($id);

        $data = [
            'bank_name' => $account->bank_name,
            'show_name' => $account->account_show_name,
        ];

        return response()->json($data);

    }

    public function updateAccount(UpdateSchoolAccountRequest $request){
        $validated = $request->validated();

        $id = decrypt($validated['account_id']);

        $account = SchoolAccount::findOrFail($id);

        if (array_key_exists('edit_bank_account_name', $validated)) {
            $account->bank_name = $validated['edit_bank_account_name'] ?? $account->bank_name;
        }
        if (array_key_exists('edit_bank_diplay_name', $validated)) {
            $account->account_show_name = $validated['edit_bank_diplay_name'];
        }

        if (!empty($validated['bank_account_password']) && $account->type === SchoolAccount::TYPE_ACCOUNT) {
            $account->account_password = SchoolAccount::encryptAccountPassword($validated['bank_account_password']);
        }

        $account->save();

        return redirect()->back()->with('success', 'Account updated successfully.');


    }

    public function updateAccountPassword(Request $request){
        $validated = $request->validate([
            'account_id' => ['required'],
            'bank_account_password' => ['required', 'string'],
        ]);

        $id = decrypt($validated['account_id']);

        $account = SchoolAccount::findOrFail($id);

        if (!empty($validated['bank_account_password']) && $account->type === SchoolAccount::TYPE_ACCOUNT) {
            $account->account_password = SchoolAccount::encryptAccountPassword($validated['bank_account_password']);
            $account->save();
            return redirect()->back()->with('success', 'Account password updated successfully.');
        }

        return redirect()->back()->with('error', 'Invalid account type or empty password.');
    }

    public function syncBankApi(School $school, Request $request)
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
        ]);

        $startDate = $validated['start_date'] ?? null;
        $endDate = $validated['end_date'] ?? null;

        if ($startDate && $endDate && Carbon::parse($startDate)->gt(Carbon::parse($endDate))) {
            return redirect()->back()->with('error', 'Start date must be before end date.');
        }

        if ($startDate || $endDate) {
            $endDate = $endDate ? Carbon::parse($endDate)->toDateString() : now()->toDateString();
            $startDate = $startDate
                ? Carbon::parse($startDate)->toDateString()
                : Carbon::parse($endDate)->subDays(7)->toDateString();
        } else {
            $startDate = null;
            $endDate = null;
        }

        $accounts = SchoolAccount::query()
            ->where('school_id', $school->id)
            ->where('type', SchoolAccount::TYPE_ACCOUNT)
            ->whereNotNull('account_password')
            ->where('account_password', '!=', '')
            ->pluck('id');

        foreach ($accounts as $accountId) {
            FetchBankStatementJob::dispatch((int) $accountId, $startDate, $endDate, 7);
        }

        return redirect()->back()->with('success', 'Bank sync request submitted.');
    }

    public function toggleAccountState(Request $request){
        // dd($request->all());
        $id = decrypt($request->account_id);

        $account = SchoolAccount::find($id);

        $account->is_active = !$account->is_active;

        $account->save();

        return redirect()->back()->with('success', 'Account state updated successfully.');
    }
}
