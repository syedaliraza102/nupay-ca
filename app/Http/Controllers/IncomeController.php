<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use App\Models\School;
use App\Models\SchoolIncome;
use Illuminate\Support\Facades\Auth;
use App\Models\SchoolAccount;
use App\Models\Category;
use App\Http\Requests\StoreIncomeRequest;
use Illuminate\Support\Facades\DB;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Models\SchoolIncomeAttachment;
use App\Services\AttachmentService;
use App\Services\CurrencyService;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Student;
use App\Models\StudentTransaction;
use App\Models\SchoolUndepositedDeposit;
use App\Models\InvoiceStudent;
use App\Models\User;
use App\Traits\LogsStudentBalance;

class IncomeController extends Controller
{
    use LogsStudentBalance;
    public function index(Request $request)
    {
        $this->authorize('canView', SchoolIncome::class);

        $user = Auth::user();
        $schoolId = $user->school_id;
        $filterIncomeId = null;
        $filterDepositId = null;
        if ($request->filled('income_id')) {
            try {
                $filterIncomeId = (int) decrypt((string) $request->input('income_id'));
            } catch (\Throwable $e) {
                $filterIncomeId = null;
            }
        }
        if ($request->filled('deposit_id')) {
            try {
                $filterDepositId = (int) decrypt((string) $request->input('deposit_id'));
            } catch (\Throwable $e) {
                $filterDepositId = null;
            }
        }
        $methods = collect(Transaction::methods());
        $school = School::where('id', $schoolId)->with('defaultCurrency')->first();
        $statuses = collect(Transaction::schoolStatuses())->merge(['categorised'])->values();
        $sources = collect(SchoolIncome::sources());
        $banksQuery = SchoolAccount::where('school_id', $schoolId)
            ->whereNotNull('bank_name');
        if (! $user->hasRole([User::ROLE_ADMIN, User::ROLE_SCHOOL_ADMIN])) {
            $allowedIds = $user->accounts()
                ->where('school_id', $schoolId)
                ->pluck('school_accounts.id')
                ->all();
            $banksQuery->whereIn('id', $allowedIds ?: [-1]);
        }
        $banks = $banksQuery->get();

        $categories = Category::query()
            ->where('school_id', $schoolId)
            ->where('type', Category::TYPE_INCOME)
            ->orderBy('name')
            ->get(['id','name']);

        $incomesQuery = SchoolIncome::with(['invoiceStudent.invoice', 'category', 'transaction.student'])
            ->where('school_id', $schoolId)
            ->whereNot('source', SchoolIncome::SOURCE_BY_BALANCE)
            ->latest();
        if (! $user->hasRole([User::ROLE_ADMIN, User::ROLE_SCHOOL_ADMIN])) {
            $allowedIds = $user->accounts()
                ->where('school_id', $schoolId)
                ->pluck('school_accounts.id')
                ->all();
            $incomesQuery->whereHas('transaction', function ($q) use ($allowedIds) {
                $q->whereIn('school_account_id', $allowedIds ?: [-1]);
            });
        }
        if ($filterIncomeId) {
            $incomesQuery->where('id', $filterIncomeId);
        } elseif ($filterDepositId) {
            $incomesQuery->where('school_undeposited_deposit_id', $filterDepositId);
        } else {
            $incomesQuery->limit(500);
        }
        $incomes = $incomesQuery->get();
        return view('dashboard.income.index', compact('incomes', 'methods', 'school', 'sources', 'statuses', 'banks', 'categories', 'filterIncomeId'));
    }
    public function store(StoreIncomeRequest $request)
    {
        $validated = $request->validated();
        $user = Auth::user();
        $schoolId = $user->school_id;
        $this->authorize('create', SchoolIncome::class);
        DB::beginTransaction();
        $storedPath = null;

        try {
            $income = SchoolIncome::create([
                'school_id' => $schoolId,
                'transaction_id' => null,
                'category_id' => (int) $validated['category'],
                'invoice_student_id' => null,
                'source' => SchoolIncome::SOURCE_MANUAL,
                'type' => SchoolIncome::TYPE_MANUAL_CREATED,
                'amount' => (float) $validated['amount'],
                'currency' => (string) $validated['currency'],
                'method' => (string) $validated['method'],
                'payer_name' => $validated['payer_name'],
                'is_undeposite_funds' => true,
                'received_at' => $validated['date'],
                'notes' => (string) $validated['reason'],
            ]);

            // Upload receipt via AttachmentService
            if ($request->hasFile('receipt')) {
                $file = $request->file('receipt');
                $path = 'attachments/schools/' . $schoolId . '/income';
                $customFilename = 'income_' . $income->id . '_' . str_replace('.', '', microtime(true)) . '.' . $file->getClientOriginalExtension();

                $attachmentService = app(AttachmentService::class);
                $uploadData = $attachmentService->upload($file, $path, $customFilename);
                $storedPath = $uploadData['path'];

                SchoolIncomeAttachment::create([
                    'school_id' => $schoolId,
                    'school_income_id' => $income->id,
                    'path' => $uploadData['path'],
                    'original_name' => $uploadData['original_name'],
                    'mime' => $uploadData['mime'],
                    'size' => $uploadData['size'],
                ]);
            }

            DB::commit();
            return redirect()->route('income.index')->with('success', 'Income added successfully.');

        } catch (\Throwable $e) {
            DB::rollBack();
            try {
                if ($storedPath) {
                    $attachmentService->delete($storedPath);
                }
            } catch (\Throwable $e2) {}

            return redirect()->route('income.index')->with('error', 'Failed to add income: ' . $e->getMessage());
        }
    }
    public function assignCategory(\App\Http\Requests\AssignIncomeCategoryRequest $request)
    {
        $user = Auth::user();
        $schoolId = $user->school_id;

        DB::beginTransaction();
        try {
            $incomeId = decrypt($request->input('income_id'));
            $categoryId = (int) $request->input('category');

            // Ensure income belongs to this school
            $income = SchoolIncome::where('school_id', $schoolId)->findOrFail($incomeId);
            $this->authorize('update', $income);

            // Ensure category belongs to this school and is income type
            $category = Category::where('school_id', $schoolId)
                ->where('type', Category::TYPE_INCOME)
                ->findOrFail($categoryId);

            $income->category_id = $category->id;
            $income->save();

            DB::commit();
            return redirect()->back()->with('success', 'Category assigned successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to assign category: '.$e->getMessage());
        }
    }
    public function downloadReceipt(string $income)
    {
        $user = Auth::user();
        $schoolId = $user->school_id;
        $id = decrypt($income);

        $row = SchoolIncome::with(['transaction.student', 'invoiceStudent.invoice', 'invoiceStudent.student', 'category'])
            ->where('school_id', $schoolId)
            ->findOrFail($id);

        $student = optional($row->invoiceStudent)->student ?: optional($row->transaction)->student;
        $data = [
            'income' => $row,
            'student' => $student,
            'reference' => (string) (optional($row->invoiceStudent)->code ?: optional($row->transaction)->reference ?: ($row->payer_name ?? '—')),
            'bank' => $row->is_undeposite_funds ? 'Undeposited Funds' : (optional($row->transaction)->bank_name ?: '-'),
            'status' => $row->transaction_id ? ($row->transaction->status) : 'categorised',
        ];

        $pdf = Pdf::loadView('dashboard.income.pdf.receipt', $data);
        $fileName = sprintf('income-%s.pdf', 'INC-'.$row->id);
        return $pdf->download($fileName);
    }

    public function searchStudents(Request $request)
    {
        $this->authorize('canAllocate', SchoolIncome::class);
        $user = Auth::user();
        $schoolId = $user->school_id;
        $query = trim((string) $request->get('q', ''));
        if ($query === '') {
            return response()->json([]);
        }

        $students = Student::where('school_id', $schoolId)
            ->where(function ($q) use ($query) {
                $q->where('first_name', 'like', "%{$query}%")
                  ->orWhere('last_name', 'like', "%{$query}%")
                  ->orWhere('admission_no', 'like', "%{$query}%")
                  ->orWhere('father_name', 'like', "%{$query}%");
            })
            ->orderBy('first_name')
            ->limit(50)
            ->get();

        return response()->json($students->map(function ($s) {
            return [
                'id' => (int) $s->id,
                'name' => trim((string)$s->first_name.' '.(string)$s->last_name),
                'admission_no' => (string) ($s->admission_no ?? ''),
                'father_name' => (string) ($s->father_name ?? ''),
            ];
        }));
    }

    public function studentInvoices(Student $student)
    {
        $this->authorize('canAllocate', SchoolIncome::class);
        $user = Auth::user();
        if ((int) $student->school_id !== (int) $user->school_id) {
            abort(403);
        }

        $rows = InvoiceStudent::with('invoice')
            ->where('school_id', $user->school_id)
            ->where('student_id', $student->id)
            ->where('payment_status', '!=', InvoiceStudent::STATUS_PAID)
            ->orderByDesc('id')
            ->get();

        return response()->json($rows->map(function (InvoiceStudent $row) {
            $inv = $row->invoice;
            $currency = strtoupper((string) ($inv?->currency ?? ''));
            return [
                'id' => $row->id,
                'title' => (string) ($inv?->title ?? 'Invoice'),
                'code' => (string) ($row->code ?? $row->id),
                'remaining' => number_format((float) ($row->remaining_amount ?? 0), 2),
                'currency' => $currency ?: 'USD',
            ];
        }));
    }

    public function details(string $income)
    {
        $user = Auth::user();
        $schoolId = $user->school_id;
        $id = decrypt($income);

        $row = SchoolIncome::with(['transaction.student', 'invoiceStudent.invoice', 'invoiceStudent.student', 'category'])
            ->where('school_id', $schoolId)
            ->findOrFail($id);

        $status = $row->transaction_id ? ($row->transaction->status) : 'categorised';
        $statusClass = 'info';
        if ($row->transaction_id) {
            $statusClass = $row->transaction->status === Transaction::STATUS_STUDENT_MATCHED ? 'success' : 'warning';
        } else {
            $statusClass = 'info';
        }

        $student = optional($row->invoiceStudent)->student ?: optional($row->transaction)->student;

        // Build suggested students for need_review
        $suggested = collect();
        if ($status === Transaction::STATUS_NEED_REVIEW) {
            $reference = (string) optional($row->transaction)->reference;
            $tokens = [];
            if ($reference !== '') {
                $parts = (array) parseStudentInvoiceCode($reference);
                $firstName = $parts['firstname'] ?? null;
                $admissionNo = $parts['admission_no'] ?? null;
                $rawTokens = preg_split('/[^a-zA-Z0-9]+/', strtolower($reference));
                foreach (($rawTokens ?: []) as $t) {
                    $t = trim($t);
                    if (strlen($t) >= 3) { $tokens[] = $t; }
                }

                $query = Student::where('school_id', $schoolId)
                    ->where(function($q) use ($firstName, $admissionNo, $tokens) {
                        if ($firstName) {
                            $q->orWhereRaw('LOWER(first_name) like ?', [strtolower($firstName).'%'])
                                ->orWhereRaw('LOWER(last_name) like ?', [strtolower($firstName).'%']);
                        }
                        if ($admissionNo) {
                            $q->orWhereRaw('LOWER(admission_no) like ?', [strtolower((string)$admissionNo).'%']);
                        }
                        foreach ($tokens as $t) {
                            $q->orWhereRaw('LOWER(first_name) like ?', [$t.'%'])
                                ->orWhereRaw('LOWER(last_name) like ?', [$t.'%'])
                                ->orWhereRaw('LOWER(admission_no) like ?', [$t.'%']);
                        }
                    })
                    ->limit(30)
                    ->get();

                $suggested = $query->map(function($s){
                    return [
                        'id' => (int) $s->id,
                        'name' => trim((string)$s->first_name.' '.(string)$s->last_name),
                        'admission_no' => (string) ($s->admission_no ?? ''),
                        'father_name' => (string) ($s->father_name ?? ''),
                    ];
                });
            }
        }
        $pendingDeposits = SchoolUndepositedDeposit::query()
            ->where('school_id', $schoolId)
            ->whereIn('status', [
                \App\Models\SchoolUndepositedDeposit::STATUS_UNPAID,
                \App\Models\SchoolUndepositedDeposit::STATUS_PARTIAL,
            ])
            ->withCount(['items as pending_items_count' => function ($q) {
                $q->where('status', \App\Models\SchoolUndepositedFund::STATUS_PENDING);
            }])
            ->withSum(['items as pending_amount_sum' => function ($q) {
                $q->where('status', \App\Models\SchoolUndepositedFund::STATUS_PENDING);
            }], 'amount')
            ->latest()
            ->get()
            ->map(function (SchoolUndepositedDeposit $d) {
                return [
                    'id' => $d->id,
                    'code' => $d->reference_code,
                    'currency' => strtoupper((string) $d->currency),
                    'items' => (int) ($d->pending_items_count ?? 0),
                    'amount' => number_format((float) ($d->pending_amount_sum ?? 0), 2),
                    'total_paid' => number_format((float) ($d->total_paid ?? 0), 2),
                    'remaining_amount' => number_format((float) ($d->remaining_amount ?? 0), 2),
                    'overpaid_amount' => number_format((float) ($d->overpaid_amount ?? 0), 2),
                    'status' => (string) ($d->status ?? \App\Models\SchoolUndepositedDeposit::STATUS_UNPAID),
                ];
            });

        return response()->json([
            'id' => $row->id,
            'received_at' => optional($row->received_at)->format('Y-m-d H:i'),
            'source' => (string) $row->source,
            'bank' => $row->is_undeposite_funds ? 'Undeposited Funds' : (optional($row->transaction)->bank_name ?: '-'),
            'method' => (string) $row->method,
            'amount' => (float) $row->amount,
            'currency' => (string) $row->currency,
            'reference' => (string) (optional($row->invoiceStudent)->code ?: optional($row->transaction)->reference ?: ($row->payer_name ?? '—')),
            'status' => [ 'value' => $status, 'class' => $statusClass ],
            'student' => [
                'name' => trim(((string) data_get($student, 'first_name')).' '.((string) data_get($student, 'last_name'))),
                'admission_no' => (string) data_get($student, 'admission_no')
            ],
            'category' => optional($row->category)->name,
            'allocated_form' => $status == Transaction::STATUS_NEED_REVIEW,
            'suggested_students' => $suggested,
            'original_amount' => $row->original_amount,
            'fx_rate' => $row->fx_rate,
            'fx_from_code' => $row->fx_from_code,
            'fx_to_code' => $row->fx_to_code,
            'pending_deposits' => $pendingDeposits,
        ]);
    }

    public function allocateStudent(\App\Http\Requests\AllocateIncomeStudentRequest $request)
    {
        $user = Auth::user();
        try {
            $income = SchoolIncome::findOrFail((int)$request->input('selected_income_id'));
            $this->authorize('canAllocate', $income);
            if ($request->input('allocate_undeposited_fund') == "1") {
                $school = School::findOrFail($income->school_id);
                if ($school->id !== $user->school_id) {
                    return redirect()->back()->with('error', 'Unauthorized income.');
                }
                $income->type = SchoolIncome::TYPE_ALLOCATE_UDF;
                if ($income->transaction_id) {
                    $tx = Transaction::findOrFail($income->transaction_id);
                    if ($tx->status !== Transaction::STATUS_NEED_REVIEW) {
                        return redirect()->back()->with('error', 'Only transactions with need_review status can be allocated.');
                    }
                    $tx->status = Transaction::STATUS_MANUAL_ALLOCATED;
                    $tx->save();
                }
                $depositId = (int) $request->input('undeposited_fund');
                $deposit = SchoolUndepositedDeposit::where('school_id', $school->id)
                    ->where('id', $depositId)
                    ->first();
                if (! $deposit) {
                    return redirect()->back()->with('error', 'Invalid or non-pending undeposited fund.');
                }
                $income->school_undeposited_deposit_id = $deposit->id;
                $income->is_undeposite_funds = false;
                // Mark linked funds as deposited immediately for manual allocation
                $depositedAt = $income->transaction?->transacted_at ?? now();
                $deposit->items()->update([
                    'status' => \App\Models\SchoolUndepositedFund::STATUS_DEPOSITED,
                    'deposited_at' => $depositedAt,
                ]);
                $paidIncrement = (float) ($income->transaction?->amount ?? $income->original_amount ?? $income->amount ?? 0);
                $paidSoFar = (float) ($deposit->total_paid ?? 0) + $paidIncrement;
                $totalAmount = (float) ($deposit->total_amount ?? 0);
                $remaining = max(0, $totalAmount - $paidSoFar);
                $overpaid = max(0, $paidSoFar - $totalAmount);
                $status = \App\Models\SchoolUndepositedDeposit::STATUS_UNPAID;
                if ($paidSoFar > 0 && $remaining > 0) {
                    $status = \App\Models\SchoolUndepositedDeposit::STATUS_PARTIAL;
                } elseif ($remaining == 0 && $paidSoFar > 0) {
                    $status = \App\Models\SchoolUndepositedDeposit::STATUS_PAID;
                }
                $deposit->total_paid = $paidSoFar;
                $deposit->remaining_amount = $remaining;
                $deposit->overpaid_amount = $overpaid;
                $deposit->status = $status;
                $deposit->save();
            } elseif($request->other_income == "0"){
                $school = School::findOrFail($income->school_id);
                if ($school->id !== $user->school_id) {
                    return redirect()->back()->with('error', 'Unauthorized income.');
                }
                $income->type = $request->boolean('multi_students')
                    ? SchoolIncome::TYPE_ALLOCATE_MULTI
                    : SchoolIncome::TYPE_ALLOCATE_STUDENT;

                if ($income->transaction_id) {
                    $tx = Transaction::findOrFail($income->transaction_id);
                    if ($tx->status !== Transaction::STATUS_NEED_REVIEW) {
                        return redirect()->back()->with('error', 'Only transactions with need_review status can be allocated.');
                    }

                    if ($request->boolean('multi_students')) {
                        $ids = array_values(array_unique(array_filter((array) $request->input('student_ids', []))));
                        if (count($ids) < 2) {
                            return redirect()->back()->with('error', 'Please select at least two students.');
                        }

                        $students = Student::where('school_id', $school->id)
                            ->whereIn('id', $ids)
                            ->get();
                        if ($students->count() !== count($ids)) {
                            return redirect()->back()->with('error', 'Invalid students selected.');
                        }

                        $amounts = (array) $request->input('student_amounts', []);
                        $total = 0.0;
                        foreach ($students as $s) {
                            $amt = (float) ($amounts[$s->id] ?? 0);
                            if ($amt <= 0) {
                                return redirect()->back()->with('error', 'Please enter amounts for all selected students.');
                            }
                            $total += $amt;
                        }
                        if (abs($total - (float) $income->amount) > 0.01) {
                            return redirect()->back()->with('error', 'Total allocated amount must equal the payment amount.');
                        }

                        $targetCurrency = optional($school->defaultCurrency)->code
                            ?: optional(Currency::where('is_default', true)->first())->code
                            ?: 'USD';
                        $sourceCurrency = (string) ($income->currency ?: $tx->currency);

                        foreach ($students as $s) {
                            $amt = (float) ($amounts[$s->id] ?? 0);
                            $appliedAmount = $amt;
                            $fxRate = null;
                            $fxUsedDate = null;
                            if (strtoupper($sourceCurrency) !== strtoupper($targetCurrency)) {
                                $conv = app(CurrencyService::class)
                                    ->convertByCode($amt, $sourceCurrency, $targetCurrency, $school, $tx->transacted_at);
                                $appliedAmount = $conv['amount'];
                                $fxRate = $conv['rate'];
                                $fxUsedDate = $conv['used_date'];
                            }
                            StudentTransaction::create([
                                'school_id' => $school->id,
                                'student_id' => $s->id,
                                'transaction_id' => $tx->id,
                                'invoice_student_id' => null,
                                'amount' => $appliedAmount,
                                'original_amount' => $amt,
                                'currency' => strtoupper((string) $targetCurrency),
                                'fx_rate' => $fxRate,
                                'fx_from_code' => strtoupper((string) $sourceCurrency),
                                'fx_to_code' => strtoupper((string) $targetCurrency),
                                'fx_used_date' => $fxUsedDate,
                                'type' => StudentTransaction::TYPE_ALLOCATED,
                                'method_type' => $tx->method,
                                'payment_date' => $tx->transacted_at,
                            ]);
                            $this->logStudentBalanceChange(
                                $s,
                                $school,
                                null,
                                true,
                                'Allocated income attached to student (multi)',
                                $appliedAmount,
                                null,
                                strtoupper((string) $targetCurrency),
                                $tx->id
                            );
                        }

                        $tx->schools()->syncWithoutDetaching([$school->id => ['student_id' => null]]);
                        $tx->status = Transaction::STATUS_MANUAL_ALLOCATED;
                        $tx->save();
                    } else {
                        $student = Student::where('school_id' , $school->id)->findOrFail((int) $request->input('student_id'));
                        if ($student->school_id !== $user->school_id) {
                            return redirect()->back()->with('error', 'Unauthorized student.');
                        }

                        $invoiceStudentId = (int) $request->input('invoice_student_id');
                        if ($invoiceStudentId) {
                            $invoiceStudent = InvoiceStudent::where('school_id', $school->id)
                                ->where('student_id', $student->id)
                                ->where('id', $invoiceStudentId)
                                ->first();
                            if (! $invoiceStudent) {
                                return redirect()->back()->with('error', 'Invalid invoice selection.');
                            }

                            app(\App\Services\SyncTransactionService::class)
                                ->attachTransactionToStudentInvoice($tx, $student, $school, $invoiceStudent);
                        } else {
                            app(\App\Services\SyncTransactionService::class)->attachTransactionToStudent($tx, $student , $school);
                        }
                    }
                }
                else{
                    return redirect()->back()->with('error', 'No transaction found for this income.');
                }
            }else{
                $tx = Transaction::findOrFail($income->transaction_id);
                if ($tx->status !== Transaction::STATUS_NEED_REVIEW) {
                    return redirect()->back()->with('error', 'Only transactions with need_review status can be allocated.');
                }
                $income->type = SchoolIncome::TYPE_MARK_OTHER;
                $tx->status = Transaction::STATUS_OTHER_INCOME;
                $tx->save();
            }

            $income->category_id = (int) $request->input('category_id');
            $income->save();
            return redirect()->back()->with('success', 'Income allocated successfully.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Failed to allocate: '.$e->getMessage());
        }
    }

}

