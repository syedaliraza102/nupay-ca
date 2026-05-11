@extends('dashboard.layouts.default')
@section('title', 'Student Profile')
@section('page_heading', 'Student Profile')
@section('content')

<div class="flex flex-wrap gap-4 items-center justify-end md:justify-between">
    <div class="flex flex-wrap items-center gap-4">
        <a href="{{route('students.index')}}" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] hover:bg-accent hover:text-accent-foreground h-9 px-4 py-3">
            <i data-lucide="arrow-left" class="w-4 h-4 mr-2"></i>
            Back to Students
        </a>
        <div>
            <h1 class="font-semibold text-gray-900 flex items-center gap-2">
                <i data-lucide="building" class="w-5 h-5"></i>
                Student Profile
            </h1>
            <p class="text-sm text-gray-500 mt-1">Detailed Student's information and invoice management</p>
        </div>
    </div>
    {{-- <div class="flex flex-wrap gap-2">
        <button class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-9 px-4 py-2">
            <i data-lucide="refresh-cw" class="w-4 h-4 mr-2"></i>
            Refresh
        </button>
    </div> --}}
</div>

<div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border shadow-black/5 ">
    <div class="p-6">
        <div class="mb-4 grid auto-rows-min grid-rows-[auto_auto] items-start gap-1.5">
            <h4 class="font-semibold text-gray-900">Student Information</h4>
        </div>
        <div class="">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Name</p>
                    <p class="text-sm">{{ trim(($student->first_name ?? '').' '.($student->last_name ?? '')) ?: 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Admission No</p>
                    <p class="text-sm">{{ $student->admission_no ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Class</p>
                    <p class="text-sm">
                        @php $sessions = $student->studentSession; @endphp
                        @if(($sessions ?? collect())->count() > 0)
                        {{ $sessions->map(fn($s) => trim((optional($s->schoolClass)->name ?? 'N/A').' ('.(optional($s->schoolSection)->name ?? 'N/A').')'))->implode(', ') }}
                        @else
                        N/A
                        @endif
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Date of Birth</p>
                    <p class="text-sm">{{ optional($student->dob)->format('Y-m-d') ?? ($student->dob ?? 'N/A') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Gender</p>
                    <p class="text-sm">{{ ucfirst($student->gender ?? 'N/A') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Email</p>
                    <p class="text-sm">{{ $student->email ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border shadow-black/5">
        <div class="p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="p-2 rounded-lg bg-gray-100">
                        <i data-lucide="calendar" class="w-4 h-4 text-gray-600"></i>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-semibold text-gray-600">{{ $totalInvoices }}</div>
                <div class="text-sm text-gray-600 mt-1">Total Invoices</div>
            </div>
        </div>
    </div>
    <div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border shadow-black/5">
        <div class="p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="p-2 rounded-lg bg-green-100">
                        <i data-lucide="dollar-sign" class="w-4 h-4 text-green-600"></i>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-semibold text-green-600">{{$schoolDefaultCurrency}} {{ number_format($totalPayments, 2) }}</div>
                <div class="text-sm text-gray-600 mt-1">Total Payments</div>
            </div>
        </div>
    </div>
    <div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border shadow-black/5">
        <div class="p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="p-2 rounded-lg bg-red-100">
                        <i data-lucide="file-text" class="w-4 h-4 text-red-600"></i>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-semibold text-red-600">{{$schoolDefaultCurrency}} {{ number_format($outstandingBalance, 2) }}</div>
                <div class="text-sm text-gray-600 mt-1">Outstanding Balance</div>
            </div>
        </div>
    </div>

    <div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border shadow-black/5">
        <div class="p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="p-2 rounded-lg bg-blue-100">
                        <i data-lucide="wallet" class="w-4 h-4 text-blue-600"></i>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-semibold text-blue-600">{{$schoolDefaultCurrency}} {{ number_format($availableCredits, 2) }}</div>
                <div class="text-sm text-gray-600 mt-1">Available Credits</div>
            </div>
        </div>
    </div>
</div>




<div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border-0 shadow-black/5">
    <div class="p-6">
        <div class="flex flex-col gap-2 h-full">
            <div class="accordion-holder">
                <ul class="grid-cols-3" id="invoice-details-tab" data-tabs-toggle="#invoice-tab-content" data-tabs-active-classes="active" data-tabs-inactive-classes="accordion-btn" role="tablist">
                    <li class="accordion-li" role="presentation">
                        <button class="accordion-btn" id="invoices-tab" data-type="invoice" data-tabs-target="#invoices" type="button" role="tab" aria-controls="invoices" aria-selected="false">Invoices</button>
                    </li>
                    <li class="accordion-li" role="presentation">
                        <button class="accordion-btn" id="paymentHistory-tab" data-type="paymentHistory" data-tabs-target="#paymentHistory" type="button" role="tab" aria-controls="paymentHistory" aria-selected="false">Payment History</button>
                    </li>
                    <li class="accordion-li" role="presentation">
                        <button class="accordion-btn" id="credit-tab" data-type="credit" data-tabs-target="#credit" type="button" role="tab" aria-controls="credit" aria-selected="false">Credit Transactions</button>
                    </li>
                </ul>
            </div>
            <div id="invoice-tab-content">
                <div class="hidden accordion-content-holder" id="invoices" role="tabpanel" aria-labelledby="invoices-tab">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="font-semibold">Outstanding & Recent Invoices</h3>
                    </div>
                    <div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border-0 shadow-black/5 mb-6">
                        <div class="pb-6 p-4">
                            <div class="flex flex-wrap justify-start items-center gap-4">
                                <div class="flex-1 relative">
                                    <i data-lucide="search" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4"></i>
                                    <input id="searchInvoicesTable" type="search" class="placeholder:text-muted-foreground border-0 flex h-9 w-full min-w-[200px] rounded-md px-3 py-1 text-base bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 pl-10" placeholder="Search by amount, invoice no, desc..." value="">
                                </div>
                                <button class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-8 rounded-md gap-1.5 px-2.5 export-dt" data-target="#invoicesTable" data-format="csv">
                                    <i data-lucide="download" class="w-4 h-4 mr-2"></i>
                                    Export
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border-0 shadow-black/5 pb-5">
                        <div class="table-holder-secondary">
                            <div class="overflow-x-auto">
                                <div class="relative w-full overflow-x-auto">
                                    <table id="invoicesTable">
                                        <thead>
                                            <tr>
                                                <th>Invoice No</th>
                                                <th>Date</th>
                                                <th>Due Date</th>
                                                <th>Description</th>
                                                <th>Amount</th>
                                                <th>Paid</th>
                                                <th>Balance</th>
                                                <th>Status</th>
                                                <th class="no-sort">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div id="invoicesTablePagination" class="pagination mt-5"></div>
                    </div>
                </div>
                <div class="hidden payemt-history-content-holder" id="paymentHistory" role="tabpanel" aria-labelledby="paymentHistory-tab">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="font-semibold flex items-center gap-2">Recent Payment Transactions</h3>
                    </div>
                    <div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border-0 shadow-black/5 mb-6">
                        <div class="pb-6 p-4">
                            <div class="flex flex-wrap justify-start items-center gap-4">
                                <div class="flex-1 relative">
                                    <i data-lucide="search" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4"></i>
                                    <input id="searchPaymentHistoryTable" type="search" class="placeholder:text-muted-foreground border-0 flex h-9 w-full min-w-[200px] rounded-md px-3 py-1 text-base bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 pl-10" placeholder="Search by amount, reference, desc..." value="">
                                </div>

                                <button class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-8 rounded-md gap-1.5 px-2.5 export-dt" data-target="#paymentHistoryTable" data-format="csv">
                                    <i data-lucide="download" class="w-4 h-4 mr-2"></i>
                                    Export
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border-0 shadow-black/5 pb-5">
                        <div class="table-holder-secondary">
                            <div class="overflow-x-auto">
                                <div class="relative w-full overflow-x-auto">
                                    <table id="paymentHistoryTable">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Invoice No</th>
                                                <th>Description</th>
                                                <th>Method</th>
                                                <th>Amount</th>
                                                <th>Reference</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div id="paymentHistoryTablePagination" class="pagination mt-5"></div>
                    </div>
                </div>
                <div class="hidden credit-content-holder" id="credit" role="tabpanel" aria-labelledby="credit-tab">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="font-semibold flex items-center gap-2">Credit Transactions</h3>
                        <div class="text-sm inline-block bg-blue-50 text-blue-800 px-3 py-1 rounded-md mb-4">
                            Current Balance: <strong>${{number_format($student->balance , 2)}}</strong>
                        </div>
                    </div>
                    <div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border-0 shadow-black/5 mb-6">
                        <div class="pb-6 px-4 pt-0">
                            <div class="flex flex-wrap justify-start items-center gap-4">
                                <div class="flex-1 relative">
                                    <i data-lucide="search" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4"></i>
                                    <input id="searchCreditTable" type="search" class="placeholder:text-muted-foreground border-0 flex h-9 w-full min-w-[200px] rounded-md px-3 py-1 text-base bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 pl-10" placeholder="Search by amount, reference, desc..." value="">
                                </div>

                                {{-- <button class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-8 rounded-md gap-1.5 px-2.5">
                                    <i data-lucide="plus" class="w-4 h-4 mr-2"></i>
                                    Add Funds
                                </button> --}}
                                <button class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-8 rounded-md gap-1.5 px-2.5 export-dt" data-target="#creditTable" data-format="csv">
                                    <i data-lucide="download" class="w-4 h-4 mr-2"></i>
                                    Export
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border-0 shadow-black/5 pb-5">
                        <div class="table-holder-secondary">
                            <div class="overflow-x-auto">
                                <div class="relative w-full overflow-x-auto">
                                    <table id="creditTable">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Type</th>
                                                <th>Amount</th>
                                                <th>Description</th>
                                                <th>Reference</th>
                                                <th>Balance</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div id="creditTablePagination" class="pagination mt-5"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<div id="invoicesModal" tabindex="-1" aria-hidden="true" class="so-modal hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-lg shadow-sm">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                <h3 class="text-md font-semibold text-gray-900">
                    Invoice Details
                </h3>
                <button type="button" class="closeInvoicesModal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                    <i data-lucide="X" class="w-5 h-5"></i>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <div class="p-4 md:p-5">
                <div class="space-y-4 py-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-3">
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Invoice Number</p>
                                <p class="text-sm invModal-invoice-code">—</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Invoice Name</p>
                                <p class="text-sm invModal-invoice-name">—</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Term</p>
                                <p class="text-sm invModal-term">—</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Session</p>
                                <p class="text-sm invModal-session">—</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Issue Date</p>
                                <p class="text-sm invModal-issue-date">—</p>
                            </div>

                        </div>
                        <div class="space-y-3">
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Status</p>
                                <span class="status-badge invModal-status">—</span>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Student</p>
                                <p class="text-sm invModal-student-name">—</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Admission No</p>
                                <p class="text-sm invModal-student-adm">—</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Class/Section</p>
                                <p class="text-sm invModal-class-section">—</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Due Date</p>
                                <p class="text-sm invModal-due-date">—</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-amber-50 border-2 border-amber-400 rounded-lg p-4 sh-instruction-div">
                        <div class="flex gap-3">
                            <div class="flex-shrink-0">
                                <div class="bg-amber-500 text-white rounded-full p-1.5">
                                    <i data-lucide="triangle-alert" class="h-5 w-5"></i>
                                </div>
                            </div>
                            <div class="flex-1">
                                <h4 class="text-sm font-semibold text-amber-900 mb-2">⚠️ IMPORTANT PAYMENT INSTRUCTIONS</h4>
                                <p class="text-sm text-amber-800 leading-relaxed mb-2">When paying via bank transfer or ZIPIT, use this as your reference or payment details:</p>
                                <div class="bg-white border-2 border-amber-400 rounded px-3 py-2 mb-2">
                                    <p class="text-sm font-bold text-amber-900 text-center invModal-payment-reference">—</p>
                                </div>
                                <p class="text-sm text-amber-800 leading-relaxed"><span class="font-semibold">Do not change anything.</span> This will ensure your payment is correctly credited. Payments without the correct reference may be delayed.</p>
                            </div>
                        </div>
                    </div>
                    <div class="border-t pt-4">
                        <h3 class="text-sm mb-3">Invoice Items</h3>
                        <div class="bg-gray-50 p-4 rounded-lg space-y-2">
                            <div class="flex justify-between text-sm"><span class="text-gray-600">Description:</span><span class="invModal-description">—</span></div>
                            <div class="invModal-items space-y-1"></div>
                            <div class="flex justify-between text-sm"><span class="text-gray-600">Total Amount:</span><span class="invModal-amount-total">—</span></div>
                            <div class="flex justify-between text-sm"><span class="text-gray-600">Amount Paid:</span><span class="text-green-600 invModal-amount-paid">—</span></div>
                            <div class="flex justify-between text-sm pt-2 border-t border-gray-300"><span class="text-gray-600">Balance Due:</span><span class="text-red-600 invModal-amount-balance">—</span></div>
                        </div>
                    </div>
                    <div class="border-t pt-4">
                        <h3 class="text-sm mb-3">Payment History</h3>
                        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
                            <div class="table-holder-secondary">
                                <div class="overflow-x-auto">
                                    <div class="relative w-full overflow-x-auto">
                                        <table id="modalHistoryTable">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Amount</th>
                                                    <th>Method</th>
                                                    <th>Reference</th>
                                                </tr>
                                            </thead>
                                            <tbody class="invModal-history-body"></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">

                    <button type="button" class="closeInvoicesModal block items-center border bg-background text-foreground hover:bg-accent hover:text-accent-foreground focus:ring-4 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Close
                    </button>

                    <button id="downlaod-invoice-pdf" type="submit" class="flex items-center justify-center md:justify-start gap-1 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        <i data-lucide="download" class="w-4 h-4 mr-1"></i> Download PDF
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="paymentModal" tabindex="-1" aria-hidden="true" class="so-modal hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-lg shadow-sm">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                <h3 class="text-md font-semibold text-gray-900">
                    Make Payment
                </h3>
                <button type="button" class="closePaymentModal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                    <i data-lucide="X" class="w-5 h-5"></i>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <form action="#" method="POST" class="p-4 md:p-5">
                @csrf

                <div class="bg-gray-50 p-3 rounded-lg space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Invoice:</span><span class="paymentModal-invoice-code">INV-2025-002</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Description:</span><span class="paymentModal-invoice-description">September Transport Fee</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Balance Due:</span><span class="paymentModal-invoice-amount">$50.00</span>
                    </div>
                </div>
                <div class="grid gap-4 mb-4 grid-cols-2 mt-4">
                    <div class="col-span-2 sm:col-span-1">
                        <label for="payment_amount" class="block mb-2 text-sm font-medium text-gray-900">Payment Amount <span class="text-red-500">*</span></label>
                        <input type="number" step="0.01" placeholder="50.00" name="amount" id="payment_amount" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" required>
                    </div>
                    @if($school->defaultCurrency)
                    <div class="col-span-2 sm:col-span-1">
                        <label for="currency" class="block mb-2 text-sm font-medium text-gray-900">Currency <span class="text-red-500">*</span></label>
                        <select id="currency" name="currency" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5" required>
                            <option value="{{ strtoupper($school->defaultCurrency->code) }}">{{ strtoupper($school->defaultCurrency->code) }} - {{$school->defaultCurrency->name}}</option>
                        </select>
                    </div>
                    @else
                    <div class="bg-amber-50 border-2 border-amber-400 rounded-lg p-4 my-4">
                        <div class="flex gap-3 items-start">
                            <div class="flex-shrink-0">
                                <div class="bg-amber-500 text-white rounded-full p-1.5">
                                    <i data-lucide="triangle-alert" class="h-5 w-5"></i>
                                </div>
                            </div>
                            <div class="flex-1">
                                <h4 class="text-sm font-semibold text-amber-900 mb-1">Default Currency Required</h4>
                                <p class="text-sm text-amber-800">Please select a default currency for this school to enable accurate conversions and displays.</p>
                            </div>
                        </div>
                    </div>
                    @endif
                    <div class="col-span-2 sm:col-span-1">
                        <label for="date" class="block mb-2 text-sm font-medium text-gray-900">Date <span class="text-red-500">*</span></label>
                        <input type="date" name="date" id="date" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" required>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label for="bank_account" class="block mb-2 text-sm font-medium text-gray-900">Select Account <span class="text-red-500">*</span></label>
                        <select id="bank_account" name="bank_account" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5" required>
                            <option value="">-- Select Account --</option>
                        </select>
                    </div>
                    <div class="col-span-2">
                        <label for="pay_via_credit" class="text-blue-600 text-sm">
                            <input type="checkbox" value="1" name="pay_via_credit" class="check-all w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded-[4px] focus:ring-0 disabled:pointer-events-none disabled:opacity-50 mr-1" id="pay_via_credit">
                            <span class="pay-by-credits-note">Pay using available credits ($150.00 available)</span>
                        </label>
                    </div>
                    <hr class="col-span-2">
                </div>
                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">

                    <button type="button" class="closePaymentModal block items-center border bg-background text-foreground hover:bg-accent hover:text-accent-foreground focus:ring-4 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Close
                    </button>

                    <button id="processPaymentBtn" type="submit" class="flex items-center justify-center md:justify-start gap-1 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center" disabled>
                        Process Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="paymentHistoryModal" tabindex="-1" aria-hidden="true" class="so-modal hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-lg shadow-sm">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                <h3 class="text-md font-semibold text-gray-900">
                    Payment Receipt
                </h3>
                <button type="button" class="closePaymentHistoryModal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                    <i data-lucide="X" class="w-5 h-5"></i>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <div class="p-4 md:p-5">
                <div class="space-y-6 py-4">
                    <div class="text-center border-b pb-4">
                        <h2 class="text-lg font-semibold">{{$school->name ?? '-'}}</h2>
                        <p class="text-xs text-gray-600">{{$school->sch_address ?? '-'}}</p>
                        <p class="text-xs text-gray-600">Email: {{$school->admin_email ?? '-'}}</p>
                    </div>
                    <div class="text-center">
                        <h3 class="text-base font-semibold">PAYMENT RECEIPT</h3>
                        {{-- <p class="text-xs text-gray-600 mt-1">Receipt #: TXN-2025-001</p> --}}
                    </div>
                    <div class="grid grid-cols-2 gap-6">
                        <div class="space-y-3">
                            <div>
                                <p class="text-xs text-gray-600 mb-1">Student Name</p>
                                <p class="text-sm font-medium">{{trim(($student->first_name ?? '').' '.($student->last_name ?? '')) ?: 'N/A'}}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-600 mb-1">Admission No</p>
                                <p class="text-sm">{{ $student->admission_no ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-600 mb-1">Class</p>
                                <p class="text-sm">
                                    @php $sessions = $student->studentSession; @endphp
                                    @if(($sessions ?? collect())->count() > 0)
                                    {{ $sessions->map(fn($s) => trim((optional($s->schoolClass)->name ?? 'N/A').' ('.(optional($s->schoolSection)->name ?? 'N/A').')'))->implode(', ') }}
                                    @else
                                    N/A
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="transaction-details-holder">
                            {{-- <div class="space-y-3">
                                <div>
                                    <p class="text-xs text-gray-600 mb-1">Payment Date</p>
                                    <p class="text-sm">2025-09-01</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-600 mb-1">Payment Method</p>
                                    <p class="text-sm">Bank Transfer</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-600 mb-1">Bank</p>
                                    <p class="text-sm">Standard Bank</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-600 mb-1">Reference</p>
                                    <p class="text-sm">TXN-2025-001</p>
                                </div>
                            </div> --}}
                        </div>
                    </div>
                    <div class="invoice-payment-details-holder"></div>
                    <div class="paid-payment-details-holder"></div>
                    <div class="partial-payment-details-holder"></div>
                    <div class="text-center text-xs text-gray-500 pt-4 border-t">
                        <p>Thank you for your payment!</p>
                        <p class="mt-1">This is an official receipt from {{$school->name ?? '-'}}</p>
                    </div>
                </div>
                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">

                    <button type="button" class="closePaymentHistoryModal block items-center border bg-background text-foreground hover:bg-accent hover:text-accent-foreground focus:ring-4 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Close
                    </button>

                    {{-- <button id="downlaod-invoice-pdf" type="submit" class="flex items-center justify-center md:justify-start gap-1 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        <i data-lucide="download" class="w-4 h-4 mr-1"></i> Download Reciept
                    </button> --}}
                    <form id="download_payment_receipt_form" action="#">
                        @csrf
                        <input type="hidden" class="student_transaction_id" name="student_transaction_id" value="">
                        <button type="submit" name="" class="text-white block items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                            Download Receipt
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@section('JS')
<!-- Jquery CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<!-- Datatable JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.21/js/jquery.dataTables.min.js" integrity="sha512-BkpSL20WETFylMrcirBahHfSnY++H2O1W+UnEEO4yNIl+jI2+zowyoGJpbtk6bx97fBXf++WJHSSK2MV4ghPcg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<!-- Datatables Buttons  -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script>
    function setCurrentDate() {

        // Format date (yyyy-mm-dd)
        const todayDate = new Date().toISOString().split("T")[0];

        // Format datetime-local (yyyy-mm-ddThh:mm)
        const now = new Date();
        const todayDateTime =
            now.getFullYear() + "-" +
            String(now.getMonth() + 1).padStart(2, '0') + "-" +
            String(now.getDate()).padStart(2, '0') + "T" +
            String(now.getHours()).padStart(2, '0') + ":" +
            String(now.getMinutes()).padStart(2, '0');

        // -------- DATE INPUTS --------
        $("input[type='date']").each(function() {
            if (!this.value) this.value = todayDate;

            // ✅ Use native event to allow showPicker()
            this.addEventListener("click", function() {
                try {
                    this.showPicker();
                } catch (e) {}
            });
        });

        // -------- DATETIME-LOCAL INPUTS --------
        $("input[type='datetime-local']").each(function() {
            if (!this.value) this.value = todayDateTime;

            this.addEventListener("click", function() {
                try {
                    this.showPicker();
                } catch (e) {}
            });
        });
    }

</script>
<script>
    $(function() {

        const invoiceColumns = [{
                data: 'invoice_no'
            }
            , {
                data: 'date'
            }
            , {
                data: 'due_date'
            }
            , {
                data: 'description'
            }
            , {
                data: 'amount'
            }
            , {
                data: 'paid'
            }
            , {
                data: 'balance'
            }
            , {
                data: 'status'
            }
            , {
                data: 'action'
                , name: 'action'
                , orderable: false
            , }
        ];

        const paymentHistoryColumns = [{
                data: 'date'
            }
            , {
                data: 'invoice_no'
            }
            , {
                data: 'description'
            }
            , {
                data: 'method'
            }
            , {
                data: 'amount'
            }
            , {
                data: 'reference'
            }
            , {
                data: 'status'
            }
            , {
                data: 'action'
                , name: 'action'
                , orderable: false
            , }
        ];

        const creditColumns = [{
                data: 'date'
            }
            , {
                data: 'type'
            }
            , {
                data: 'amount'
            }
            , {
                data: 'description'
            }
            , {
                data: 'reference'
            }
            , {
                data: 'balance'
            }
        ];

        let invoiceTable = formTable('invoice', '#invoicesTable', invoiceColumns);
        let paymentHistoryTable;
        let creditTable;
        let searchTimeout;
        $(document).on('input', '#searchInvoicesTable', function(e) {
            e.preventDefault();
            clearTimeout(searchTimeout);

            const query = this.value.trim();
            searchTimeout = setTimeout(() => {
                invoiceTable.search(query).draw();
            }, 250);
        });
        $(document).on('input', '#searchPaymentHistoryTable', function(e) {
            e.preventDefault();
            clearTimeout(searchTimeout);

            const query = this.value.trim();
            searchTimeout = setTimeout(() => {
                paymentHistoryTable.search(query).draw();
            }, 250);
        });
        $(document).on('input', '#searchCreditTable', function(e) {
            e.preventDefault();
            clearTimeout(searchTimeout);

            const query = this.value.trim();
            searchTimeout = setTimeout(() => {
                creditTable.search(query).draw();
            }, 250);
        });

        $(document).on('click', '#creditTable .credit-ref-link', function (e) {
            e.preventDefault();
            const txId = String($(this).data('student-tx-id') || '').trim();
            if (!txId) return;

            $('#paymentHistory-tab').trigger('click');

            setTimeout(() => {
                const $input = $('#searchPaymentHistoryTable');
                $input.val(txId);
                $input.trigger('input');
            }, 150);
        });

        document.querySelectorAll('.accordion-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const type = btn.dataset.type;
                if (type === 'invoice') {
                    if (invoiceTable) {
                        invoiceTable.destroy();
                    }
                    invoiceTable = formTable(type, '#invoicesTable', invoiceColumns);
                } else if (type === 'paymentHistory') {
                    if (paymentHistoryTable) {
                        paymentHistoryTable.destroy();
                    }
                    paymentHistoryTable = formTable(type, '#paymentHistoryTable', paymentHistoryColumns);
                } else if (type === 'credit') {
                    if (creditTable) {
                        creditTable.destroy();
                    }
                    creditTable = formTable(type, '#creditTable', creditColumns);
                }
            });
        });

        const invoicesModalEl = document.getElementById('invoicesModal');
        const options = {
            placement: 'center'
            , backdrop: 'dynamic'
            , closable: false
        , };
        // instance options object
        const instanceOptions = {
            id: 'modalEl'
            , override: true
        };
        const invoicesModal = new Modal(invoicesModalEl, options, instanceOptions);
        $(document).on('click', '#invoicesTable .view-link', function(e) {
            e.preventDefault();
            const invoiceStudentID = $(this).data('id');
            const urlTemplate = "{{ route('students.invoice.student.details', ['invoiceStudent' => 'ID']) }}";
            const url = urlTemplate.replace('ID', invoiceStudentID);

            $.ajax({
                url: url
                , method: 'GET'
                , success: function(resp) {
                    // keep invoiceStudent ID on the modal for actions like PDF download
                    $('#invoicesModal').attr('data-invoice-student-id', invoiceStudentID);
                    // Top summary
                    $('.invModal-invoice-code').text(resp.invoice?.code || resp.code || '—');
                    $('.invModal-invoice-name').text(resp.invoice?.title || '—');
                    $('.invModal-term').text(resp.invoice?.term?.name || '—');
                    $('.invModal-session').text(resp.invoice?.session?.name || '—');
                    $('.invModal-issue-date').text(resp.issue_date || '—');
                    $('.invModal-due-date').text(resp.invoice.due_date || '—');
                    $('.invModal-student-name').text(resp.student.name || '—');
                    $('.invModal-student-adm').text(resp.student.admission_no || '—');
                    $('.invModal-class-section').text(resp.student?.class_section || '—');
                    const statusCls = resp.status?.class || 'info';
                    const statusVal = resp.status?.value || '—';
                    $('.invModal-status').removeClass('success warning danger info').addClass(statusCls).text(statusVal);
                    const STATUS_PAID = `{{ \App\Models\InvoiceStudent::STATUS_PAID }}`;
                    if (statusVal === STATUS_PAID) {
                        $('.sh-instruction-div').addClass('hidden');
                    }

                    // Payment instruction reference e.g. "John ADM-xxx INV-yyy"
                    $('.invModal-payment-reference').text(resp.code);

                    // Amounts
                    const cur = (resp.invoice.currency).toUpperCase();
                    $('.invModal-description').text(resp.invoice.description || '');
                    $('.invModal-amount-total').text(`${cur} ${(resp.amounts.total || 0)}`);
                    $('.invModal-amount-paid').text(`${cur} ${(resp.amounts.paid || 0)}`);
                    const remaining = parseFloat(resp.amounts.remaining_amount || 0);
                    const overpaid = parseFloat(resp.amounts.overpaid || 0);
                    const net = overpaid - remaining;
                    const balCls = net > 0 ? 'text-green-600' : (net < 0 ? 'text-red-600' : 'text-gray-500');
                    const balSign = net > 0 ? '+' : (net < 0 ? '-' : '');
                    $('.invModal-amount-balance')
                        .removeClass('text-green-600 text-red-600 text-gray-500')
                        .addClass(balCls)
                        .text(`${balSign} ${cur} ${Math.abs(net).toFixed(2)}`);

                    // Items list
                    const $itemsWrap = $('.invModal-items');
                    $itemsWrap.empty();
                    (resp.items || []).forEach(function(it) {
                        const row = `<div class="flex justify-between text-sm"><span class="text-gray-600">${it.title || ''}</span><span>${cur} ${(parseFloat(it.amount || 0)).toFixed(2)}</span></div>`;
                        $itemsWrap.append(row);
                    });

                    // History table body
                    const $tbody = $('.invModal-history-body');
                    $tbody.empty();
                    (resp.timeline || []).forEach(function(t) {
                        const baseAmt = `${cur} ${(parseFloat(t.amount || 0)).toFixed(2)}`;
                        // Show simple FX conversion line if cross-currency
                        const fxFrom = (t.fx_from_code || '').toString().toUpperCase();
                        const fxTo = ((t.fx_to_code || '') || (cur || '')).toString().toUpperCase();
                        let fxHtml = '';
                        if (fxFrom && fxTo && fxFrom !== fxTo) {
                            const originalAmt = ((t.original_amount || 0));
                            const rate = t.fx_rate ? (t.fx_rate).replace(/0+$/,'').replace(/\.$/,'') : null;
                            const usedDate = t.fx_used_date ? ` on ${t.fx_used_date}` : '';
                            const rateStr = rate ? ` * ${rate}` : '';
                            fxHtml = `<div class="text-[11px] text-red-600 mt-0.5">Converted ${fxFrom} ${originalAmt}${rateStr}${usedDate} → ${fxTo} ${((t.amount || 0))}</div>`;
                        }
                        const tr = `<tr>
                            <td>${t.date || ''}</td>
                            <td>${baseAmt}${fxHtml}</td>
                            <td>${t.method || ''}</td>
                            <td>${t.reference || ''}</td>
                        </tr>`;
                        $tbody.append(tr);
                    });

                    invoicesModal.show();
                    lucide.createIcons({
                        icons: lucide.icons
                    });
                }
                , error: function() {
                    alert('Failed to load invoice details');
                }
            });
        });
        // Download PDF from invoice details modal
        $(document).on('click', '#downlaod-invoice-pdf', function(e) {
            e.preventDefault();
            const invoiceStudentID = $('#invoicesModal').attr('data-invoice-student-id');
            if (!invoiceStudentID) {
                return;
            }
            const pdfUrlTemplate = "{{ route('invoices.student.download.pdf', ['invoiceStudent' => 'ID']) }}";
            window.location.href = pdfUrlTemplate.replace('ID', invoiceStudentID);
        });
        $(document).on('click', '.closeInvoicesModal', function(e) {
            e.preventDefault();
            if (document.activeElement) {
                document.activeElement.blur();
            }

            invoicesModal.hide();
        });

        const paymentModalEl = document.getElementById('paymentModal');
        const paymentModal = new Modal(paymentModalEl, options, instanceOptions);
        $(document).on('click', '#invoicesTable .payment-link', function(e) {
            e.preventDefault();
            const invoiceStudentId = $(this).data('id');
            const studentId = $(this).data('student-id');
            const urlTemplate = "{{ route('invoices.student.payment.info', ['invoiceStudent' => 0]) }}";
            const url = urlTemplate.replace(/0$/, invoiceStudentId);

            // Reset form state
            const $form = $('#paymentModal form');
            $form[0].reset();
            $form.attr('data-invoice-student-id', invoiceStudentId);
            $form.attr('data-student-id', studentId);

            $.ajax({
                url: url
                , method: 'GET'
                , success: function(resp) {
                    // Fill summary
                    $('#paymentModal .paymentModal-invoice-code').text(resp.invoice.code);
                    $('#paymentModal .paymentModal-invoice-description').text(resp.invoice.description);
                    const remainingText = `${resp.invoice.currency.toUpperCase()} ${(resp.amounts.remaining)}`;
                    $('#paymentModal .paymentModal-invoice-amount').text(remainingText);
                    $('#paymentModal .pay-by-credits-note').text(`Pay using available credits (${resp.invoice.currency.toUpperCase()} ${(resp.student_balance)} available)`);

                    // Set form action for normal submit
                    const postTemplate = "{{ route('invoices.student.pay.by.balance', ['invoiceStudent' => 0]) }}";
                    const postUrl = postTemplate.replace(/0$/, resp.invoice_student_id);
                    $form.attr('action', postUrl);

                    // Ensure hidden student_id exists and is set
                    let $studentInput = $form.find('input[name="student_id"]');
                    if ($studentInput.length === 0) {
                        $studentInput = $('<input type="hidden" name="student_id">').appendTo($form);
                    }
                    $studentInput.val(resp.student_id);
                    // populate currency select with all available currencies
                    const $curSel = $('#paymentModal #currency');
                    $curSel.empty();
                    (resp.currencies || []).forEach(function(c){
                        const code = (c.code || '').toUpperCase();
                        const sel = resp.invoice && resp.invoice.currency && resp.invoice.currency.toUpperCase() === code ? 'selected' : '';
                        $curSel.append(`<option value="${code}" ${sel}>${code}${c.name ? ' - '+c.name : ''}</option>`);
                    });
                    // populate bank accounts filtered by selected currency
                    const $bankSel = $('#paymentModal #bank_account');
                    const $processBtn = $('#paymentModal #processPaymentBtn');
                    const $amountInput = $('#paymentModal #payment_amount');
                    const $payByCredit = $('#pay_via_credit');

                    // Auto-set payment amount to balance due
                    const remainingVal = parseFloat(resp.amounts.remaining || 0) || 0;
                    $amountInput.val(remainingVal > 0 ? remainingVal.toFixed(2) : '0.00');

                    function updateProcessBtnState() {
                        const payViaCredit = $payByCredit.is(':checked');
                        if (payViaCredit) {
                            $processBtn.prop('disabled', false);
                            return;
                        }
                        const hasAccount = !!(($bankSel.val() || '').toString().trim());
                        $processBtn.prop('disabled', !hasAccount);
                    }

                    function refreshBankOptions() {
                        const cur = ($curSel.val() || '').toUpperCase();
                        $bankSel.empty();
                        const accs = (resp.accounts || []).filter(function(a){ return (a.currency || '').toUpperCase() === cur; });
                        $bankSel.append('<option value="">-- Select Account --</option>');
                        if (!accs.length) {
                            $bankSel.append('<option value="" disabled>No matching account</option>');
                        } else {
                            accs.forEach(function(a){
                                $bankSel.append(`<option value="${a.id}">${a.label}</option>`);
                            });
                        }
                        $bankSel.val('');
                        updateProcessBtnState();
                    }
                    refreshBankOptions();
                    $curSel.off('change.payment').on('change.payment', function(){ refreshBankOptions(); });
                    // handle pay by credit toggle
                    $payByCredit.off('change.payment').on('change.payment', function(){
                        const checked = $(this).is(':checked');
                        if (checked) {
                            $amountInput.prop('disabled', true);
                            $curSel.prop('disabled', true);
                            $bankSel.prop('disabled', true);
                        } else {
                            $amountInput.prop('disabled', false);
                            $curSel.prop('disabled', false);
                            $bankSel.prop('disabled', false);
                        }
                        updateProcessBtnState();
                    });
                    $bankSel.off('change.payment').on('change.payment', function(){ updateProcessBtnState(); });
                    updateProcessBtnState();
                    setCurrentDate()
                    paymentModal.show();
                }
                , error: function() {
                    alert('Failed to load payment info');
                }
            });
        });
        $(document).on('click', '.closePaymentModal', function(e) {
            e.preventDefault();
            if (document.activeElement) {
                document.activeElement.blur();
            }

            paymentModal.hide();
        });

        const paymentHistoryModalEl = document.getElementById('paymentHistoryModal');
        const paymentHistoryModal = new Modal(paymentHistoryModalEl, options, instanceOptions);
        $(document).on('click', '#paymentHistoryTable .view-link', function (e) {
            e.preventDefault();
            let id = $(this).data('id');
            const urlTemplate = "{{ route('students.payment.history', ['id' => 'ID']) }}";
            const url = urlTemplate.replace('ID', id);
            $.ajax({
                type: "GET",
                url: url,
                dataType: "JSON",
                success: function (response) {

                    console.log(response);
                    let bank_name = response.transaction?.bank_name ?? '-';
                    if (response.invoice_student?.is_undeposite_funds) {
                        bank_name = response.undeposited_fund.account.account_show_name != null ? response.undeposited_fund.account.account_show_name : response.undeposited_fund.account.bank_name;
                    }
                    const reference =
                        response.transaction?.reference ??
                        response.invoice_student?.code ??
                        '';

                    let transactionHolderHtml = `
                        <div class="space-y-3">
                            <div>
                                <p class="text-xs text-gray-600 mb-1">Payment Date</p>
                                <p class="text-sm">${response.payment_date.split("T")[0]}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-600 mb-1">Payment Method</p>
                                <p class="text-sm">${capitalizeString(response.method_type)}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-600 mb-1">Bank</p>
                                <p class="text-sm">${bank_name}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-600 mb-1">Reference</p>
                                <p class="text-sm">${reference}</p>
                            </div>
                        </div>
                    `;
                    $(paymentHistoryModalEl).find('.transaction-details-holder').html(transactionHolderHtml);


                    const code = response.invoice_student?.invoice?.code ?? '-';
                    const invoiceStudentId = Number(response.invoice_student_id ?? 0);
                    const invoiceTitle  = response.invoice_student?.invoice?.title ?? '-';
                    const invoiceCurrency = response.invoice_student?.invoice?.currency?.toUpperCase() ?? '';
                    const invoiceAmount = response.invoice_student?.invoice?.total_amount ?? '0.00';
                    const invoiceDescription = response.invoice_student?.invoice?.description ?? '-';
                    let invoicePaymentHolderHtml = `
                        <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                            <h4 class="text-sm font-semibold mb-3 text-blue-900">Invoice Information</h4>
                            <div class="space-y-2">
                                <div class="flex justify-between text-sm"><span class="text-gray-600">Invoice Number:</span><span class="font-medium text-blue-600 cursor-pointer hover:underline payment-invoice-link" data-invoice-student-id="${invoiceStudentId}">${code}</span></div>
                                <div class="flex justify-between text-sm"><span class="text-gray-600">Invoice Name:</span><span class="font-medium">${invoiceTitle}</span></div>
                                <div class="flex justify-between text-sm"><span class="text-gray-600">Total Invoice Amount:</span><span>${invoiceCurrency} ${invoiceAmount}</span></div>
                            </div>
                        </div>
                        <div class="bg-gray-50 p-4 mt-6 rounded-lg border">
                            <div class="space-y-2">
                                <div class="flex justify-between text-sm"><span class="text-gray-600">Description:</span><span>${invoiceDescription}</span></div>
                                <div class="flex justify-between text-sm"><span class="text-gray-600">Payment Status:</span>
                                    <div>${response.status_html}</div>
                                </div>
                                <div class="flex justify-between pt-2 border-t border-gray-300"><span class="text-gray-600 font-medium">Amount Paid:</span>
                                    <div class="text-right"><span class="text-lg font-semibold text-green-600">${response.paid_amount_html}</span></div>
                                </div>
                            </div>
                        </div>
                    `;

                    const currencyUnit = response.invoice_student?.invoice?.currency?.toUpperCase();
                    const paidAmount = response.invoice_student?.total_paid;
                    const partialRemainingAmount = parseFloat(response.invoice_student?.overpaid_amount) - parseFloat(response.invoice_student?.remaining_amount);
                    let partialPaymentHolderHtml = `
                        <div class="bg-amber-50 p-4 rounded-lg border border-amber-300">
                            <div class="flex items-start gap-3">
                                <div class="bg-amber-200 rounded-full p-2">
                                    <i data-lucide="wallet" class="w-4 h-4 text-amber-800"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-sm font-semibold text-amber-900 mb-2">Partial Payment</h4>
                                    <div class="space-y-1">
                                        <div class="flex justify-between text-sm"><span class="text-amber-800">Amount Paid (This Transaction):</span><span class="font-medium text-green-700">${currencyUnit} ${paidAmount}</span></div>
                                        <div class="flex justify-between text-sm pt-2 border-t border-amber-300"><span class="text-amber-900 font-semibold">Remaining Balance:</span><span class="font-semibold text-red-600">${currencyUnit} ${partialRemainingAmount}</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;

                    const partialStatus = '{{ \App\Models\InvoiceStudent::STATUS_PARTIALLY_PAID }}';
                    if(response.invoice_student?.payment_status !== partialStatus){
                        partialPaymentHolderHtml = '';
                    }

                    $(paymentHistoryModalEl).find('.invoice-payment-details-holder').html(invoicePaymentHolderHtml);
                    $(paymentHistoryModalEl).find('.partial-payment-details-holder').html(partialPaymentHolderHtml);
                    lucide.createIcons({
                        icons: lucide.icons
                    });

                    const receiptUrlTemplate = "{{ route('students.payment.receipt', ['id' => 'ID']) }}";
                    const receiptUrl = receiptUrlTemplate.replace('ID', id);
                    $('#download_payment_receipt_form').attr('action', receiptUrl).attr('method','GET');
                    $('#download_payment_receipt_form .student_transaction_id').val(id);

                    paymentHistoryModal.show();
                }
            });
        });
        $(document).on('click', '.payment-invoice-link', function (e) {
            e.preventDefault();
            const invoiceStudentID = $(this).data('invoice-student-id');
            if (!invoiceStudentID) return;

            $('#invoices-tab').trigger('click');
            $('.closePaymentHistoryModal').trigger('click');

            setTimeout(() => {
                const $input = $('#searchInvoicesTable');
                $input.val(String(invoiceStudentID));
                $input.trigger('input');
            }, 150);
        });
        $(document).on('click', '.closePaymentHistoryModal', function(e) {
            e.preventDefault();
            if (document.activeElement) {
                document.activeElement.blur();
            }
            paymentHistoryModal.hide();
        });
    });

    function formTable(type, tableId, columns) {
        const routeTemplate = "{{ route('students.get.data', [':student', ':type']) }}";
        const studentId = {{$student->id}};
        const exportTitle = `Student_${{{$student->id}}}_${type}`;
        return $(tableId).DataTable({
            processing: true
            , serverSide: true
            , ajax: routeTemplate.replace(':student', studentId).replace(':type', type)
            , columns: columns
            , columnDefs: [{
                targets: 'no-sort'
                , searchable: true
                , orderable: false
                , "stateSave": false
            , }]
            , order: [
                [0, 'desc']
            ]
            , dom: "tp"
            , buttons: [
                { extend: 'csvHtml5', title: exportTitle, exportOptions: { columns: ':visible:not(:last-child)' } },
            ]
            , drawCallback: function() {
                // Re-initialize Flowbite dropdowns after pagination / search / ordering
                initFlowbite();
                lucide.createIcons({
                    icons: lucide.icons
                });
                const api = this.api();
                const pageInfo = api.page.info();

                // Move pagination controls to custom container
                $(`${tableId}Pagination`).html('');
                $(`${tableId}_paginate`)
                    .detach()
                    .appendTo(`${tableId}Pagination`);
            }
            , language: {
                paginate: {
                    previous: `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left-icon lucide-chevron-left"><path d="m15 18-6-6 6-6"/></svg>`
                    , next: `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right-icon lucide-chevron-right"><path d="m9 18 6-6-6-6"/></svg>`
                }
            , }
            , pageLength: 100,

        });
    }


    // Export buttons handler (CSV default; set data-format="excel" for Excel, "print" for print)
    $(document).on('click', '.export-dt', function(e){
        e.preventDefault();
        const target = $(this).data('target');
        const fmt = ($(this).data('format') || 'csv').toLowerCase();
        const dt = $(target).DataTable();
        const map = { csv: 0, excel: 1, print: 2 };
        const idx = map[fmt] ?? 0;
        dt.button(idx).trigger();
    });

</script>
@endsection

