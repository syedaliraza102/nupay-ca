@extends('dashboard.layouts.default')
@section('title', 'Invoice')
@section('page_heading', $invoice->title)
@section('beforeCSS')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endsection
@section('content')

<div class="flex flex-wrap gap-4 items-center justify-end md:justify-between">
    <div class="flex flex-wrap items-center gap-4">
        <a href="{{route('invoices.index')}}" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] hover:bg-accent hover:text-accent-foreground h-9 px-4 py-3">
            <i data-lucide="arrow-left" class="w-4 h-4 mr-2"></i>
            Back to Master Invoices
        </a>
        <div>
            <h1 class="font-semibold text-gray-900 flex items-center gap-2">
                <i data-lucide="building" class="w-5 h-5"></i>
                {{$invoice->title}}
            </h1>
            <div class="flex items-center gap-2 text-sm text-gray-500 mt-1">
                <span>{{$invoice->code}}</span>
                <span>•</span>
                <span>Due: {{ optional($invoice->due_date)->format('Y-m-d') ?? $invoice->due_date }}</span>
                <span class="status-badge active">{{$invoice->status}}</span>
            </div>
        </div>
    </div>
    <div class="flex flex-wrap gap-2">
        @directcan('invoice.delete')
        <button id="openDeleteInvoiceModal" type="button"
                data-assigned="{{ (int) $totalStudents }}"
                data-has-payments="{{ ($totalStudentInvoicePaidAmount ?? 0) > 0 ? 1 : 0 }}"
                data-privileged="{{ auth()->user()?->hasRole([\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_SCHOOL_ADMIN]) ? 1 : 0 }}"
                class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-9 px-4 py-2">
            <i data-lucide="trash-2" color="#da0b0b" class="w-4 h-4 mr-2"></i>
            Delete Invoice
        </button>
        @enddirectcan
        @directcan('invoice.edit')
        <button id="openEditInvoiceModal" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-9 px-4 py-2">
            <i data-lucide="square-pen" class="w-4 h-4 mr-2"></i>
            Edit Invoice
        </button>
        @enddirectcan
        <button class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-9 px-4 py-2">
            <i data-lucide="refresh-cw" class="w-4 h-4 mr-2"></i>
            Refresh
        </button>
        @directcan('invoice.assign_students')
            <button id="openAssignStudentsModal" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-9 px-4 py-2">
                <i data-lucide="users" class="w-4 h-4 mr-2"></i>
                Assign Students
            </button>
        @enddirectcan
        @directcan('invoice.email_parents')
            <button class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-9 px-4 py-2" @disabled(count($students) <=0)>
                <i data-lucide="mail" class="w-4 h-4 mr-2"></i>
                Email Parents
            </button>
        @enddirectcan
        <button id="openBulkPrintModal" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-9 px-4 py-2" @disabled((int) $totalStudents <= 0)>
            <i data-lucide="printer" class="w-4 h-4 mr-2"></i>
            Print Bulk Invoices
        </button>
        <button id="exportCSV" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] bg-primary text-white hover:bg-primary/90 h-9 px-4 py-2" @disabled(count($students) <=0)>
            <i data-lucide="download" class="w-4 h-4 mr-2"></i>
            Export
        </button>
    </div>
</div>

<div id="bulkPrintModal" tabindex="-1" aria-hidden="true" class="so-modal hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-3 w-full max-w-lg max-h-full">
        <div class="relative bg-white rounded-lg shadow-sm">
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Print Bulk Invoices</h3>
                <button type="button" class="closeBulkPrintModal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                    <i data-lucide="X" class="w-5 h-5"></i>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>

            <form id="bulkPrintForm" method="POST" action="{{ route('invoices.bulk.print', ['invoice' => $invoice->id]) }}" class="p-4 md:p-5 space-y-4">
                @csrf

                <div class="text-xs text-gray-500">
                    This downloads a ZIP of student invoice PDFs (safe for large volumes, e.g. 10,000 students).
                </div>

                <div id="bulkPrintStartedMsg" class="hidden text-xs text-green-700 bg-green-50 border border-green-200 rounded-lg p-3">
                    Export started. Click <strong>View Downloaded File</strong> to see and download it when ready.
                </div>

                <div>
                    <label for="bulk_status" class="block mb-2 text-sm font-medium text-gray-900">Status</label>
                    <select id="bulk_status" name="status" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5">
                        <option value="all">All</option>
                        @foreach(\App\Models\InvoiceStudent::getStatusOptions() as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <input id="include_student_balance" type="checkbox" name="include_student_balance" value="1" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-0">
                    <label for="include_student_balance" class="text-sm text-gray-700">Include Student Balances</label>
                </div>

                <div>
                    <label for="bulk_note" class="block mb-2 text-sm font-medium text-gray-900">Custom Note (optional)</label>
                    <textarea id="bulk_note" name="note" rows="3" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5" placeholder="Write a note that will appear on each invoice..."></textarea>
                </div>

                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" class="closeBulkPrintModal block items-center border bg-background text-foreground hover:bg-accent hover:text-accent-foreground focus:ring-4 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Cancel
                    </button>
                    <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Start Export
                    </button>
                </div>

                <a id="bulkPrintViewDownloads"
                   href="{{ route('invoices.bulk.exports', ['invoice_id' => $invoice->id]) }}"
                   class="w-full inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium bg-primary text-white hover:bg-primary/90 h-11 px-4 py-2">
                    <i data-lucide="eye" class="w-4 h-4"></i>
                    View Downloaded File
                </a>
            </form>
        </div>
    </div>
</div>

@directcan('invoice.edit')
<div id="editInvoiceModal" tabindex="-1" aria-hidden="true" class="so-modal hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-3 w-full max-w-2xl max-h-full">
        <div class="relative bg-white rounded-lg shadow-sm">
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Edit Master Invoice</h3>
                <button type="button" class="closeEditInvoiceModal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                    <i data-lucide="X" class="w-5 h-5"></i>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>

            <form method="POST" action="{{ route('invoices.update', ['invoice' => $invoice->id]) }}" class="p-4 md:p-5">
                @csrf
                @method('PUT')

                <div class="grid gap-4 mb-4 grid-cols-2">
                    <div class="col-span-2 sm:col-span-1">
                        <label for="edit_title" class="block mb-2 text-sm font-medium text-gray-900">Title <span class="text-red-500">*</span></label>
                        <input type="text" name="title" id="edit_title" value="{{ $invoice->title }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5" required>
                    </div>

                    <div class="col-span-2 sm:col-span-1">
                        <label for="edit_school_term_id" class="block mb-2 text-sm font-medium text-gray-900">Term <span class="text-red-500">*</span></label>
                        <select id="edit_school_term_id" name="school_term_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5" required>
                            <option value="">--Select Term--</option>
                            @foreach(($terms ?? collect()) as $t)
                                <option value="{{ $t->id }}" @selected((int) $invoice->school_term_id === (int) $t->id)>{{ $t->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-span-2 sm:col-span-1">
                        <label for="edit_due_date" class="block mb-2 text-sm font-medium text-gray-900">Due Date <span class="text-red-500">*</span></label>
                        <input type="date" name="due_date" id="edit_due_date" value="{{ optional($invoice->due_date)->format('Y-m-d') ?? $invoice->due_date }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5" required>
                    </div>
                    @if(!empty($isPrivileged) && $isPrivileged)
                        <div class="col-span-2 sm:col-span-1">
                            <label for="accountants" class="block mb-2 text-sm font-medium text-gray-900">Accountants</label>
                            @php
                                $allAcctIds = collect($accountants ?? collect())->pluck('id')->map(fn($v) => (int) $v)->values();
                                $assignedIds = $invoice->accountants()->pluck('users.id')->map(fn($v) => (int) $v)->values();
                                $allSelected = $allAcctIds->count() > 0 && $assignedIds->count() === $allAcctIds->count();
                            @endphp
                            <select id="edit_accountants" name="accountants[]" class="select2" multiple style="width:100% !important;">
                                <option value="all" @selected($allSelected)>All</option>
                                @foreach(($accountants ?? collect()) as $u)
                                    <option value="{{ $u->id }}" @selected(!$allSelected && in_array((int)$u->id, $assignedIds->all(), true))>{{ $u->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="col-span-2">
                        <label for="edit_description" class="block mb-2 text-sm font-medium text-gray-900">Description</label>
                        <textarea name="description" id="edit_description" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5">{{ $invoice->description }}</textarea>
                    </div>

                </div>

                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" class="closeEditInvoiceModal block items-center border bg-background text-foreground hover:bg-accent hover:text-accent-foreground focus:ring-4 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Cancel
                    </button>
                    <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@enddirectcan

@directcan('invoice.delete')
<div id="deleteInvoiceModal" tabindex="-1" aria-hidden="true" class="so-modal hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-3 w-full max-w-md max-h-full">
        <div class="relative bg-white rounded-lg shadow-sm">
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Delete Invoice</h3>
                <button type="button" class="closeDeleteInvoiceModal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                    <i data-lucide="X" class="w-5 h-5"></i>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>

            <form method="POST" action="{{ route('invoices.destroy', ['invoice' => $invoice->id]) }}" class="p-4 md:p-5 space-y-4">
                @csrf
                @method('DELETE')

                <div id="deleteInvoiceMessage" class="text-sm text-gray-700"></div>

                <div id="deleteInvoicePasswordHolder" class="hidden">
                    <label for="delete_password" class="block mb-2 text-sm font-medium text-gray-900">Confirm Password <span class="text-red-500">*</span></label>
                    <input type="password" name="password" id="delete_password" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5" placeholder="Enter your password">
                </div>

                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" class="closeDeleteInvoiceModal block items-center border bg-background text-foreground hover:bg-accent hover:text-accent-foreground focus:ring-4 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Cancel
                    </button>
                    <button type="submit" class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Delete
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@enddirectcan

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border shadow-black/5">
        <div class="p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="p-2 rounded-lg bg-blue-100">
                        <i data-lucide="users" class="w-4 h-4 text-blue-600"></i>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-semibold text-gray-900">{{$totalStudents}}</div>
                <div class="text-sm text-gray-600 mt-1">Assigned Students</div>
            </div>
            <div class="flex flex-wrap items-center gap-2 justify-start mt-4">
                <span class="status-badge success">{{$paidCount}} paid</span>
                <span class="status-badge warning">{{$partialCount}} partial</span>
                <span class="status-badge danger">{{$unpaidCount}} unpaid</span>
            </div>
        </div>
    </div>
    <div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border shadow-black/5">
        <div class="p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="p-2 rounded-lg bg-gray-100">
                        <i data-lucide="dollar-sign" class="w-4 h-4 text-gray-600"></i>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-semibold text-gray-900">{{ strtoupper($invoice->currency) }} {{ number_format($totalStudentInvoiceAmount, 2) }}</div>
                <div class="text-sm text-gray-600 mt-1">Total Due</div>
            </div>
{{--            <div class="flex items-center justify-between mt-4">--}}
{{--                <span class="text-xs text-gray-500">{{ $totalStudents }} x {{ strtoupper($invoice->currency) }} {{ number_format($invoice->total_amount, 2) }}</span>--}}
{{--            </div>--}}
        </div>
    </div>
    @php
        $percentagePaid = $totalStudentInvoiceAmount > 0 ? round(( ($totalStudentInvoicePaidAmount - $totalStudentInvoiceOverpaidAmount) / $totalStudentInvoiceAmount) * 100, 1) : 0;
        $totalOutstanding = $totalStudentInvoiceRemainingAmount;
        $percentageOutstanding = $totalStudentInvoiceAmount > 0 ? round(($totalOutstanding / $totalStudentInvoiceAmount) * 100, 1) : 0;
    @endphp
    <div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border shadow-black/5">
        <div class="p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="p-2 rounded-lg bg-green-100">
                        <i data-lucide="check" class="w-4 h-4 text-green-600"></i>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-semibold text-green-600">{{ strtoupper($invoice->currency) }} {{ number_format($totalStudentInvoicePaidAmount, 2) }}</div>
                <div class="text-sm text-gray-600 mt-1">Total Paid</div>
            </div>
            <div class="flex items-center justify-between mt-4">
                <span class="text-xs text-gray-500">{{ $percentagePaid }}% collected</span>
                <span class="text-xs font-medium flex items-center gap-1 text-green-600">
                    <i data-lucide="trending-up" class="w-3 h-3"></i>
                    {{ $percentagePaid }}%
                </span>
            </div>
        </div>
    </div>
    <div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border shadow-black/5">
        <div class="p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="p-2 rounded-lg bg-red-100">
                        <i data-lucide="triangle-alert" class="w-4 h-4  text-red-600"></i>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-semibold text-red-600">{{ strtoupper($invoice->currency) }} {{ number_format($totalOutstanding, 2) }}</div>
                <div class="text-sm text-gray-600 mt-1">Outstanding</div>
            </div>
            <div class="flex items-center justify-between mt-4">
                <span class="text-xs text-gray-500">{{ $percentageOutstanding }}% remaining</span>
                <span class="text-xs font-medium flex items-center gap-1 text-red-600">
                    <i data-lucide="trending-down" class="w-3 h-3"></i>
                    {{ $percentageOutstanding }}%
                </span>
            </div>
        </div>
    </div>

</div>

<div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border-0 shadow-black/5">
    <div class="p-4">
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i data-lucide="funnel" class="w-4 h-4 text-gray-600"></i>
                    <span class="font-medium text-gray-900">Filters</span>
                    <span class="count-filter hidden items-center justify-center rounded-md border px-2 py-0.5 text-xs font-medium w-fit whitespace-nowrap shrink-0 focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] transition-[color,box-shadow] overflow-hidden border-transparent bg-blue-100 text-blue-700">0</span>
                </div>
                <button class="clear-filter hidden items-center justify-center whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 outline-none hover:bg-accent h-8 rounded-md gap-1.5 px-3 text-gray-500 hover:text-gray-700">
                    <i data-lucide="x" class="w-4 h-4 mr-1"></i>
                    Clear All
                </button>
            </div>
            <div class="flex flex-wrap items-center gap-4">
                <div class="flex-1 relative">
                    <i data-lucide="search" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4"></i>
                    <input id="searchStudentsTable" type="search" class="placeholder:text-muted-foreground border-0 flex h-9 w-full min-w-[200px] rounded-md px-3 py-1 text-base bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 pl-10" placeholder="Search by Student name or ADM..." value="" @disabled(count($students) <=0)>
                </div>
                <select name="classes" id="classesSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[180px]" @disabled(count($students) <=0)>
                    <option value="">All Classes</option>
                    @foreach($classes as $class)
                    <option value="{{ $class->id }}">{{ ucfirst($class->name) }}</option>
                    @endforeach
                </select>

                <select name="sections" id="sectionsSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[160px]" disabled>
                    <option value="">All Sections</option>
                </select>

                <select name="status" id="statusSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[140px]" @disabled(count($students) <=0)>
                    <option value="">All Status</option>
                    @foreach($statuses as $key => $status)
                    <option value="{{ ($key) }}">{{ ucfirst($status) }}</option>
                    @endforeach
                </select>

                <select name="range_column" id="rangeColumnSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[170px]" @disabled(count($students) <=0)>
                    <option value="">Range Column</option>
                    <option value="total_amount">Total Amount</option>
                    <option value="total_paid">Total Paid</option>
                    <option value="remaining_amount">Remaining Amount</option>
                    <option value="overpaid_amount">Overpaid Amount</option>
                </select>

                <div class="flex items-center gap-2">
                    <input id="rangeMin" type="number" step="0.01" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 w-[120px]" placeholder="Min" @disabled(count($students) <=0)>
                    <span class="text-xs text-gray-400">—</span>
                    <input id="rangeMax" type="number" step="0.01" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 w-[120px]" placeholder="Max" @disabled(count($students) <=0)>
                </div>

            </div>

        </div>
    </div>
</div>

<div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border-0 shadow-black/5 ">
    <div class="p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <p class="text-sm text-gray-500"><span id="studentsTableInfo">Showing - of - students</span></p>
            </div>
        </div>
        <div class="table-holder">
            <div class="overflow-x-auto">
                <div class="relative w-full overflow-x-auto">
                    <table id="studentsTable">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>ADM No.</th>
                                <th>Class</th>
                                <th class="no-sort">Session</th>
                                <th>Amount</th>
                                <th>Paid</th>
                                <th>Balance</th>
                                <th>Status</th>
                                <th>Last Payment</th>
                                <th class="no-sort">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $invoiceStudent)
                                <tr
                                    data-total-amount="{{ (float) $invoiceStudent->total_amount }}"
                                    data-total-paid="{{ (float) $invoiceStudent->total_paid }}"
                                    data-remaining-amount="{{ (float) $invoiceStudent->remaining_amount }}"
                                    data-overpaid-amount="{{ (float) $invoiceStudent->overpaid_amount }}"
                                >
                                    <td>
                                        <a href="{{ route('students.details', ['id' => encrypt((int) $invoiceStudent->student->id)]) }}"
                                           class="text-blue-600 hover:underline">
                                            {{ $invoiceStudent->student->first_name }} {{ $invoiceStudent->student->last_name }}
                                        </a>
                                    </td>
                                    <td>
                                        <a href="{{ route('students.details', ['id' => encrypt((int) $invoiceStudent->student->id)]) }}"
                                           class="text-blue-600 hover:underline">
                                            {{ $invoiceStudent->student->admission_no }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="flex gap-1 items-stretch flex-col">
                                            {{-- @foreach($invoiceStudent->student->studentSession as $session)
                                                <div class="">
                                                    {{ optional($session->schoolClass)->name ?? 'N/A' }} ({{ optional($session->schoolSection)->name ?? 'N/A' }})
                                                </div>
                                            @endforeach --}}
                                            <div>
                                                {{ optional($invoiceStudent->student->latestStudentSession->schoolClass)->name ?? 'N/A' }}
                                                ({{ optional($invoiceStudent->student->latestStudentSession->schoolSection)->name ?? 'N/A' }})
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="flex gap-1 items-stretch flex-col">
                                            {{-- @foreach($invoiceStudent->student->studentSession as $session)
                                                <div class="simple-badge info">
                                                    {{ optional($session->schoolSession)->name ?? 'N/A' }}
                                                </div>
                                            @endforeach --}}
                                            <div class="simple-badge info">
                                                {{ optional($invoiceStudent->student->latestStudentSession->schoolSession)->name ?? 'N/A' }}
                                            </div>
                                        </div>
                                    </td>
                                    <td data-filter="{{ $invoiceStudent->total_amount }}" data-order="{{ $invoiceStudent->total_amount }}">
                                        {{ strtoupper($invoice->currency) }} {{ number_format($invoiceStudent->total_amount, 2) }}
                                    </td>
                                    <td data-filter="{{ $invoiceStudent->total_paid }}" data-order="{{ $invoiceStudent->total_paid }}">
                                        <span class="text-green-600">{{ strtoupper($invoice->currency) }} {{ number_format($invoiceStudent->total_paid, 2) }}</span>
                                    </td>
                                    @php
                                        $net = (float)$invoiceStudent->overpaid_amount - (float)$invoiceStudent->remaining_amount;
                                    @endphp
                                    <td data-filter="{{ $net }}" data-order="{{ $net }}">
                                        <span class="{{ $net > 0 ? 'text-green-600' : ($net < 0 ? 'text-red-600' : 'text-gray-500') }}">
                                            {{ $net > 0 ? '+' : ($net < 0 ? '-' : '') }}
                                            {{ strtoupper($invoice->currency) }} {{ number_format(abs($net), 2) }}
                                        </span>
                                    </td>
                                    <td data-filter="{{ $invoiceStudent->payment_status }}" data-order="{{ $invoiceStudent->payment_status }}">
                                        <div class="status-badge {{ $invoiceStudent->payment_status === \App\Models\InvoiceStudent::STATUS_PAID ? 'success' : ($invoiceStudent->payment_status === \App\Models\InvoiceStudent::STATUS_PARTIALLY_PAID ? 'warning' : 'danger') }}">
                                            {{ $invoiceStudent->payment_status }}
                                        </div>
                                        @if($invoiceStudent->payment_status === \App\Models\InvoiceStudent::STATUS_UNPAID && !empty($invoice->due_date) && \Carbon\Carbon::parse($invoice->due_date)->isPast())
                                            <div class="status-badge danger mt-1">overdue</div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="font-mono text-medium">
                                            {{ optional($invoiceStudent->latestTransaction?->payment_date)->format('Y-m-d') ?? '—' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            <a href="#" class="view-link" data-invoice-student-id="{{ $invoiceStudent->id }}">
                                                <i data-lucide="eye" class="w-4 h-4"></i>
                                            </a>
                                            @directcan('invoice.email_parents')
                                                <a href="#" class="action-btn" type="button">
                                                    <i data-lucide="send" class="w-4 h-4"></i>
                                                </a>
                                            @enddirectcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th class="text-gray-700">Totals</th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th class="font-mono total-amount">{{ strtoupper($invoice->currency) }} 0.00</th>
                                <th class="font-mono success total-paid">{{ strtoupper($invoice->currency) }} 0.00</th>
                                <th class="font-mono total-balance">{{ strtoupper($invoice->currency) }} 0.00</th>
                                <th colspan="3"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        <div id="studentsTablePagination" class="pagination mt-10"></div>
    </div>
</div>

@directcan('invoice.assign_students')
    <div id="assignStudentsModal" tabindex="-1" aria-hidden="true" class="so-modal hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-4xl max-h-full">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow-sm">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Assign Students to Invoice
                        <div class="text-muted-foreground text-sm font-normal">{{$invoice->title}} - Unit Amount: {{strtoupper($invoice->currency)}} {{number_format($invoice->total_amount, 2)}}</div>
                    </h3>
                    <button type="button" class="closeAssignStudentsModal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                        <i data-lucide="X" class="w-5 h-5"></i>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <!-- Modal body -->
                <form id="assignStudentsForm" class="p-4 md:p-5" method="POST" action="#">
                    @csrf
                    <div class="grid grid-cols-5 gap-3">
                        <select id="modalClassesSelect" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:border-blue-600 block w-full p-2.5">
                            <option value="">All Classes</option>
                            @foreach($classes as $t)
                            <option value="{{ $t->id }}">{{ ucfirst($t->name) }}</option>
                            @endforeach
                        </select>
                        <select id="modalSectionsSelect" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:border-blue-600 block w-full p-2.5">
                            <option value="">All Sections</option>

                        </select>
                        <select id="modalSessionsSelect" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:border-blue-600 block w-full p-2.5">
                            <option value="">All Sessions</option>
                            @foreach($sessions as $t)
                            <option value="{{ $t->id }}"  @selected(session('current_session_id') == $t->id)>{{ ucfirst($t->name) }}</option>
                            @endforeach
                        </select>
                        <div class="col-span-2">
                            <input id="modalSearchTable" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" placeholder="Search students..." value="">
                        </div>
                    </div>
                    <div class="bg-blue-50 p-3 rounded-lg mt-4">
                        <div class="grid grid-cols-3 gap-4 text-xs">
                            <div>
                                <p class="text-gray-600 mb-1">Selected Students</p>
                                <p class="text-lg selected">0</p>
                            </div>
                            <div>
                                <p class="text-gray-600 mb-1">Unit Amount</p>
                                <p class="text-lg">{{strtoupper($invoice->currency)}} {{number_format($invoice->total_amount, 2)}}</p>
                                <input type="hidden" id="unitAmountModal" name="unit_amount_modal" value="{{$invoice->total_amount}}">
                            </div>
                            <div>
                                <p class="text-gray-600 mb-1">Total Due</p>
                                <p class="text-lg">{{strtoupper($invoice->currency)}} <span class="total-due">0.00</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="table-holder">
                            <div class="overflow-x-auto">
                                <div class="relative w-full overflow-x-auto">
                                    <table id="modalStudentsTable">
                                        <thead>
                                            <tr>
                                                <th class="no-sort checkbox-th">
                                                    <input type="checkbox" name="check_all" class="check-all w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded-[4px] focus:ring-0 disabled:pointer-events-none disabled:opacity-50">
                                                </th>
                                                <th>Student</th>
                                                <th>ADM No.</th>
                                                <th>Class</th>
                                                <th>Section</th>
                                                <th class="no-sort">Session</th>
                                                <th>Gender</th>
                                                <th class="no-sort">Amount Override</th>
                                            </tr>
                                        </thead>
                                        <tbody id="modalStudentsTbody">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div id="modalStudentsTablePagination" class="pagination mt-4"></div>
                    </div>

                    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end mt-4">

                        <button type="button" class="closeAssignStudentsModal block items-center border bg-background text-foreground hover:bg-accent hover:text-accent-foreground focus:ring-4 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                            Cancel
                        </button>

                        <button type="submit" class="submit-btn text-white block items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center disabled:pointer-events-none disabled:opacity-50" disabled>
                            Assign to <span class="selected">0</span> Students
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@enddirectcan

<!-- details drawer component -->
<div id="detailsDrawer" class="so-drawer fixed top-0 right-0 z-40 h-screen p-4 overflow-y-auto transition-transform translate-x-full bg-white sm:max-w-md w-[400px] sm:w-[540px]" tabindex="-1" aria-labelledby="drawer-right-label">
    <div class="flex items-start justify-between pb-4 border-b rounded-t border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">
            Invoice Details
            <div class="text-muted-foreground text-xs font-normal">View student invoice information and payment history</div>
        </h3>
        <button type="button" class="closeDetailsDrawer text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
            <i data-lucide="X" class="w-5 h-5"></i>
            <span class="sr-only">Close drawer</span>
        </button>
    </div>
    <div class="space-y-6 py-6 sh-detailsDrawer">

    </div>
</div>

@endsection
@section('JS')
<!-- Jquery CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<!-- Datatable JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.21/js/jquery.dataTables.min.js" integrity="sha512-BkpSL20WETFylMrcirBahHfSnY++H2O1W+UnEEO4yNIl+jI2+zowyoGJpbtk6bx97fBXf++WJHSSK2MV4ghPcg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<!-- DataTables Buttons -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(function() {
        $('.select2').select2();

        // Selection persistence store: { [studentId]: { amount: number } }
        let selectedStudentsStore = {};

        let studentsTable = $('#studentsTable').DataTable({
            buttons: [
                {
                    extend: 'csvHtml5',
                    title: 'students_export',
                    footer: true,
                    exportOptions: {
                        footer: true,
                        columns: ':visible:not(:last-child)',
                        format: {
                            body: function (data, row, column, node) {
                                const temp = document.createElement('div');
                                temp.innerHTML = data;

                                // Select only *leaf* div/span/p elements (ignore wrappers)
                                const elements = Array.from(temp.querySelectorAll('div, span, p'))
                                    .filter(el => !el.querySelector('div, span, p')); // no nested tags

                                // Join their text with newlines
                                let text = elements
                                    .map(el => el.textContent.trim())
                                    .filter(Boolean)
                                    .join('\n');

                                // If nothing matched, fallback to full text
                                if (!text) text = temp.textContent.trim();

                                // Normalize whitespace
                                return text.replace(/\s+\n/g, '\n').replace(/\n\s+/g, '\n').trim();
                            }
                        }
                    }
                }
            ],
            order: [
                [1, 'desc']
            ],

            columnDefs: [{
                    targets: 'no-sort'
                    , orderable: false
                },

            ]
            , dom: 'tp'
            , drawCallback: function() {
                // Re-initialize Flowbite dropdowns after pagination / search / ordering
                initFlowbite();

                const api = this.api();
                const pageInfo = api.page.info();

                // Move pagination controls to custom container
                $('#studentsTable_paginate')
                    .detach()
                    .appendTo('#studentsTablePagination');

                // Hide pagination container if no records to show
                if (pageInfo.recordsDisplay === 0) {
                    $('#studentsTablePagination').hide();
                } else {
                    $('#studentsTablePagination').show();
                }
                $('#studentsTableInfo').text(
                    `Showing ${pageInfo.end} of ${pageInfo.recordsDisplay} students`
                );

                // Totals for currently filtered rows (not only current page)
                const currencyCode = "{{ strtoupper($invoice->currency) }}";
                let totalAmount = 0;
                let totalPaid = 0;
                let totalBalance = 0; // net = overpaid - remaining

                function fmt2(n) {
                    const num = Number(n || 0);
                    return num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                }

                api.rows({ search: 'applied' }).nodes().each(function (node) {
                    const amt = parseFloat(node.dataset.totalAmount ?? '0') || 0;
                    const paid = parseFloat(node.dataset.totalPaid ?? '0') || 0;
                    const remaining = parseFloat(node.dataset.remainingAmount ?? '0') || 0;
                    const overpaid = parseFloat(node.dataset.overpaidAmount ?? '0') || 0;
                    const net = overpaid - remaining;

                    totalAmount += amt;
                    totalPaid += paid;
                    totalBalance += net;
                });

                $('#studentsTable tfoot .total-amount').text(`${currencyCode} ${fmt2(totalAmount)}`);
                $('#studentsTable tfoot .total-paid').text(`${currencyCode} ${fmt2(totalPaid)}`);

                const $bal = $('#studentsTable tfoot .total-balance');
                const absBal = fmt2(Math.abs(totalBalance));
                const sign = totalBalance > 0 ? '+' : (totalBalance < 0 ? '-' : '');
                $bal.text(`${sign}${currencyCode} ${absBal}`);
                $bal.removeClass('success danger');
                if (totalBalance > 0) {
                    $bal.addClass('success');
                } else if (totalBalance < 0) {
                    $bal.addClass('danger');
                }
            }
            , language: {
                paginate: {
                    previous: `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left-icon lucide-chevron-left"><path d="m15 18-6-6 6-6"/></svg>`
                    , next: `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right-icon lucide-chevron-right"><path d="m9 18 6-6-6-6"/></svg>`
                }
            , }
            , pageLength: 100
        , });

        $('#exportCSV').on('click', function (e) {
            e.preventDefault();
            studentsTable.button('.buttons-csv').trigger();
        });

        const activeFilters = {
            search: false
            , class: false
            , section: false
            , status: false
            , range: false
        , };

        function updateFilterCount(key, isActive) {

            if (activeFilters[key] !== isActive) {
                activeFilters[key] = isActive;
                let count = parseInt($('.count-filter').text()) || 0;

                count = isActive ? count + 1 : count - 1;
                $('.count-filter').text(count);

                if (count > 0) {
                    $('.count-filter').removeClass('hidden').addClass('inline-flex');
                    $('.clear-filter').removeClass('hidden').addClass('inline-flex');
                } else {
                    $('.count-filter').addClass('hidden').removeClass('inline-flex');
                    $('.clear-filter').addClass('hidden').removeClass('inline-flex');
                }
            }
        }

        function toggleClearBtn() {
            $('.clear-filter').removeClass('hidden').addClass('inline-flex');
        }


        let searchTimeout;
        $(document).on('input', '#searchStudentsTable', function(e) {
            e.preventDefault();
            clearTimeout(searchTimeout);

            const query = this.value.trim();

            updateFilterCount('search', query !== '');
            searchTimeout = setTimeout(() => {
                studentsTable.search(query).draw();
            }, 250);
        });

        // 🎯 Status filter
        $('#statusSelect').on('change', function() {
            let val = this.value.trim();
            let search = val ? `^${val}$` : '';
            if (val === 'unpaid') {
                // match either "unpaid" or "overdue"
                search = '^(unpaid|overdue)$';
            }
            studentsTable.column(7)
            // .search(val ? `^${val}$` : '', true, false)
            .search(search, true, false)
            .draw();
            updateFilterCount('status', val !== '');
            toggleClearBtn();
        });

        function escapeRegex(str) {
            return (str || '').replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        }

        function applyClassSectionFilter() {
            const classId = ($('#classesSelect').val() || '').trim();
            const className = ($('#classesSelect option:selected').text() || '').trim();
            const sectionVal = ($('#sectionsSelect').val() || '').trim();

            // Class + section both live in column(2) text: "Class (Section)"
            if (!classId && !sectionVal) {
                studentsTable.column(2).search('', false, false);
                studentsTable.draw();
                return;
            }

            if (classId && sectionVal) {
                const pattern = `${escapeRegex(className)}[\\s\\S]*\\(${escapeRegex(sectionVal)}\\)`;
                studentsTable.column(2).search(pattern, true, false).draw();
                return;
            }

            if (classId) {
                studentsTable.column(2).search(className, false, false).draw();
                return;
            }

            // section only
            const sectionPattern = `\\(${escapeRegex(sectionVal)}\\)`;
            studentsTable.column(2).search(sectionPattern, true, false).draw();
        }

        // 🎯 Class filter
        $('#classesSelect').on('change', function() {
            const classId = (this.value || '').trim();

            // reset & load sections for selected class
            $('#sectionsSelect').prop('disabled', true).html('<option value="">All Sections</option>').val('');
            updateFilterCount('section', false);

            if (classId) {
                const url = "{{ route('get.sections.by.class', ['schoolClass' => 0]) }}".replace(/0$/, classId);
                $.get(url)
                    .done(function (sections) {
                        const $sec = $('#sectionsSelect');
                        $sec.html('<option value="">All Sections</option>');
                        (sections || []).forEach(function (s) {
                            const name = (s && s.name) ? String(s.name) : '';
                            if (name) $sec.append(`<option value="${name}">${name}</option>`);
                        });
                        $sec.prop('disabled', false);
                    })
                    .fail(function () {
                        // keep disabled if error
                        $('#sectionsSelect').prop('disabled', true);
                    });
            }

            applyClassSectionFilter();
            updateFilterCount('class', classId !== '');
            toggleClearBtn();
        });

        // 🎯 Section filter
        $('#sectionsSelect').on('change', function() {
            const sectionVal = (this.value || '').trim();
            applyClassSectionFilter();
            updateFilterCount('section', sectionVal !== '');
            toggleClearBtn();
        });

        function parseNumberOrNull(v) {
            if (v === undefined || v === null) return null;
            const s = String(v).trim();
            if (s === '') return null;
            const n = parseFloat(s);
            return isNaN(n) ? null : n;
        }

        const rangeDatasetKeyMap = {
            total_amount: 'totalAmount',
            total_paid: 'totalPaid',
            remaining_amount: 'remainingAmount',
            overpaid_amount: 'overpaidAmount',
        };

        // Numeric range filter (client-side, uses <tr data-*>)
        $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
            if (!settings || !settings.nTable || settings.nTable.id !== 'studentsTable') return true;

            const colKey = ($('#rangeColumnSelect').val() || '').trim();
            const minVal = parseNumberOrNull($('#rangeMin').val());
            const maxVal = parseNumberOrNull($('#rangeMax').val());

            if (!colKey || (minVal === null && maxVal === null)) return true;

            const datasetKey = rangeDatasetKeyMap[colKey];
            if (!datasetKey) return true;

            const node = settings.aoData?.[dataIndex]?.nTr;
            if (!node || !node.dataset) return true;

            const raw = node.dataset[datasetKey];
            const num = parseFloat(raw ?? '0');
            if (isNaN(num)) return false;

            if (minVal !== null && num < minVal) return false;
            if (maxVal !== null && num > maxVal) return false;
            return true;
        });

        function applyRangeFilter() {
            const colKey = ($('#rangeColumnSelect').val() || '').trim();
            const minVal = parseNumberOrNull($('#rangeMin').val());
            const maxVal = parseNumberOrNull($('#rangeMax').val());

            const active = !!(colKey && (minVal !== null || maxVal !== null));
            updateFilterCount('range', active);
            studentsTable.draw();
            if (active) toggleClearBtn();
        }

        $('#rangeColumnSelect').on('change', function () {
            applyRangeFilter();
        });

        let rangeTimeout;
        $('#rangeMin, #rangeMax').on('input', function () {
            clearTimeout(rangeTimeout);
            rangeTimeout = setTimeout(() => applyRangeFilter(), 250);
        });


        $(document).on('click', '.clear-filter', function(e) {
            e.preventDefault();

            // reset inputs
            $('#searchStudentsTable').val('');
            $('#classesSelect').val('');
            $('#sectionsSelect').val('');
            $('#statusSelect').val('');
            $('#rangeColumnSelect').val('');
            $('#rangeMin').val('');
            $('#rangeMax').val('');

            // reset DataTable
            studentsTable.search('').columns().search('').draw();

            // redraw
            studentsTable.draw();
            $('.count-filter').text(0);
            $('.count-filter').addClass('hidden').removeClass('inline-flex');
            $('.clear-filter').addClass('hidden').removeClass('inline-flex');
            Object.keys(activeFilters).forEach(key => {
                activeFilters[key] = false;
            });
        });


        @directcan('invoice.assign_students')
            const assignStudentsModalEl = document.getElementById('assignStudentsModal');
            const options = {
                placement: 'center'
                , backdrop: 'dynamic'
                , closable: false
            , };
            const assignStudentsModal = new Modal(assignStudentsModalEl, options);
        @enddirectcan

        const bulkPrintModalEl = document.getElementById('bulkPrintModal');
        const bulkPrintModal = new Modal(bulkPrintModalEl, { placement: 'center', backdrop: 'dynamic', closable: false });
        $(document).on('click', '#openBulkPrintModal', function (e) {
            e.preventDefault();
            bulkPrintModal.show();
        });
        $(document).on('click', '.closeBulkPrintModal', function (e) {
            e.preventDefault();
            bulkPrintModal.hide();
        });

        $(document).on('submit', '#bulkPrintForm', function (e) {
            e.preventDefault();

            const $form = $(this);
            const $btn = $form.find('button[type="submit"]');
            const $msg = $('#bulkPrintStartedMsg');

            $msg.addClass('hidden');

            $btn.prop('disabled', true).text('Starting…');

            $.ajax({
                url: $form.attr('action'),
                method: 'POST',
                data: $form.serialize(),
                headers: { 'Accept': 'application/json' },
                success: function (resp) {
                    $btn.prop('disabled', false).text('Start Export');
                    $msg.removeClass('hidden');
                },
                error: function (xhr) {
                    $btn.prop('disabled', false).text('Start Export');
                    const msg = (xhr.responseJSON && (xhr.responseJSON.message || xhr.responseJSON.error)) || 'Failed to start export.';
                    alert(msg);
                }
            });
        });

        const invoiceDetailDrawerEl = document.getElementById('detailsDrawer');
        const drawerOptions = {
            placement: 'right'
            , backdrop: 'dynamic'
            , bodyScrolling: 'true'
        }

        const invoiceDetailDrawer = new Drawer(invoiceDetailDrawerEl, drawerOptions);

        $(document).on('click', '.view-link', function (e) {
            e.preventDefault();

            const invoiceStudentId = $(this).data('invoice-student-id');

            // Show loading state
            $('#detailsDrawer .space-y-6').html('<div class="flex items-center justify-center py-8"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div></div>');
            invoiceDetailDrawer.show();

            const studentDetailsBaseUrl = "{{ route('invoices.student.details', ['invoiceStudent' => 0]) }}";
            $.ajax({
                url: studentDetailsBaseUrl.replace(/0$/, invoiceStudentId),
                method: 'GET',
                success: function (response) {
                    // Populate the drawer with the response data
                    const sessionsHtml = response.student.sessions.map(session =>
                        `<span>${session.class_name || 'N/A'} (${session.section_name || 'N/A'})</span>`
                    ).join(' • ');

                    const sessionsBadgesHtml = response.student.sessions.map(session =>
                        `<span class="simple-badge info">${session.session_name || 'N/A'}</span>`
                    ).join(' ');

                    // Compute balance display using simple if/else
                    const remainingVal = parseFloat(response.payment?.remaining ?? 0);
                    const overpaidVal = parseFloat(response.payment?.overpaid ?? 0);
                    const cur = (response.invoice.currency || 'USD').toUpperCase();
                    let balanceText = `${cur} 0.00`;
                    let balanceCls = 'text-gray-500';
                    if (overpaidVal > 0) {
                        balanceText = `+ ${cur} ${overpaidVal.toFixed(2)}`;
                        balanceCls = 'text-green-600';
                    } else if (remainingVal > 0) {
                        balanceText = `- ${cur} ${remainingVal.toFixed(2)}`;
                        balanceCls = 'text-red-600';
                    }

                    let email_btn = '';
                    @directcan('invoice.email_parents')
                        email_btn = `<button data-slot="button" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-9 px-3 py-2 w-full text-xs">
                                        <i data-lucide="send" class="w-4 h-4 mr-2"></i>
                                        Resend Email to Parent
                                    </button>`;
                    @enddirectcan

                    $('#detailsDrawer .sh-detailsDrawer').html(`
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-xs text-gray-600 mb-1">Student</p>
                            <p class="font-medium mb-1">${response.student.name}</p>
                            <div class="flex gap-2 text-xs text-gray-600">
                                <span>${response.student.admission_no}</span>
                                <span>•</span>
                                <span>${sessionsHtml}</span>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <p class="text-xs font-medium">Student Sessions</p>
                            <div class="flex flex-wrap gap-2">
                                ${sessionsBadgesHtml}
                            </div>
                        </div>
                        <div class="space-y-3">
                            <p class="text-xs font-medium">Payment Code</p>
                            <div class="bg-gray-50 rounded-lg p-3">
                                <p class="font-mono text-sm">${response.code}</p>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <p class="text-xs font-medium">Invoice Summary</p>
                            <div class="grid grid-cols-2 gap-3">
                                <div class="bg-white border rounded-lg p-3">
                                    <p class="text-xs text-gray-600 mb-1">Amount Due</p>
                                    <p class="text-lg">${response.invoice.currency.toUpperCase()} ${parseFloat(response.payment.total_amount).toFixed(2)}</p>
                                </div>
                                <div class="bg-white border rounded-lg p-3">
                                    <p class="text-xs text-gray-600 mb-1">Amount Paid</p>
                                    <p class="text-lg text-green-600">${response.invoice.currency.toUpperCase()} ${parseFloat(response.payment.total_paid).toFixed(2)}</p>
                                </div>
                                <div class="bg-white border rounded-lg p-3">
                                    <p class="text-xs text-gray-600 mb-1">Balance</p>
                                    <p class="text-lg ${balanceCls}">${balanceText}</p>
                                </div>
                                <div class="bg-white border rounded-lg p-3">
                                    <p class="text-xs text-gray-600 mb-1">Due Date</p>
                                    <p class="text-lg">${response.invoice.due_date}</p>
                                </div>
                            </div>
                            <div class="bg-white border rounded-lg p-3">
                                <p class="status-badge ${response.payment.status_class}">${response.payment.status}</p>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <p class="text-xs font-medium">Payment Timeline</p>
                            <div id="paymentTimeline" class="space-y-3"></div>
                        </div>
                    </div>
                        <div class="space-y-2">
                            ${email_btn}
                            <button data-slot="button" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-9 px-3 py-2 w-full text-xs">
                                <i data-lucide="file-down" class="w-4 h-4 mr-2"></i>
                                Download Invoice PDF
                            </button>
                        </div>
                    `);
                    // Render dynamic payment timeline
                    const $timeline = $('#paymentTimeline');
                    const items = Array.isArray(response.timeline) ? response.timeline : [];
                    if (items.length === 0) {
                        $timeline.html('<p class="text-xs text-gray-500">No payments yet.</p>');
                    } else {
                        let html = '';
                        items.forEach(function(item){
                            const amt = `${response.invoice.currency.toUpperCase()} ${(item.amount || 0)}`;
                            const method = item.method ? ` - ${item.method}` : '';
                            const date = item.date || '';
                            const ref = item.reference ? `<span>•</span><span>${item.reference}</span>` : '';
                            // FX display: if from/to exist and differ, show conversion line
                            const fxFrom = (item.fx_from_code || '').toString().toUpperCase();
                            const fxTo = (item.fx_to_code || '').toString().toUpperCase();
                            const showFx = fxFrom && fxTo && fxFrom !== fxTo;
                            const originalAmt = (item.original_amount || 0);
                            const fxRate = item.fx_rate ? (item.fx_rate) : null;
                            const fxUsedDate = item.fx_used_date || '';
                            const fxLine = showFx
                                ? `<p class="text-[11px] text-red-600">Converted ${fxFrom} ${originalAmt}${fxRate ? ' * ' + fxRate : ''}${fxUsedDate ? ' on ' + fxUsedDate : ''} → ${fxTo} ${(item.amount || 0)}</p>`
                                : '';
                            html += `
                                <div class="flex items-start gap-3 pb-3 border-b">
                                  <div class="bg-green-100 p-2 rounded-full mt-1">
                                    <i data-lucide="circle-check" class="w-4 h-4 text-green-600"></i>
                                  </div>
                                  <div class="flex-1">
                                    <p class="text-xs font-medium mb-1">Payment Received</p>
                                    <p class="text-xs text-gray-600 mb-1">${amt}${method}</p>
                                    ${fxLine}
                                    <div class="flex gap-2 text-xs text-gray-500">
                                      <span>${date}</span>
                                      ${ref}
                                    </div>
                                  </div>
                                </div>`;
                        });
                        $timeline.html(html);
                    }
                    lucide.createIcons({ icons: lucide.icons });
                },
                error: function (xhr, status, error) {
                    $('#detailsDrawer .space-y-6').html(`
                        <div class="flex items-center justify-center py-8">
                            <div class="text-center">
                                <p class="text-red-600 mb-2">Error loading student details</p>
                                <p class="text-sm text-gray-500">${xhr.responseJSON?.message || 'Please try again'}</p>
                            </div>
                        </div>
                    `);
                }
            });
        });
        $(document).on('click', '.closeDetailsDrawer' , function (e) {
            e.preventDefault();

            if (document.activeElement) {
                document.activeElement.blur();
            }

            invoiceDetailDrawer.hide();

        });




        $(document).on('click', '#openAssignStudentsModal', function(e) {
            e.preventDefault();
            assignStudentsModal.show();
            selectedStudentsStore = {};
            if ($.fn.DataTable && $.fn.DataTable.isDataTable('#modalStudentsTable')) {
                $('#modalStudentsTable').DataTable().ajax.reload();
            } else {
                initModalDataTable();
            }
        });

        $(document).on('click', '.closeAssignStudentsModal', function(e) {
            e.preventDefault();

            if (document.activeElement) {
                document.activeElement.blur();
            }

            assignStudentsModal.hide();
        });



        function initModalDataTable(){
            $('#modalStudentsTable').DataTable({
                processing: true,
                serverSide: true,
                searching: true,
                order: [[1, 'asc']],
                columnDefs: [
                    {
                        targets: 'no-sort',
                        orderable: false
                    },
                ],
                ajax: {
                    url: `{{ route('invoices.available.students.dt', ['invoice' => $invoice->id]) }}`,
                    data: function(d){
                        d.class_id = $('#modalClassesSelect').val();
                        d.section_id = $('#modalSectionsSelect').val();
                        d.session_id = $('#modalSessionsSelect').val();
                    }
                },
                columns: [
                    { data: 'id', orderable: false, searchable: false, render: function(id){
                            const checked = selectedStudentsStore[id] ? 'checked' : '';
                            return `<input type="checkbox" data-id="${id}" class="check-single w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded-[4px] focus:ring-0" ${checked}>`;
                        }},
                    { data: 'name' },
                    { data: 'admission_no', defaultContent: '' },
                    { data: 'classes', orderable: false, render: function(arr){
                            return `<div class="flex gap-1 items-stretch flex-col">${(arr||[]).map(c=>`<div>${c}</div>`).join('')}</div>`;
                        }},
                    { data: 'sections', orderable: false, render: function(arr){
                            return `<div class="flex gap-1 items-stretch flex-col">${(arr||[]).map(c=>`<div>${c}</div>`).join('')}</div>`;
                        }},
                    { data: 'sessions', orderable: false, render: function(arr){
                            return `<div class="flex gap-1 items-stretch flex-col">${(arr||[]).map(s=>`<div class="simple-badge info">${s}</div>`).join('')}</div>`;
                        }},
                    {
                        data: 'gender', orderable:true, searchable:false
                    },
                    { data: 'id', orderable: false, searchable: false, render: function(id){
                            const val = selectedStudentsStore[id]?.amount ?? '';
                            const hidden = selectedStudentsStore[id] ? '' : 'hidden';
                            return `<input data-override-for="${id}" class="${hidden} override-field" placeholder="100.00" value="${val}">`;
                        }},
                ],
                dom: 'tp',
                pageLength: 100,
                language: {
                    paginate: {
                        previous: `<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\" class=\"lucide lucide-chevron-left-icon lucide-chevron-left\"><path d=\"m15 18-6-6 6-6\"/></svg>`,
                        next: `<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\" class=\"lucide lucide-chevron-right-icon lucide-chevron-right\"><path d=\"m9 18 6-6-6-6\"/></svg>`
                    }
                },
                drawCallback: function(){
                    const api = this.api();
                    const pageInfo = api.page.info();
                    $('#modalStudentsTable_paginate')
                        .detach()
                        .appendTo('#modalStudentsTablePagination');
                    lucide.createIcons({ icons: lucide.icons });
                    updateSelectionSummary();
                    // Update header check-all to reflect current page selection only
                    const $pageRows = $(api.rows({ page: 'current' }).nodes());
                    const totalSingles = $pageRows.find('.check-single').length;
                    const checkedSingles = $pageRows.find('.check-single:checked').length;
                    $('#assignStudentsModal .check-all').prop('checked', totalSingles > 0 && checkedSingles === totalSingles);
                }
            });
        }

        function updateSelectionSummary() {
            const unitVal = parseFloat($('#unitAmountModal').val()) || 0;
            const selectedCount = Object.keys(selectedStudentsStore).length;
            let total = 0;
            Object.values(selectedStudentsStore).forEach(v => {
                const amount = v.amount !== undefined && v.amount !== '' ? parseFloat(v.amount) : unitVal;
                total += isNaN(amount) ? 0 : amount;
            });
            $('.so-modal .selected').text(selectedCount);
            $('.so-modal .total-due').text(total.toFixed(2));
            $('.so-modal .submit-btn').prop('disabled', selectedCount === 0);
        }


        $(document).on('input', '#modalSearchTable', function (e) {
            e.preventDefault();
            clearTimeout(searchTimeout);

            const query = this.value.trim();

            searchTimeout = setTimeout(() => {
                if ($.fn.DataTable && $.fn.DataTable.isDataTable('#modalStudentsTable')) {
                    $('#modalStudentsTable').DataTable().search(query).draw();
                }
            }, 250);
        });

        // 🎯 Modal Class filter
        $('#modalClassesSelect').on('change', function() {
            if ($.fn.DataTable && $.fn.DataTable.isDataTable('#modalStudentsTable')) {
                $('#modalStudentsTable').DataTable().ajax.reload();
            }
        });

        // 🎯 Modal Section filter
        $('#modalSectionsSelect').on('change', function() {
            if ($.fn.DataTable && $.fn.DataTable.isDataTable('#modalStudentsTable')) {
                $('#modalStudentsTable').DataTable().ajax.reload();
            }
        });

        // 🎯 Modal Session filter
        $('#modalSessionsSelect').on('change', function() {
            if ($.fn.DataTable && $.fn.DataTable.isDataTable('#modalStudentsTable')) {
                $('#modalStudentsTable').DataTable().ajax.reload();
            }
        });


        // Selection handlers
        $(document).on('change', '#assignStudentsModal .check-all', function () {
            const isChecked = this.checked;
            $('#modalStudentsTbody .check-single').each(function(){
                const id = parseInt($(this).data('id'));
                $(this).prop('checked', isChecked);
                const $override = $(`[data-override-for="${id}"]`);
                if (isChecked) {
                    if (!selectedStudentsStore[id]) selectedStudentsStore[id] = { amount: $override.val() };
                    $override.removeClass('hidden');
                } else {
                    delete selectedStudentsStore[id];
                    $override.addClass('hidden');
                }
            });
            updateSelectionSummary();
        });

        $(document).on('change', '#modalStudentsTbody .check-single', function(){
            const id = parseInt($(this).data('id'));
            const $override = $(`[data-override-for="${id}"]`);

            if (this.checked) {
                if (!selectedStudentsStore[id]) {
                    selectedStudentsStore[id] = { amount: $override.val() };
                }
                $override.removeClass('hidden');
            } else {
                delete selectedStudentsStore[id];
                $override.addClass('hidden');
            }
            updateSelectionSummary();
            if ($.fn.DataTable && $.fn.DataTable.isDataTable('#modalStudentsTable')) {
                const dt = $('#modalStudentsTable').DataTable();
                const $pageRows = $(dt.rows({ page: 'current' }).nodes());
                const totalSingles = $pageRows.find('.check-single').length;
                const checkedSingles = $pageRows.find('.check-single:checked').length;
                $('#assignStudentsModal .check-all').prop('checked', totalSingles > 0 && checkedSingles === totalSingles);
            }
        });

        $(document).on('input', '#modalStudentsTbody .override-field', function(){
            const id = parseInt($(this).data('override-for'));
            if (!selectedStudentsStore[id]) selectedStudentsStore[id] = {};
            selectedStudentsStore[id].amount = $(this).val();
            updateSelectionSummary();
        });

        // Submit assign
        $(document).on('submit', '#assignStudentsForm', function(e){
            e.preventDefault();
            const studentIds = Object.keys(selectedStudentsStore).map(id => parseInt(id));
            const overrides = {};
            Object.entries(selectedStudentsStore).forEach(([id, v]) => {
                if (v.amount !== undefined && v.amount !== '') {
                    overrides[id] = v.amount;
                }
            });
            $.ajax({
                url: `{{ route('invoices.assign.students', ['invoice' => $invoice->id]) }}`,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    student_ids: studentIds,
                    overrides: overrides
                },
                success: function(){
                    showToast('success', 'Students assigned successfully');
                    assignStudentsModal.hide();
                    window.location.reload();
                },
                error: function(xhr){
                    showToast('error', xhr.responseJSON?.message || 'Failed to assign students');
                }
            });
        });

        // Filter sections by selected class in modal
        $(document).on('change', '#modalClassesSelect', function () {
            const classId = $(this).val();
            const $sectionSelect = $('#modalSectionsSelect');

            $sectionSelect.html('<option value="">All Sections</option>');

            if (classId) {
                const getSectionsBaseUrl = "{{ route('get.sections.by.class', ['schoolClass' => 0]) }}";
                $.ajax({
                    url: getSectionsBaseUrl.replace(/0$/, classId),
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        $.each(data, function (index, section) {
                            $sectionSelect.append(
                                $('<option>', {
                                    value: section.id,
                                    text: section.name
                                })
                            );
                        });
                    },
                    error: function (xhr, status, error) {
                        showToast('error', 'Error loading sections: updated');
                    }
                });
            }
        });

        const deleteModalEl = document.getElementById('deleteInvoiceModal');
        if (!deleteModalEl) return;

        const deleteModal = new Modal(deleteModalEl, { placement: 'center', backdrop: 'dynamic', closable: false });

        $(document).on('click', '#openDeleteInvoiceModal', function (e) {
            e.preventDefault();
            const assigned = parseInt($(this).data('assigned') || 0);
            const hasPayments = parseInt($(this).data('has-payments') || 0) === 1;
            const privileged = parseInt($(this).data('privileged') || 0) === 1;

            if (hasPayments && !privileged) {
                showToast('error', 'Deletion is not allowed. Payments already exist for this invoice.');
                return;
            }

            const $msg = $('#deleteInvoiceMessage');
            const $pwdHolder = $('#deleteInvoicePasswordHolder');
            const $pwd = $('#delete_password');

            const requirePassword = assigned > 0;
            if (hasPayments && privileged) {
                $msg.text('Payments exist for this invoice. Admin can delete it, but password confirmation is required.');
                $pwdHolder.removeClass('hidden');
                $pwd.prop('required', true).val('');
            } else if (requirePassword) {
                $msg.text('This invoice has students assigned to it. Are you sure you want to delete it? Password confirmation is required.');
                $pwdHolder.removeClass('hidden');
                $pwd.prop('required', true).val('');
            } else {
                $msg.text('Are you sure you want to delete this invoice?');
                $pwdHolder.addClass('hidden');
                $pwd.prop('required', false).val('');
            }

            deleteModal.show();
            lucide.createIcons({ icons: lucide.icons });
        });

        $(document).on('click', '.closeDeleteInvoiceModal', function (e) {
            e.preventDefault();
            $('#delete_password').val('').prop('required', false);
            $('#deleteInvoicePasswordHolder').addClass('hidden');
            deleteModal.hide();
        });

        const editModalEl = document.getElementById('editInvoiceModal');
        if (!editModalEl) return;

        const editModal = new Modal(editModalEl, { placement: 'center', backdrop: 'dynamic', closable: false });

        $(document).on('click', '#openEditInvoiceModal', function (e) {
            e.preventDefault();
            editModal.show();
            lucide.createIcons({ icons: lucide.icons });
        });

        $(document).on('click', '.closeEditInvoiceModal', function (e) {
            e.preventDefault();
            editModal.hide();
        });



        $('#editInvoiceModal #edit_accountants').on('select2:select', function (e) {
            let selectedValue = e.params.data.id;
            let selectedOptions = $(this).val() || [];

            // If user selects "all"
            if (selectedValue === 'all') {
                // Clear all and keep only "all"
                $(this).val(['all']).trigger('change');
                return;
            }

            // If "all" is already selected and user selects another option
            if (selectedOptions.includes('all') && selectedValue !== 'all') {
                // Remove "all" from selection
                let filtered = selectedOptions.filter(v => v !== 'all');
                $(this).val(filtered).trigger('change');
            }
        });

        // ALSO handle deselecting
        $('#editInvoiceModal #edit_accountants').on('select2:unselect', function (e) {
            let unselectedValue = e.params.data.id;

            // If user unselects ALL, allow normal options
            if (unselectedValue === 'all') {
                $(this).val([]).trigger('change');
            }
        });

    });
</script>
@endsection

