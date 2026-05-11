<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\SchoolSession;
use App\Models\SchoolClass;
use App\Models\SchoolSection;
use Illuminate\Http\JsonResponse;
use App\Models\Invoice;
use App\Models\InvoiceAudience;
use App\Models\InvoiceItem;
use App\Models\InvoiceStudent;
use App\Models\SchoolIncome;
use App\Models\Category;
use App\Models\Student;
use App\Models\StudentTransaction;
use App\Models\StudentSession;
use App\Services\InvoiceStudentService;
use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\AssignInvoiceStudentsRequest;
use App\Http\Requests\PayByBalanceRequest;
use App\Traits\LogsStudentBalance;
use Illuminate\Support\Facades\DB;
use Exception;
use function Laravel\Prompts\error;
use Yajra\DataTables\DataTables;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Currency;
use App\Models\SchoolAccount;
use App\Services\CurrencyService;
use App\Models\User;
use App\Models\SchoolTerm;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Models\InvoiceBulkExport;
use App\Jobs\GenerateInvoiceBulkZipJob;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InvoiceController extends Controller
{
    use LogsStudentBalance;
    //
    public function index(){
        $this->authorize('canView', Invoice::class);
        $user = Auth::user();
        $schoolId = $user->school_id;
        $codeParts = generateInvoiceUniqueCode($schoolId);

        $invoiceQuery = Invoice::whereSchoolId($schoolId);
        if (!$user->hasRole([User::ROLE_ADMIN, User::ROLE_SCHOOL_ADMIN])) {
            $invoiceQuery->where(function ($q) use ($user) {
                $q->where('created_by', $user->id)
                  ->orWhereHas('accountants', function ($qa) use ($user) {
                      $qa->where('users.id', $user->id);
                  });
            });
        }
        $invoices = $invoiceQuery
            ->with(['term', 'schoolSession'])
            ->withCount(['assignedStudents'])
            ->with('assignedStudents')
            ->withSum('assignedStudents', 'total_amount')
            ->withSum('assignedStudents', 'total_paid')
            ->withSum('assignedStudents', 'remaining_amount')
            ->orderByDesc('created_at')
            ->get();

        $school = School::with('defaultCurrency')->find($schoolId);
        $defaultCurrency = $school && $school->defaultCurrency
            ? $school->defaultCurrency
            : Currency::where('is_default', true)->first();

        $accountants = User::where('school_id', $schoolId)
            ->whereHas('roles', function ($q) {
                $q->where('name', 'like', '%' . User::ROLE_ACCOUNTANT . '%');
            })
            ->orderBy('name')
            ->get(['id','name']);
        $terms = SchoolTerm::query()
            ->where('school_id', $schoolId)
            ->orderBy('id')
            ->get(['id','name']);
        $sessions = SchoolSession::whereSchoolId($schoolId)->orderByDesc('external_id')->get(['id','name']);
        return view('dashboard.invoices.index', compact('codeParts','invoices','defaultCurrency','accountants','terms','sessions'));
    }

    public function store(StoreInvoiceRequest $request)
    {
        $this->authorize('create', Invoice::class);
        try {
            $user = Auth::user();
            $schoolId = $user->school_id;
            $data = $request->validated();
            $status = $request->has('draft') ? Invoice::STATUS_DRAFT : Invoice::STATUS_ACTIVE;

            DB::beginTransaction();

            // Active school session must be selected (stored in session by change-session flow)
            $currentSessionId = session('current_session_id');
            if (empty($currentSessionId)) {
                throw new \Exception('Please select an active school session first.');
            }

            // Determine currency: school default if set, otherwise global default; fall back to request if provided
            $school = School::with('defaultCurrency')->find($schoolId);
            $resolvedDefault = $school && $school->defaultCurrency
                ? $school->defaultCurrency->code
                : optional(Currency::where('is_default', true)->first())->code;
            $currencyCode = $data['currency'] ?? null;
            // If no currency provided, use school default or global default, fallback to USD
            if (empty($currencyCode)) {
                $currencyCode = $resolvedDefault ?: 'USD';
            }

            $invoice = Invoice::create([
                'school_id' => $schoolId,
                'school_term_id' => $data['school_term_id'],
                'school_session_id' => (int) $currentSessionId,
                'created_by' => $user->id,
                'title' => $data['title'],
                'code' => $data['code'],
                'description' => $data['description'] ?? null,
                'total_amount' => (float)($data['unit_amount'] ?? 0),
                'currency' => strtoupper($currencyCode),
                'due_date' => $data['due_date'],
                'status' => $status,
            ]);
            // Assign accountants if provided
            $selected = collect($request->input('accountants', []))
                ->filter(fn($v) => $v !== null && $v !== '')
                ->values();

            $assignAll = $selected->contains('all');
            if ($assignAll) {
                $acctIds = User::where('school_id', $schoolId)
                    ->whereHas('roles', function ($q) {
                        $q->where('name', 'like', '%' . User::ROLE_ACCOUNTANT . '%');
                    })
                    ->pluck('id')
                    ->map(fn($v) => (int) $v)
                    ->unique()
                    ->values()
                    ->all();
            } else {
                $acctIds = $selected
                    ->filter(fn($v) => is_numeric($v))
                    ->map(fn($v) => (int) $v)
                    ->unique()
                    ->values()
                    ->all();
            }

            // If none selected => no accountants can see it (only admins/school-admins/creator)
            $invoice->accountants()->sync($acctIds);

            InvoiceAudience::create([
                'invoice_id' => $invoice->id,
                'school_id' => $schoolId,
                'school_session_id' => $data['school_session_id'] ?? null,
                'school_class_id' => $data['school_class_id'] ?? null,
                'school_section_id' => $data['school_section_id'] ?? null,
            ]);

            $titles = $request->input('item.title', []);
            $amounts = $request->input('item.amount', []);
            foreach ($titles as $idx => $t) {
                $t = trim((string) $t);
                $a = isset($amounts[$idx]) ? (float) $amounts[$idx] : 0.0;
                if ($t !== '' && $a > 0) {
                    InvoiceItem::create([
                        'invoice_id' => $invoice->id,
                        'title' => $t,
                        'amount' => $a,
                    ]);
                }
            }

            // Create InvoiceStudent records only if session/class/section filters are provided
            if (!empty($data['school_session_id']) || !empty($data['school_class_id']) || !empty($data['school_section_id'])) {
                $invoiceStudentService = new InvoiceStudentService();
                $invoiceStudentService->createInvoiceStudents($invoice, $data, $schoolId);
            }

            DB::commit();

            return redirect()->route('invoices.index')->with('success', 'Master invoice created successfully');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create invoice: ' . $e->getMessage());
        }
    }

    public function details(Invoice $invoice){
        $user = Auth::user();
        $schoolId = $user->school_id;

        // Ensure invoice belongs to user's school
        if ($invoice->school_id !== $schoolId) {
            abort(403, 'Unauthorized access to invoice');
        }

        $sessions = SchoolSession::whereSchoolId($schoolId)->orderByDesc('external_id')->get();
        $classes = SchoolClass::whereSchoolId($schoolId)->orderBy('name')->get();
        $students = $invoice->assignedStudents()
            ->with(['student.studentSession', 'latestTransaction'])
            ->get();
        $statuses = collect(InvoiceStudent::getStatusOptions());
        $terms = SchoolTerm::query()
            ->where('school_id', $schoolId)
            ->orderBy('id')
            ->get(['id','name']);

        $accountants = collect();
        $isPrivileged = $user->hasRole([User::ROLE_ADMIN, User::ROLE_SCHOOL_ADMIN]);
        if ($isPrivileged) {
            $accountants = User::where('school_id', $schoolId)
                ->whereHas('roles', function ($q) {
                    $q->where('name', 'like', '%' . User::ROLE_ACCOUNTANT . '%');
                })
                ->orderBy('name')
                ->get(['id','name']);
        }

        // Calculate payment statistics
        $totalStudents = $students->count();
        $paidCount = $students->where('payment_status', InvoiceStudent::STATUS_PAID)->count();
        $partialCount = $students->where('payment_status', InvoiceStudent::STATUS_PARTIALLY_PAID)->count();
        $unpaidCount = $students->where('payment_status', InvoiceStudent::STATUS_UNPAID)->count();
        $isOverdue = !empty($invoice->due_date) && \Carbon\Carbon::parse($invoice->due_date)->isPast();
        $overdueCount = $isOverdue
            ? $students->where('payment_status', InvoiceStudent::STATUS_UNPAID)->count()
            : 0;
        $totalStudentInvoiceAmount = $students->sum('total_amount');
        $totalStudentInvoicePaidAmount = $students->sum('total_paid');
        $totalStudentInvoiceRemainingAmount = $students->sum('remaining_amount');
        $totalStudentInvoiceOverpaidAmount = $students->sum('overpaid_amount');

        return view('dashboard.invoices.details', compact(
            'students',
            'statuses',
            'classes',
            'sessions',
            'invoice',
            'terms',
            'accountants',
            'isPrivileged',
            'totalStudents',
            'paidCount',
            'partialCount',
            'unpaidCount',
            'overdueCount',
            'totalStudentInvoiceAmount',
            'totalStudentInvoicePaidAmount',
            'totalStudentInvoiceRemainingAmount',
            'totalStudentInvoiceOverpaidAmount'
        ));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $this->authorize('update', $invoice);

        $user = Auth::user();
        $schoolId = $user->school_id;
        if ($invoice->school_id !== $schoolId) {
            abort(403, 'Unauthorized access to invoice');
        }

        $validated = $request->validate([
            'title' => ['required','string','max:255'],
            'school_term_id' => ['required','integer','exists:school_terms,id'],
            'due_date' => ['required','date'],
            'description' => ['nullable','string','max:2000'],
            'accountants' => ['sometimes','array'],
            'accountants.*' => ['nullable'],
        ]);

        // Ensure term belongs to school
        $termOk = SchoolTerm::where('id', (int) $validated['school_term_id'])
            ->where('school_id', $schoolId)
            ->exists();
        if (!$termOk) {
            return redirect()->back()->with('error', 'Invalid term selected.');
        }

        DB::beginTransaction();
        try {
            $invoice->title = $validated['title'];
            $invoice->school_term_id = (int) $validated['school_term_id'];
            $invoice->due_date = $validated['due_date'];
            $invoice->description = $validated['description'] ?? null;
            $invoice->save();

            // Only Admin/School Admin can edit accountants
            $isPrivileged = $user->hasRole([User::ROLE_ADMIN, User::ROLE_SCHOOL_ADMIN]);
            if ($isPrivileged) {
                $selected = collect($request->input('accountants', []))
                    ->filter(fn($v) => $v !== null && $v !== '')
                    ->values();
                $assignAll = $selected->contains('all');
                if ($assignAll) {
                    $acctIds = User::where('school_id', $schoolId)
                        ->whereHas('roles', function ($q) {
                            $q->where('name', 'like', '%' . User::ROLE_ACCOUNTANT . '%');
                        })
                        ->pluck('id')
                        ->map(fn($v) => (int) $v)
                        ->unique()
                        ->values()
                        ->all();
                } else {
                    $acctIds = $selected
                        ->filter(fn($v) => is_numeric($v))
                        ->map(fn($v) => (int) $v)
                        ->unique()
                        ->values()
                        ->all();
                }
                $invoice->accountants()->sync($acctIds);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Invoice updated successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to update invoice: '.$e->getMessage());
        }
    }

    public function destroy(Request $request, Invoice $invoice)
    {
        $this->authorize('delete', $invoice);

        $user = Auth::user();
        $schoolId = $user->school_id;
        if ($invoice->school_id !== $schoolId) {
            abort(403, 'Unauthorized access to invoice');
        }

        $assignedCount = $invoice->assignedStudents()->count();
        $hasPayments = $invoice->assignedStudents()->where('total_paid', '>', 0)->exists();
        $isPrivileged = $user->hasRole([User::ROLE_ADMIN, User::ROLE_SCHOOL_ADMIN]);

        // Case 3: payments already made
        // - Admin/School Admin: allowed (with password)
        // - Others: not allowed
        if ($hasPayments && !$isPrivileged) {
            return redirect()->back()->with('error', 'Deletion is not allowed because payments already exist for this invoice.');
        }

        // Password confirmation rules:
        // - Admin / School Admin: always require password confirmation for delete (including when payments exist)
        // - Others: require password only when invoice has students assigned (and no payments exist)
        if ($isPrivileged && $assignedCount > 0) {
            $request->validate([
                'password' => ['required', 'current_password'],
            ]);
        }

        DB::beginTransaction();
        try {
            $invoice->accountants()->detach();
            $invoice->delete();

            DB::commit();
            return redirect()->route('invoices.index')->with('success', 'Invoice deleted successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to delete invoice: '.$e->getMessage());
        }
    }

    public function getStudentDetails(InvoiceStudent $invoiceStudent): JsonResponse
    {
        $user = Auth::user();
        $schoolId = $user->school_id;

        // Ensure invoice student belongs to user's school
        if ($invoiceStudent->school_id !== $schoolId) {
            abort(403, 'Unauthorized access to student invoice');
        }

        // Load relationships
        $invoiceStudent->load([
            'student.studentSession' => function ($q) {
                $q->with(['schoolClass', 'schoolSection', 'schoolSession']);
            },
            'invoice'
        ]);

        $student = $invoiceStudent->student;
        $invoice = $invoiceStudent->invoice;

        // Prepare student sessions data
        $sessions = $student->studentSession->map(function ($session) {
            return [
                'class_name' => optional($session->schoolClass)->name,
                'section_name' => optional($session->schoolSection)->name,
                'session_name' => optional($session->schoolSession)->name,
            ];
        });

        // Calculate dues/credits
        $remaining = (float) ($invoiceStudent->remaining_amount ?? 0);
        $overpaid = (float) ($invoiceStudent->overpaid_amount ?? 0);

        // Status badge class
        $statusClass = match($invoiceStudent->payment_status) {
            InvoiceStudent::STATUS_PAID => 'success',
            InvoiceStudent::STATUS_PARTIALLY_PAID => 'warning',
            default => 'danger'
        };

        // Build payment timeline for this invoice student
        $transactions = StudentTransaction::query()
            ->with('transaction')
            ->where('invoice_student_id', $invoiceStudent->id)
            ->orderByDesc('payment_date')
            ->limit(10)
            ->get();

        $timeline = $transactions->map(function (StudentTransaction $st) use ($invoice) {
            return [
                'date' => optional($st->payment_date)->format('Y-m-d'),
                'amount' => (float) $st->amount,
                'method' => (string) ($st->method_type ?? optional($st->transaction)->method ?? ''),
                'original_amount' => $st->original_amount,
                'currency' => $st->currency,
                'fx_rate' => $st->fx_rate,
                'fx_from_code' => $st->fx_from_code,
                'fx_to_code' => $st->fx_to_code,
            ];
        })->values();

        return response()->json([
            'student' => [
                'name' => $student->first_name . ' ' . $student->last_name,
                'admission_no' => $student->admission_no,
                'sessions' => $sessions,
            ],
            'invoice' => [
                'title' => $invoice->title,
                'code' => $invoice->code,
                'due_date' => $invoice->due_date,
                'currency' => $invoice->currency,
                'description' => $invoice->description,
            ],
            'payment' => [
                'total_amount' => $invoiceStudent->total_amount,
                'total_paid' => $invoiceStudent->total_paid,
                'remaining' => $remaining,
                'overpaid' => $overpaid,
                'status' => $invoiceStudent->payment_status,
                'status_class' => $statusClass,
            ],
            'timeline' => $timeline,
            'code' => $invoiceStudent->code,
        ]);
    }

    public function downloadStudentInvoicePdf(InvoiceStudent $invoiceStudent)
    {
        $user = Auth::user();
        $schoolId = $user->school_id;
        if ($invoiceStudent->school_id !== $schoolId) {
            abort(403, 'Unauthorized access to student invoice');
        }

        // Load relationships similar to modal payload
        $invoiceStudent->load([
            'invoice.items',
            'invoice.term',
            'invoice.schoolSession',
            'student',
            'student.studentSession' => function ($q) {
                $q
                    ->with(['schoolClass', 'schoolSection', 'schoolSession'])
                    ->orderByDesc('id');
            },
            'studentTransactions' => function ($q) {
                $q->with('transaction')->orderByDesc('payment_date');
            },
        ]);

        $invoice = $invoiceStudent->invoice;
        $student = $invoiceStudent->student;
        $school  = $invoiceStudent->school;
        $items = $invoice->items ?? collect();
        $currency = strtoupper((string) $invoice->currency);

        $sessions = optional($student)->studentSession ?? collect();
        $invSchoolSessionId = (int) ($invoice?->school_session_id ?? 0);
        $matched = null;
        if (!empty($invSchoolSessionId)) {
            $matched = $sessions->first(function ($ss) use ($invSchoolSessionId) {
                return (int) ($ss->school_session_id ?? 0) === (int) $invSchoolSessionId;
            });
        }
        $latestSession = $matched ?: $sessions->first();
        $classSection = $latestSession
            ? trim(
                (optional($latestSession->schoolClass)->name ?? 'N/A')
                .' ('
                .(optional($latestSession->schoolSection)->name ?? 'N/A')
                .')'
            )
            : null;

        $timeline = $invoiceStudent->studentTransactions->map(function (StudentTransaction $st) use ($invoiceStudent) {
            return [
                'date' => optional($st->payment_date)->format('Y-m-d'),
                'amount' => (float) $st->amount,
                'method' => (string) ($st->method_type ?? optional($st->transaction)->method ?? ''),
                'reference' => (string) (optional($st->transaction)->reference ?? $invoiceStudent->code),
                'original_amount' => $st->original_amount,
                'currency' => $st->currency,
                'fx_rate' => $st->fx_rate,
                'fx_from_code' => $st->fx_from_code,
                'fx_to_code' => $st->fx_to_code,
                'fx_used_date' => $st->fx_used_date,
            ];
        })->values();

        $data = [
            'invoiceStudent' => $invoiceStudent,
            'invoice' => $invoice,
            'student' => $student,
            'items' => $items,
            'currency' => $currency,
            'timeline' => $timeline,
            'net' => (float) ($invoiceStudent->overpaid_amount ?? 0) - (float) ($invoiceStudent->remaining_amount ?? 0),
            'classSection' => $classSection,
            'school' => $school,
        ];

        // return view('dashboard.invoices.pdf.student', $data);

        $pdf = Pdf::loadView('dashboard.invoices.pdf.student', $data);

        $fileName = sprintf('%s_%s.pdf', $invoice->code, $student->admission_no ?? $student->id);
        return $pdf->download($fileName);
    }

    public function bulkPrintStudentInvoicesPdf(Request $request, Invoice $invoice)
    {
        $user = Auth::user();
        $schoolId = $user->school_id;
        if ($invoice->school_id !== $schoolId) {
            abort(403, 'Unauthorized access to invoice');
        }

        $statusKeys = array_keys(InvoiceStudent::getStatusOptions());
        $validated = $request->validate([
            'status' => ['nullable', Rule::in(array_merge(['all'], $statusKeys))],
            'include_student_balance' => ['nullable', 'boolean'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $status = (string) ($validated['status'] ?? 'all');
        $includeStudentBalance = (bool) ($validated['include_student_balance'] ?? false);
        $customNote = trim((string) ($validated['note'] ?? ''));

        $export = InvoiceBulkExport::create([
            'school_id' => $schoolId,
            'invoice_id' => $invoice->id,
            'created_by' => $user->id,
            'status' => InvoiceBulkExport::STATUS_QUEUED,
            'filter_status' => $status,
            'include_student_balance' => $includeStudentBalance,
            'note' => $customNote !== '' ? $customNote : null,
            'total' => null,
            'processed' => 0,
            'file_path' => null,
            'error' => null,
            'expires_at' => now()->addDays(2),
        ]);

        GenerateInvoiceBulkZipJob::dispatch($export->id);

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $export->id,
                'status' => $export->status,
                'total' => $export->total,
                'processed' => $export->processed,
            ]);
        }

        return redirect()
            ->route('invoices.bulk.exports', ['invoice_id' => $invoice->id])
            ->with('success', 'Bulk export started. You can download it when it is ready.');
    }

    public function bulkExportsIndex(Request $request)
    {
        $user = Auth::user();
        $schoolId = $user->school_id;
        $invoiceId = $request->query('invoice_id');

        $query = InvoiceBulkExport::query()
            ->with('invoice')
            ->where('school_id', $schoolId)
            ->where('created_by', $user->id)
            ->orderByDesc('id');

        if (!empty($invoiceId)) {
            $query->where('invoice_id', (int) $invoiceId);
        }

        $exports = $query->paginate(50);

        return view('dashboard.invoices.bulk_exports', compact('exports', 'invoiceId'));
    }

    public function bulkExportStatus(InvoiceBulkExport $export): JsonResponse
    {
        $user = Auth::user();
        if ((int) $export->school_id !== (int) $user->school_id || (int) $export->created_by !== (int) $user->id) {
            abort(403);
        }

        $downloadUrl = null;
        if ($export->status === InvoiceBulkExport::STATUS_READY && $export->file_path) {
            $downloadUrl = route('invoices.bulk.exports.download', ['export' => $export->id]);
        }

        return response()->json([
            'id' => $export->id,
            'status' => $export->status,
            'total' => $export->total,
            'processed' => $export->processed,
            'error' => $export->error,
            'expires_at' => optional($export->expires_at)->toDateTimeString(),
            'download_url' => $downloadUrl,
        ]);
    }

    public function bulkExportDownload(InvoiceBulkExport $export)
    {
        $user = Auth::user();
        if ((int) $export->school_id !== (int) $user->school_id || (int) $export->created_by !== (int) $user->id) {
            abort(403);
        }
        if ($export->status !== InvoiceBulkExport::STATUS_READY || empty($export->file_path)) {
            return redirect()->back()->with('error', 'Export is not ready yet.');
        }
        $disk = Storage::disk('public');
        if (!$disk->exists($export->file_path)) {
            return redirect()->back()->with('error', 'Export file not found.');
        }

        $invoiceCode = (string) optional($export->invoice)->code ?: ('invoice_'.$export->invoice_id);
        $name = sprintf('%s_export_%d.zip', $invoiceCode, $export->id);

        // Best path for large files on local/public disks: stream from filesystem via BinaryFileResponse.
        $defaultDisk = 'public';
        if (in_array($defaultDisk, ['local', 'public'], true)) {
            $absolute = $disk->path($export->file_path);
            return response()->download($absolute, $name, [
                'Content-Type' => 'application/zip',
            ]);
        }

        // Fallback for other disks: stream without reading file into memory.
        $stream = $disk->readStream($export->file_path);
        if ($stream === false) {
            return redirect()->back()->with('error', 'Unable to open export file.');
        }

        return response()->streamDownload(function () use ($stream) {
            while (!feof($stream)) {
                echo fread($stream, 1024 * 1024); // 1MB chunks
                @ob_flush();
                flush();
            }
            if (is_resource($stream)) {
                fclose($stream);
            }
        }, $name, [
            'Content-Type' => 'application/zip',
        ]);
    }

    public function paymentInfo(InvoiceStudent $invoiceStudent): JsonResponse
    {
        $user = Auth::user();
        $schoolId = $user->school_id;
        if ($invoiceStudent->school_id !== $schoolId) {
            abort(403, 'Unauthorized access');
        }
        $invoiceStudent->load('invoice', 'student');
        $student = $invoiceStudent->student;
        $invoice = $invoiceStudent->invoice;
        // load active currencies
        $currencies = Currency::query()
            ->where('is_active', true)
                ->orderBy('code')
                ->get(['id','code','name'])
            ->map(function ($c) {
                return [
                    'id' => $c->id,
                    'code' => strtoupper($c->code),
                    'name' => $c->name,
                ];
            })
            ->values();
        // allowed Undeposited Funds accounts for this user in this school
        $accountsQuery = SchoolAccount::query()
            ->with('currency')
            ->where('school_id', $schoolId)
            ->where('type', SchoolAccount::TYPE_UNDEPOSITED_FUNDS);
        if (! $user->hasRole([User::ROLE_ADMIN, User::ROLE_SCHOOL_ADMIN])) {
            $allowedIds = $user->accounts()->where('school_id', $schoolId)->pluck('school_accounts.id')->all();
            $accountsQuery->whereIn('id', $allowedIds ?: [-1]);
        }
        $accounts = $accountsQuery->get()->map(function (SchoolAccount $a) {
            return [
                'id' => $a->id,
                'label' => $a->account_show_name,
                'currency' => strtoupper(optional($a->currency)->code),
                'type' => $a->type,
            ];
        })->values();
        return response()->json([
            'invoice_student_id' => $invoiceStudent->id,
            'student_id' => $student->id,
            'student_balance' => (float) ($student->balance ?? 0),
            'invoice' => [
                'code' => $invoice->code,
                'description' => $invoice->description ?? $invoice->title,
                'currency' => $invoice->currency,
                'due_date' => (string) $invoice->due_date,
            ],
            'amounts' => [
                'total' => (float) $invoiceStudent->total_amount,
                'paid' => (float) $invoiceStudent->total_paid,
                'remaining' => (float) $invoiceStudent->remaining_amount,
            ],
            'currencies' => $currencies,
            'accounts' => $accounts,
        ]);
    }

    public function payByBalance(PayByBalanceRequest $request, InvoiceStudent $invoiceStudent)
    {
        $user = Auth::user();
        $schoolId = $user->school_id;
        if ($invoiceStudent->school_id !== $schoolId) {
            abort(403, 'Unauthorized access');
        }
        $validated = $request->validated();

        $student = Student::findOrFail((int)($validated['student_id']));
        $this->authorize('makePayment', $student);

        if ($student->id !== $invoiceStudent->student_id) {
            abort(403, 'Invalid student');
        }

        DB::beginTransaction();
        try {
            $invoiceStudent->loadMissing('invoice');
            $invoiceCurrency = strtoupper((string) $invoiceStudent->invoice->currency);
            $school = School::findOrFail($invoiceStudent->school_id);
            $payViaCredit = (bool) $request->boolean('pay_via_credit');
            $requestAmount = $payViaCredit ? null : (float) ($validated['amount'] ?? 0);

            if ($payViaCredit) {
                $availableBalance = (float) ($student->balance ?? 0);
                $remainingBalance = (float) $invoiceStudent->remaining_amount;
                if ($remainingBalance > $availableBalance) {
                    throw new \Exception('Insufficient balance');
                }
//                if ($requestAmount > $remainingBalance) {
//                    $requestAmount = $remainingBalance;
//                }
                $currencyCode = strtoupper((string) ($request->input('currency') ?? $invoiceCurrency));
                // Create student transaction entry (balance)
                $txn = new StudentTransaction();
                $txn->student_id = $invoiceStudent->student_id;
                $txn->invoice_student_id = $invoiceStudent->id;
                $txn->school_id = $invoiceStudent->school_id;
                $txn->amount = $remainingBalance;
                $txn->type = StudentTransaction::TYPE_PAY_BY_BALANCE;
                $txn->method_type = Transaction::PAY_BY_CREDIT;
                $txn->payment_date = $validated['date'];
                $txn->currency = $currencyCode;
                $txn->save();

                // Update aggregates
                $invoiceStudent->total_paid = (float) $invoiceStudent->total_paid + $remainingBalance;
                $invoiceStudent->remaining_amount = max(0.0, (float) $invoiceStudent->total_amount - (float) $invoiceStudent->total_paid);
                $invoiceStudent->payment_status = $invoiceStudent->remaining_amount <= 0
                    ? InvoiceStudent::STATUS_PAID
                    : InvoiceStudent::STATUS_PARTIALLY_PAID;
                $invoiceStudent->save();

                // Deduct from student balance and log via trait
                $this->logStudentBalanceChange(
                    $student,
                    $school,
                    $invoiceStudent,
                    false,
                    'Payment against invoice via balance',
                    $remainingBalance,
                    null,
                    $currencyCode,
                    $txn->id
                );

                // Record income entry (pay by balance)
                SchoolIncome::create([
                    'school_id' => $invoiceStudent->school_id,
                    'transaction_id' => null,
                    'category_id' => Category::defaultIdForSchool($invoiceStudent->school_id, Category::TYPE_INCOME),
                    'invoice_student_id' => $invoiceStudent->id,
                    'source' => SchoolIncome::SOURCE_BY_BALANCE,
                    'type' => SchoolIncome::TYPE_PAY_BY_CREDIT,
                    'amount' => (float) $remainingBalance,
                    'original_amount' => (float) $remainingBalance,
                    'currency' => $invoiceCurrency,
                    'method' => Transaction::PAY_BY_CREDIT,
                    'is_undeposite_funds' => false,
                    'received_at' => $validated['date'],
                    'notes' => 'Payment against invoice via balance',
                ]);
            } else {
                // Manual payment into Undeposited Funds
                $incomingCode = strtoupper((string) $request->input('currency'));
                $accountId = (int) $request->input('bank_account');
                $account = SchoolAccount::where('school_id', $schoolId)->findOrFail($accountId);
                if ($account->type !== SchoolAccount::TYPE_UNDEPOSITED_FUNDS) {
                    throw new \Exception('Selected account is not an Undeposited Funds account.');
                }

                $remainingBefore = (float) $invoiceStudent->remaining_amount;
                if ($remainingBefore <= 0) {
                    throw new \Exception('There is no remaining amount to pay.');
                }
                if ($requestAmount <= 0) {
                    throw new \Exception('Payment amount must be greater than 0.');
                }

                // Convert to invoice currency if needed (invoice totals are always stored in invoice currency)
                $fromCurrency = strtoupper((string) $incomingCode);
                $toCurrency = strtoupper((string) $invoiceCurrency);
                $appliedAmount = (float) $requestAmount;
                $fxRate = null;
                $fxUsedDate = null;
                if ($fromCurrency !== '' && $toCurrency !== '' && $fromCurrency !== $toCurrency) {
                    $conv = app(CurrencyService::class)->convertByCode(
                        (float) $requestAmount,
                        $fromCurrency,
                        $toCurrency,
                        $school,
                        \Carbon\Carbon::parse($validated['date'])
                    );
                    $appliedAmount = (float) ($conv['amount'] ?? $appliedAmount);
                    $fxRate = $conv['rate'] ?? null;
                    $fxUsedDate = $conv['used_date'] ?? null;
                }

                // Apply payment to invoice-student immediately (school has received the money)
                $newTotalPaid = (float) $invoiceStudent->total_paid + $appliedAmount;
                $totalAmount = (float) $invoiceStudent->total_amount;
                $prevOverpaid = (float) ($invoiceStudent->overpaid_amount ?? 0);

                $invoiceStudent->total_paid = $newTotalPaid;
                if ($newTotalPaid >= $totalAmount) {
                    $invoiceStudent->remaining_amount = 0;
                    $invoiceStudent->overpaid_amount = max(0, $newTotalPaid - $totalAmount);
                    $invoiceStudent->payment_status = InvoiceStudent::STATUS_PAID;
                } else {
                    $invoiceStudent->remaining_amount = max(0, $totalAmount - $newTotalPaid);
                    $invoiceStudent->overpaid_amount = 0;
                    $invoiceStudent->payment_status = InvoiceStudent::STATUS_PARTIALLY_PAID;
                }
                $invoiceStudent->is_undeposite_funds = true;
                $invoiceStudent->save();

                $fund = \App\Models\SchoolUndepositedFund::create([
                    'school_id' => $invoiceStudent->school_id,
                    'invoice_student_id' => $invoiceStudent->id,
                    'school_account_id' => $accountId,
                    // Store original received amount/currency (what cashier received)
                    'amount' => (float) $requestAmount,
                    'currency' => $fromCurrency ?: $incomingCode,
                    'received_at' => $validated['date'],
                    'notes' => 'Undeposited Funds recorded from student payment',
                    'status' => \App\Models\SchoolUndepositedFund::STATUS_UNDEPOSITED,
                    'deposited_at' => null,
                ]);

                // Record transaction in student payment history (transaction_id null until bank deposit matches the banking code)
                $studentTxn = StudentTransaction::create([
                    'school_id' => $invoiceStudent->school_id,
                    'student_id' => $invoiceStudent->student_id,
                    'transaction_id' => null,
                    'invoice_student_id' => $invoiceStudent->id,
                    'school_undeposited_fund_id' => $fund->id,
                    'amount' => $appliedAmount,
                    'original_amount' => (float) $requestAmount,
                    'currency' => $toCurrency,
                    'fx_rate' => $fxRate,
                    'fx_from_code' => $fromCurrency,
                    'fx_to_code' => $toCurrency,
                    'fx_used_date' => $fxUsedDate,
                    'type' => StudentTransaction::TYPE_UNDEPOSITED_FUNDS,
                    'method_type' => Transaction::METHOD_CASH,
                    'payment_date' => $validated['date'],
                ]);

                // If user entered more than remaining, allocate extra to student balance
                $newOverpaid = (float) ($invoiceStudent->overpaid_amount ?? 0);
                $deltaOverpaid = max(0.0, $newOverpaid - $prevOverpaid);
                if ($deltaOverpaid > 0) {
                    $this->logStudentBalanceChange(
                        $student,
                        $school,
                        $invoiceStudent,
                        true,
                        'Overpayment allocated to balance (undeposited funds)',
                        $deltaOverpaid,
                        null,
                        $invoiceCurrency,
                        $studentTxn->id
                    );
                }
            }

            DB::commit();
            return redirect()->back()->with('success', 'Payment processed successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed: '.$e->getMessage());
        }
    }

    public function assignStudents(AssignInvoiceStudentsRequest $request, Invoice $invoice): JsonResponse
    {
        $validated = $request->validated();

        $user = Auth::user();
        $schoolId = $user->school_id;

        // if ($invoice->school_id !== $schoolId) {
        //     abort(403, 'Unauthorized access to student invoice');
        // }
        $this->authorize('assign_students', $invoice);

        $overrides = (array)($validated['overrides'] ?? []);
        $studentIds = (array)$validated['student_ids'];
        $invoiceStudentService = new InvoiceStudentService();
        $invoiceStudentService->createInvoiceStudentsByIds($invoice, $studentIds, $schoolId, $overrides);

        return response()->json(['message' => 'Students assigned successfully']);
    }

    public function availableStudentsDataTable(Request $request, Invoice $invoice)
    {
        $user = Auth::user();
        $schoolId = $user->school_id;

        $query = Student::whereSchoolId($schoolId)
            // ->with(['studentSession' => function ($q) {
            //     $q->with(['schoolClass', 'schoolSection', 'schoolSession']);
            // }])
            ->whereNotIn('id', function($q) use ($invoice) {
                $q->select('student_id')->from('invoice_students')->where('invoice_id', $invoice->id);
            });

        // if ($request->filled('class_id')) {
        //     $class = SchoolClass::find($request->get('class_id'));
        //     if ($class) {
        //         $query->whereHas('studentSession', function($q) use ($class) {
        //             $q->where('external_class_id', $class->external_id);
        //         });
        //     }
        // }
        // if ($request->filled('section_id')) {
        //     $section = SchoolSection::find($request->get('section_id'));
        //     if ($section) {
        //         $query->whereHas('studentSession', function($q) use ($section) {
        //             $q->where('external_section_id', $section->external_id);
        //         });
        //     }
        // }
        // if ($request->filled('session_id')) {
        //     $session = SchoolSession::find($request->get('session_id'));
        //     if ($session) {
        //         $query->whereHas('studentSession', function($q) use ($session) {
        //             $q->where('external_session_id', $session->external_id);
        //         });
        //     }
        // }

        $classExternalId = null;
        $sectionExternalId = null;
        $sessionExternalId = null;

        if ($request->filled('class_id')) {
            $classExternalId = SchoolClass::whereKey($request->class_id)
                ->value('external_id');
        }

        if ($request->filled('section_id')) {
            $sectionExternalId = SchoolSection::whereKey($request->section_id)
                ->value('external_id');
        }

        if ($request->filled('session_id')) {
            $sessionExternalId = SchoolSession::whereKey($request->session_id)
                ->value('external_id');
        }

        $studentSessionFilter = function ($q) use (
            $classExternalId,
            $sectionExternalId,
            $sessionExternalId
        ) {
            if ($classExternalId) {
                $q->where('external_class_id', $classExternalId);
            }

            if ($sectionExternalId) {
                $q->where('external_section_id', $sectionExternalId);
            }

            if ($sessionExternalId) {
                $q->where('external_session_id', $sessionExternalId);
            }
        };

        $query->whereHas('studentSession', $studentSessionFilter)
        ->with(['studentSession' => $studentSessionFilter]);

        // dd($query->toSql(), $query->getBindings(), $query->limit(1)->get());

        return DataTables::of($query)
            ->filter(function($q) use ($request) {
                $search = data_get($request->input('search'), 'value');
                if ($search) {
                    $q->where(function($w) use ($search) {
                        $w->where('first_name', 'like', "%{$search}%")
                          ->orWhere('last_name', 'like', "%{$search}%")
                          ->orWhere('admission_no', 'like', "%{$search}%");
                    });
                }
            })
            ->orderColumn('name', function($q, $order) {
                $q->orderBy('first_name', $order)->orderBy('last_name', $order);
            })
            ->addColumn('name', function($s){ return trim($s->first_name.' '.$s->last_name); })
            ->addColumn('classes', function($s){
                return $s->studentSession->map(fn($ss) => optional($ss->schoolClass)->name)->filter()->values()->toArray();
            })
            ->addColumn('sections', function($s){
                return $s->studentSession->map(fn($ss) => optional($ss->schoolSection)->name)->filter()->values()->toArray();
            })
            ->addColumn('sessions', function($s){
                // dd($s->studentSession->map(fn($ss) => optional($ss->schoolSession)->name)->filter()->values()->toArray());
                return $s->studentSession->map(fn($ss) => optional($ss->schoolSession)->name)->filter()->values()->toArray();
            })
            ->addColumn('gender', function($s){
                $gender = mb_substr((string) $s->gender, 0, 1);
                return ucfirst($gender);
            })
            ->orderColumn('gender', function($q, $order) {
                $q->orderBy('gender', $order);
            })
            ->toJson();
    }
}
