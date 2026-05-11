<?php

namespace App\Http\Controllers;
use App\Models\School;
use App\Models\Student;
use App\Models\Currency;
use App\Models\SchoolClass;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\SchoolSection;
use App\Models\InvoiceStudent;
use App\Models\InvoiceAudience;
use Barryvdh\DomPDF\Facade\Pdf;
use Yajra\DataTables\DataTables;
use Illuminate\Http\JsonResponse;
use App\Models\StudentTransaction;
use Illuminate\Support\Facades\Auth;
use App\Models\StudentBalanceHistory;

class StudentController extends Controller
{
    //
    public function index(Request $request){

        $schoolId = Auth::user()?->school_id;
        $classes = SchoolClass::query()
            ->where('school_id', $schoolId)
            ->orderBy('name')
            ->get(['id','name']);

        $search = trim((string) $request->get('q', ''));
        $classId = $request->get('class_id');
        $section = $request->get('section');

        $students = collect();
        if ($search !== '' || $classId || $section) {
            $currentSessionId = getCurrentSessionExternalId();
            $query = Student::query()
                ->with(['studentSession' => function ($q) use ($currentSessionId) {
                    $q
                    ->where('external_session_id', $currentSessionId)
                    ->orderByDesc('id');
                }])
                ->where('school_id', $schoolId);

            if ($search !== '') {
                $query->where(function($q) use ($search){
                    $q->where('first_name', 'like', "%{$search}%")
                      ->orWhere('last_name', 'like', "%{$search}%")
                      ->orWhere('admission_no', 'like', "%{$search}%");
                });
            }



            // if ($section && $classId) {
            //     // dd($section, $classId);
            //     $schoolSection = SchoolSection::where('school_id', $schoolId)->where('school_class_id' , $classId)->where('id', $section)->first();
            //     if ($schoolSection) {
            //         $query->whereHas('studentSession', function($q) use ($schoolSection, $currentSessionId) {
            //             $q->where('external_section_id', $schoolSection->external_id)->where('school_class_id', $schoolSection->school_class_id)->where('external_session_id', $currentSessionId);
            //         });
            //     }

            // }else if ($classId) {
            //     // dd('hi');
            //     $schoolClass = SchoolClass::where('school_id', $schoolId)->where('id', $classId)->first();
            //     if ($schoolClass) {
            //         $query->whereHas('studentSession', function($q) use ($schoolClass, $currentSessionId) {
            //             $q->where('external_class_id', $schoolClass->external_id)->where('external_session_id', $currentSessionId);
            //         });
            //     }
            // }
            // else{
            //     $query->whereHas('studentSession', function($q) use ($currentSessionId) {
            //         $q->where('external_session_id', $currentSessionId);
            //     });
            // }


            $schoolClass = null;
            $schoolSection = null;

            if ($classId) {
                $schoolClass = SchoolClass::where('school_id', $schoolId)
                    ->where('id', $classId)
                    ->first();
            }

            if ($section && $classId) {
                $schoolSection = SchoolSection::where('school_id', $schoolId)
                    ->where('school_class_id', $classId)
                    ->where('id', $section)
                    ->first();
            }

            $query->whereHas('studentSession', function ($q) use (
                $schoolClass,
                $schoolSection,
                $currentSessionId
            ) {
                $q->where('external_session_id', $currentSessionId);

                if ($schoolClass) {
                    $q->where('external_class_id', $schoolClass->external_id);
                }

                if ($schoolSection) {
                    $q->where('external_section_id', $schoolSection->external_id)
                    ->where('school_class_id', $schoolSection->school_class_id);
                }
            });

            // dd($schoolSection, $query->toSql(), $query->getBindings());

            $students = $query->orderBy('first_name')->get();
            // dd($students);
        }

        return view('dashboard.students.index', compact('students', 'classes', 'search', 'classId', 'section'));
    }

    public function details($id){
        $id = decrypt($id);
        $student = Student::query()
            ->with([
                'studentSession' => function ($q) {
                    $q
                        ->with(['schoolClass', 'schoolSection', 'schoolSession'])
                        ->orderByDesc('id');
                }
            ])
            ->find($id);

        if (!$student) {
            abort(404);
        }

        $schoolId = \Illuminate\Support\Facades\Auth::user()?->school_id;
        if ($student->school_id !== $schoolId) {
            abort(403);
        }

        // Aggregates
        $invoicesQuery = InvoiceStudent::query()
            ->where('school_id', $schoolId)
            ->where('student_id', $student->id);

        $totalInvoices = (clone $invoicesQuery)->count();
        $totalPayments = (float) (clone $invoicesQuery)->sum('total_paid');
        $outstandingBalance = (float) (clone $invoicesQuery)->sum('remaining_amount');
        $availableCredits = (float) ($student->balance ?? 0);
        $school = School::where('id', $schoolId)->with('defaultCurrency')->first();
        $schoolDefaultCurrency =  strtoupper(optional($school->defaultCurrency)->code ? Currency::where('is_default', true)->first()->code : null);
        return view('dashboard.students.details', compact(
            'student',
            'totalInvoices',
            'totalPayments',
            'outstandingBalance',
            'availableCredits',
            'school',
            'schoolDefaultCurrency'
        ));
    }

    public function getData(Student $student , Request $request, $type){
        if(!$request->ajax()){
            abort(404);
        }

        $this->authorize('view', $student);
        // if(Auth::user()->school_id !== $student->school_id){
        //     abort(403);
        // }

        $schoolId = $student->school_id;
        $studentId = $student->id;
        if (!$studentId) {
            return DataTables::of(collect())->make(true);
        }

        if ($type === 'invoice') {
            $query = InvoiceStudent::query()
                ->with(['invoice'])
                ->where('school_id', $schoolId)
                ->where('student_id', $studentId)
                ->orderByDesc('id');

            return DataTables::of($query)
                ->filter(function ($q) use ($request , $student) {
                    $search = (string) ($request->input('search.value') ?? '');
                    if ($search === '') return;
                    $searchId = ctype_digit($search) ? (int) $search : null;
                    $q->where(function ($group) use ($search) {
                        $group->where(function ($qq) use ($search) {
                        $qq->Where('total_amount', 'like', "%{$search}%")
                            ->orWhere('payment_status', 'like', "%{$search}%")
                            ->orWhere('total_paid', 'like', "%{$search}%")
                            ->orWhere('remaining_amount', 'like', "%{$search}%")
                        ;
                    })
                    ->orWhereHas('invoice', function ($qi) use ($search) {
                        $qi->where('code', 'like', "%{$search}%")
                            ->orWhere('title', 'like', "%{$search}%")
                            ->orWhere('description', 'like', "%{$search}%")
                            ->orWhere('due_date', 'like', "%{$search}%")
                            ->orWhere('created_at', 'like', "%{$search}%")
                        ;
                    });
                });
                    if ($searchId) {
                        $q->orWhere('invoice_students.id', $searchId);
                    }
                })
                ->addColumn('invoice_no', function (InvoiceStudent $row) {
                    return '<span class="text-blue-600 font-medium">'.e(optional($row->invoice)->code).'</span>';
                })
                ->addColumn('date', function (InvoiceStudent $row) {
                    return optional(optional($row->invoice)->created_at)->format('Y-m-d') ?? '';
                })
                ->addColumn('due_date', function (InvoiceStudent $row) {
                    return (optional($row->invoice)->due_date ?? '');
                })
                ->addColumn('description', function (InvoiceStudent $row) {
                    return e(optional($row->invoice)->description ?? '');
                })
                ->addColumn('amount', function (InvoiceStudent $row) {
                    $currency = strtoupper(optional($row->invoice)->currency ?? 'USD');
                    return $currency.' '.number_format((float)$row->total_amount, 2);
                })
                ->addColumn('paid', function (InvoiceStudent $row) {
                    $currency = strtoupper(optional($row->invoice)->currency ?? 'USD');
                    return $currency.' '.number_format((float)$row->total_paid, 2);
                })
                ->addColumn('balance', function (InvoiceStudent $row) {
                    $currency = strtoupper(optional($row->invoice)->currency ?? 'USD');
                    $net = (float) ($row->overpaid_amount ?? 0) - (float) ($row->remaining_amount ?? 0);
                    $cls = $net > 0 ? 'text-green-600' : ($net < 0 ? 'text-red-600' : 'text-gray-500');
                    $sign = $net > 0 ? '+' : ($net < 0 ? '-' : '');
                    return '<span class="'.$cls.'">'.$sign.' '.$currency.' '.number_format(abs($net), 2).'</span>';
                })
                ->addColumn('status', function (InvoiceStudent $row) {
                    $status = $row->payment_status;
                    $map = [
                        InvoiceStudent::STATUS_PAID => ['success','paid'],
                        InvoiceStudent::STATUS_PARTIALLY_PAID => ['warning','partially paid'],
                        InvoiceStudent::STATUS_UNPAID => ['info','unpaid'],
                    ];
                    [$cls,$txt] = $map[$status] ?? ['info', e($status)];
                    $html = '<span class="status-badge '.$cls.'">'.$txt.'</span>';
                    if ($status === InvoiceStudent::STATUS_UNPAID && !empty(optional($row->invoice)->due_date) && \Carbon\Carbon::parse($row->invoice->due_date)->isPast()) {
                        $html .= ' <span class="status-badge danger">overdue</span>';
                    }
                    if ((bool) ($row->is_undeposite_funds ?? false)) {
                        $html .= ' <span class="status-badge warning">undeposited</span>';
                    }
                    return $html;
                })
                ->addColumn('action', function (InvoiceStudent $row) use ($student)  {
                    $actionBtn = '<div class="action-btns">';
                    $actionBtn .= '<a href="" data-id="'.$row->id.'" class="view-link"><i data-lucide="eye" class="w-4 h-4"></i></a>';

                    if($row->payment_status !== InvoiceStudent::STATUS_PAID && userCanDirect(auth()->user(),'student_profiles.make_payments')){
                        $actionBtn .= '<a href="" data-id="'.$row->id.'" data-student-id="'.(int)$student->id.'" class="payment-link">
                                            <i data-lucide="hand-coins" class="w-4 h-4"></i>
                                        </a>
                                        <a href="'. route("invoice.payment.online", ['id' => encrypt($row->id)]) .'" target="_blank" class="online-payment-link">
                                            <i data-lucide="banknote" class="w-4 h-4"></i>
                                            Make Payment
                                        </a>
                                        ';
                    }
                    $actionBtn .= '</div>';
                    return $actionBtn;
                })
                ->rawColumns(['invoice_no','status','action','balance'])
                ->make(true);
            }

        if ($type === 'paymentHistory') {
            $query = StudentTransaction::query()
                ->with(['invoiceStudent.invoice','transaction'])
                ->where('school_id', $schoolId)
                ->where('student_id', $studentId)
                ->orderByDesc('id');

            return DataTables::of($query)
                ->filter(function ($q) use ($request) {
                    $search = (string) ($request->input('search.value') ?? '');
                    if ($search === '') return;
                    $searchId = ctype_digit($search) ? (int) $search : null;
                    $q->where(function ($group) use ($search) {
                        $group->where(function ($qq) use ($search) {
                            $qq->where('amount', 'like', "%{$search}%")
                                ->orWhere('method_type', 'like', "%{$search}%")
                                ->orWhere('payment_date', 'like', "%{$search}%");
                        })
                        ->orWhereHas('transaction', function ($qt) use ($search) {
                            $qt->where('reference', 'like', "%{$search}%")
                                ->orWhere('reason', 'like', "%{$search}%");
                        })
                        ->orWhereHas('invoiceStudent.invoice', function ($qi) use ($search) {
                            $qi->where('code', 'like', "%{$search}%")
                                ->orWhere('title', 'like', "%{$search}%")
                                ->orWhere('description', 'like', "%{$search}%");
                        })
                        ->orWhereHas('invoiceStudent', function ($qis) use ($search) {
                            $qis->where('payment_status', 'like', "%{$search}%");
                        });
                    });
                    if ($searchId) {
                        $q->orWhere('id', $searchId);
                    }
                })
                ->addColumn('date', fn($row) => optional($row->payment_date)->format('Y-m-d') ?? '')
                ->addColumn('invoice_no', function ($row) {
                    $code = optional(optional($row->invoiceStudent)->invoice)->code;
                    $invoiceStudentId = (int) ($row->invoice_student_id ?? 0);
                    if (!$code || $invoiceStudentId <= 0) {
                        return '—';
                    }
                    return '<a href="#" class="text-blue-600 hover:underline payment-invoice-link" data-invoice-student-id="'.$invoiceStudentId.'">'.e($code).'</a>';
                })
                ->addColumn('description', fn($row) => e(optional(optional($row->invoiceStudent)->invoice)->description ?? optional($row->transaction)->reason ?? ''))
                ->addColumn('method', fn($row) => e($row->method_type ?? optional($row->transaction)->method ?? ''))
                ->addColumn('amount', function ($row) {
                    $currency = strtoupper((string) ($row->currency ?? optional(optional($row->invoiceStudent)->invoice)->currency ?? 'USD'));
                    $base = $currency.' '.(string) ($row->amount ?? '0');
                    $fxFrom = strtoupper((string) ($row->fx_from_code ?? ''));
                    $fxTo = strtoupper((string) ($row->fx_to_code ?? $currency));
                    if ($fxFrom && $fxTo && $fxFrom !== $fxTo) {
                        $original = (string) ($row->original_amount ?? '');
                        $rate = $row->fx_rate ? (string) $row->fx_rate : '';
                        $usedDate = $row->fx_used_date ? (' on '.$row->fx_used_date) : '';
                        $rateStr = $rate !== '' ? (' * '.$rate) : '';
                        return $base.'<div class="text-[11px] text-red-600 mt-0.5">Converted '.$fxFrom.' '.$original.$rateStr.' → '.$fxTo.' '.(string) ($row->amount ?? '').'</div>';
                    }
                    return $base;
                })
                ->addColumn('reference', fn($row) => e(optional($row->invoiceStudent)->code ?? optional($row->transaction)->reference ?? ''))
                ->addColumn('status', function ($row) {
                    $status = $row->invoiceStudent ? $row->invoiceStudent->payment_status : Transaction::STATUS_MANUAL_ALLOCATED;
                    $map = [
                        InvoiceStudent::STATUS_PAID => ['success','paid'],
                        InvoiceStudent::STATUS_PARTIALLY_PAID => ['warning','partially paid'],
                        InvoiceStudent::STATUS_UNPAID => ['info','unpaid'],
                    ];
                    [$cls,$txt] = $map[$status] ?? ['info', e((string)$status)];
                    $html = '<span class="status-badge '.$cls.'">'.$txt.'</span>';
                    if ($row->invoiceStudent && $status === InvoiceStudent::STATUS_UNPAID && !empty(optional($row->invoiceStudent->invoice)->due_date) && \Carbon\Carbon::parse($row->invoiceStudent->invoice->due_date)->isPast()) {
                        $html .= ' <span class="status-badge danger">overdue</span>';
                    }
                    if ($row->invoiceStudent && (bool) ($row->invoiceStudent->is_undeposite_funds ?? false)) {
                        $html .= ' <span class="status-badge warning">undeposited</span>';
                    }
                    return $html;
                })
                ->addColumn('action', function ($row)  {
                    $actionBtn = '<div class="action-btns">';
                    $actionBtn .= '<a href="" data-id="'.encrypt($row->id).'" class="view-link"><i data-lucide="eye" class="w-4 h-4"></i></a>';
                    $actionBtn .= '</div>';
                    return $actionBtn;
                })
                ->rawColumns(['invoice_no','status','action','amount'])
                ->make(true);
            }

        if ($type === 'credit') {
            $query = StudentBalanceHistory::query()
                ->with(['invoiceStudent.invoice' , 'transaction'])
                ->where('school_id', $schoolId)
                ->where('student_id', $studentId)
                ->orderByDesc('id');

            return DataTables::of($query)
                ->filter(function ($q) use ($request) {
                    $search = (string) ($request->input('search.value') ?? '');
                    if ($search === '') return;
                    $q->where(function ($group) use ($search) {
                        $group->where(function ($qq) use ($search) {
                        $qq->where('amount', 'like', "%{$search}%")
                           ->orWhere('description', 'like', "%{$search}%")
                           ->orWhere('balance_after', 'like', "%{$search}%")
                           ->orWhere('created_at', 'like', "%{$search}%");
                    })
                    ->orWhere(function ($qmap) use ($search) {
                        $s = strtolower($search);
                        if ($s === 'credit') {
                            $qmap->where('is_added', true);
                        } elseif ($s === 'debit') {
                            $qmap->where('is_added', false);
                        }
                    })
                    ->orWhereHas('transaction', function ($qt) use ($search) {
                        $qt->where('reference', 'like', "%{$search}%");
                    })
                    ->orWhereHas('invoiceStudent.invoice', function ($qi) use ($search) {
                        $qi->where('code', 'like', "%{$search}%");
                    });
                    });
                })
                ->addColumn('date', fn($row) => optional($row->created_at)->format('Y-m-d') ?? '')
                ->addColumn('type', fn($row) => $row->is_added ? '<span class="simple-badge success">credit</span>' : '<span class="simple-badge danger">debit</span>')
                ->addColumn('amount', fn($row) => ($row->is_added ? '+' : '-') . number_format((float)$row->amount, 2))
                ->addColumn('description', fn($row) => e($row->description ?? ''))
                ->addColumn('reference', function ($row) {
                    $ref = optional($row->invoiceStudent)->code ?? optional($row->transaction)->reference;
                    if (!$ref) {
                        return '—';
                    }
                    $studentTxnId = (int) ($row->student_transaction_id ?? 0);
                    if ($studentTxnId > 0) {
                        return '<a href="#" class="text-blue-600 hover:underline credit-ref-link" data-student-tx-id="'.$studentTxnId.'">'.e($ref).'</a>';
                    }
                    return e($ref);
                })
                ->addColumn('balance', fn($row) => number_format((float)$row->balance_after, 2))
                ->rawColumns(['type', 'reference'])
                ->make(true);
        }

        return DataTables::of(collect())->make(true);
    }

    public function getPaymentHistory(Request $request): JsonResponse
    {
        if (!$request->ajax()) {
            abort(404);
        }
        $id  = decrypt($request->id);
        $studentTransaction = StudentTransaction::where('id',$id)->with(['invoiceStudent.invoice','transaction', 'undepositedFund.account'])->first();

        $status = $studentTransaction->invoiceStudent ? $studentTransaction->invoiceStudent->payment_status : Transaction::STATUS_MANUAL_ALLOCATED;
        $map = [
            InvoiceStudent::STATUS_PAID => ['success','paid'],
            InvoiceStudent::STATUS_PARTIALLY_PAID => ['warning','partially paid'],
            InvoiceStudent::STATUS_UNPAID => ['info','unpaid'],
        ];
        [$cls,$txt] = $map[$status] ?? ['info', e((string)$status)];
        $statusHtml = '<span class="status-badge '.$cls.'">'.$txt.'</span>';
        if ($studentTransaction->invoiceStudent && $status === InvoiceStudent::STATUS_UNPAID && !empty(optional($studentTransaction->invoiceStudent->invoice)->due_date) && \Carbon\Carbon::parse($studentTransaction->invoiceStudent->invoice->due_date)->isPast()) {
            $statusHtml .= ' <span class="status-badge danger">overdue</span>';
        }
        if ($studentTransaction->invoiceStudent && (bool) ($studentTransaction->invoiceStudent->is_undeposite_funds ?? false)) {
            $statusHtml .= ' <span class="status-badge warning">undeposited</span>';
        }
        $studentTransaction->status_html = $statusHtml;

        $currency = strtoupper((string) ($studentTransaction->currency ?? optional(optional($studentTransaction->invoiceStudent)->invoice)->currency ?? 'USD'));
        $base = $currency.' '.(string) ($studentTransaction->amount ?? '0');
        $fxFrom = strtoupper((string) ($studentTransaction->fx_from_code ?? ''));
        $fxTo = strtoupper((string) ($studentTransaction->fx_to_code ?? $currency));
        if ($fxFrom && $fxTo && $fxFrom !== $fxTo) {
            $original = (string) ($studentTransaction->original_amount ?? '');
            $rate = $studentTransaction->fx_rate ? (string) $studentTransaction->fx_rate : '';
            $rateStr = $rate !== '' ? (' * '.$rate) : '';
            $paidAmount =  $base.'<div class="text-[11px] text-red-600 mt-0.5">Converted '.$fxFrom.' '.$original.$rateStr.' → '.$fxTo.' '.(string) ($studentTransaction->amount ?? '').'</div>';
        }
        $studentTransaction->paid_amount_html = $paidAmount ?? $base;
        return response()->json($studentTransaction);
    }

    public function downloadPaymentReceipt(Request $request){
        $id  = decrypt($request->id);
        $studentTransaction = StudentTransaction::where('id',$id)->with(['school', 'student', 'invoiceStudent.invoice','transaction', 'undepositedFund.account'])->first();

        $status = $studentTransaction->invoiceStudent ? $studentTransaction->invoiceStudent->payment_status : Transaction::STATUS_MANUAL_ALLOCATED;
        $map = [
            InvoiceStudent::STATUS_PAID => ['success','paid'],
            InvoiceStudent::STATUS_PARTIALLY_PAID => ['warning','partially paid'],
            InvoiceStudent::STATUS_UNPAID => ['info','unpaid'],
        ];
        [$cls,$txt] = $map[$status] ?? ['info', e((string)$status)];
        $statusHtml = '<span class="status-badge '.$cls.'">'.$txt.'</span>';
        if ($studentTransaction->invoiceStudent && $status === InvoiceStudent::STATUS_UNPAID && !empty(optional($studentTransaction->invoiceStudent->invoice)->due_date) && \Carbon\Carbon::parse($studentTransaction->invoiceStudent->invoice->due_date)->isPast()) {
            $statusHtml .= ' <span class="status-badge danger">overdue</span>';
        }
        if ($studentTransaction->invoiceStudent && (bool) ($studentTransaction->invoiceStudent->is_undeposite_funds ?? false)) {
            $statusHtml .= ' <span class="status-badge warning">undeposited</span>';
        }
        $studentTransaction->status_html = $statusHtml;


        $currency = strtoupper((string) ($studentTransaction->currency ?? optional(optional($studentTransaction->invoiceStudent)->invoice)->currency ?? 'USD'));
        $base = $currency.' '.(string) (number_format($studentTransaction->amount ?? 0, 2));
        $fxFrom = strtoupper((string) ($studentTransaction->fx_from_code ?? ''));
        $fxTo = strtoupper((string) ($studentTransaction->fx_to_code ?? $currency));
        if ($fxFrom && $fxTo && $fxFrom !== $fxTo) {
            $original = (string) ($studentTransaction->original_amount ?? '');
            $rate = $studentTransaction->fx_rate ? (string) $studentTransaction->fx_rate : '';
            $rateStr = $rate !== '' ? (' * '.$rate) : '';
            $paidAmount =  $base.'<div class="text-[11px] text-red-600 mt-0.5" style="font-size:11px; color:#DC2626; margin-top:0.5rem;">Converted '.$fxFrom.' '.$original.$rateStr.' → '.$fxTo.' '.(string) ($studentTransaction->amount ?? '').'</div>';
        }
        $studentTransaction->paid_amount_html = $paidAmount ?? $base;

        $data = array(
            'item' => $studentTransaction
        );
        // return view('dashboard.students.pdf.payment-receipt', $data);
        $pdf = Pdf::loadView('dashboard.students.pdf.payment-receipt', $data);
        $fileName = sprintf('payment-reciept-%s.pdf', 'PR-'.$studentTransaction->id);
        return $pdf->download($fileName);
    }

    public function invoiceStudentDetails(InvoiceStudent $invoiceStudent): JsonResponse
    {
        // Eager load related data on the bound model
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
            'studentTransactions' => function($q){
                $q->with('transaction')->orderByDesc('payment_date')->limit(10);
            }
        ]);

        if (Auth::user()->school_id !== $invoiceStudent->school_id) {
            abort(403);
        }

        $student = $invoiceStudent->student;
        $invoice = $invoiceStudent->invoice;
        $sessions = optional($student)->studentSession ?? collect();
        $invSchoolSessionId = (int) ($invoice?->school_session_id ?? 0);

        // Prefer class/section from the same session as the invoice
        $matched = null;
        if (!empty($invSchoolSessionId)) {
            $matched = $sessions->first(function ($ss) use ($invSchoolSessionId) {
                return (int) ($ss->school_session_id ?? 0) === (int) $invSchoolSessionId;
            });
        }

        // Fallback to latest known session if invoice has no session or no match
        $latestSession = $matched ?: $sessions->first();

        $classSection = $latestSession
            ? trim(
                (optional($latestSession->schoolClass)->name ?? 'N/A')
                .' ('
                .(optional($latestSession->schoolSection)->name ?? 'N/A')
                .')'
            )
            : null;
        $termName = optional($invoice?->term)->name;
        $sessionName = optional($invoice?->schoolSession)->name;

        $statusClass = match($invoiceStudent->payment_status) {
            InvoiceStudent::STATUS_PAID => 'success',
            InvoiceStudent::STATUS_PARTIALLY_PAID => 'warning',
            default => 'danger'
        };

        $timeline = $invoiceStudent->studentTransactions->map(function (\App\Models\StudentTransaction $st) use ($invoice , $invoiceStudent) {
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
            ];
        })->values();

        return response()->json([
            'issue_date' => optional($invoiceStudent->created_at)->format('Y-m-d'),
            'code' => $invoiceStudent->code,
            'student' => [
                'name' => trim($student->first_name.' '.$student->last_name),
                'admission_no' => $student->admission_no,
                'class_section' => $classSection,
            ],
            'invoice' => [
                'title' => $invoice->title,
                'description' => $invoice->description,
                'currency' => $invoice->currency,
                'due_date' => (string) $invoice->due_date,
                'code' => $invoice->code,
                'term' => [
                    'name' => $termName,
                ],
                'session' => [
                    'name' => $sessionName,
                ],
            ],
            'items' => ($invoice->items ?? collect())->map(function($item){
                return [
                    'title' => (string) $item->title,
                    'amount' => (float) $item->amount,
                ];
            })->values(),
            'amounts' => [
                'total' => (float) $invoiceStudent->total_amount,
                'paid' => (float) $invoiceStudent->total_paid,
                'remaining_amount' => (float) $invoiceStudent->remaining_amount,
                'overpaid' => (float) ($invoiceStudent->overpaid_amount ?? 0),
            ],
            'status' => [
                'value' => $invoiceStudent->payment_status,
                'class' => $statusClass,
            ],
            'timeline' => $timeline,
        ]);
    }
}
