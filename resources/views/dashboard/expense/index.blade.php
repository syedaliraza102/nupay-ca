@extends('dashboard.layouts.default')
@section('title', 'Expenses')
@section('page_heading', 'Expenses')
@section('content')
<div class="flex items-start md:items-center justify-between">
    <div>
        <h1 class="font-semibold text-gray-900">Expenses</h1>
        <p class="text-sm text-gray-500 mt-1">Record school expenses and reconcile with bank debit feed.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        {{-- <button class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-9 px-4 py-2">
            <i data-lucide="refresh-cw" class="w-4 h-4 mr-2"></i>
            Refresh
        </button> --}}
        @if($schoolCashInHand && $schoolCashInHand > 0)
            @directcan('expense.add')
                <button id="openExpenseModal" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-9 px-4 py-2">
                    <i data-lucide="plus" class="w-4 h-4 mr-2"></i>
                    Add Expense
                </button>
            @enddirectcan
        @endif
        <button id="exportCSV" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] bg-primary text-white hover:bg-primary/90 h-9 px-4 py-2" @disabled(count($expenses) <=0)>
            <i data-lucide="download" class="w-4 h-4 mr-2"></i>
            Export
        </button>
    </div>
</div>

<div id="expense-modal" tabindex="-1" aria-hidden="true" class="so-modal hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-xl max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-lg shadow-sm">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    Create Expense
                    <div class="text-muted-foreground text-sm font-normal">Enter expense details to create a new expense record
                        {{-- <div class="mt-3 status-badge success">Cash On Hand: </div>  --}}
                    </div>
                </h3>
                <button type="button" class="closeExpenseModal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                    <i data-lucide="X" class="w-5 h-5"></i>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <form class="p-4 md:p-5" method="POST" action="{{ route('expense.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="grid gap-4 mb-4 grid-cols-2">
                    <div class="col-span-2">
                        <label for="date" class="block mb-2 text-sm font-medium text-gray-900">Date<span class="text-red-500">*</span></label>
                        <input type="date" name="date" id="date" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" required>
                    </div>
                    <hr class="col-span-2">
                    <div class="col-span-2">
                        <label for="bank_account" class="block mb-2 text-sm font-medium text-gray-900">Select Account<span class="text-red-500">*</span></label>
                        {{-- <input type="text" value="cash on hand" name="bank_account" id="bank_account" class="bg-gray-200 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400 pointer-events-none"> --}}
                        <select id="bank_account" name="bank_account" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5" required>
                            <option value="">--Select Account--</option>
                            @foreach($bank_account as $c)
                            <option value="{{ $c->id }}">{{ ucfirst($c->account_show_name ?? $c->bank_name) }} - ({{ ucfirst($c->currency->code ?? 'USD') }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label for="vendor" class="block mb-2 text-sm font-medium text-gray-900">Vendor<span class="text-red-500">*</span></label>
                        <select id="vendor" name="vendor_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5" required>
                            <option value="">--Select Vendor--</option>
                            @foreach(($vendors ?? collect()) as $v)
                            <option value="{{ $v->id }}">{{ $v->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label for="category" class="block mb-2 text-sm font-medium text-gray-900">Category<span class="text-red-500">*</span></label>
                        <select id="category" name="category" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5" required>
                            <option value="">--Select Category--</option>
                            @foreach(($categories ?? collect()) as $t)
                            <option value="{{ $t->id }}">{{ ucfirst($t->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label for="method" class="block mb-2 text-sm font-medium text-gray-900">Payment Method<span class="text-red-500">*</span></label>
                        <input type="text" value="{{\App\Models\Transaction::METHOD_CASH}}" name="method" id="method" class="bg-gray-200 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400 pointer-events-none">
                    </div>
                    {{-- <div class="col-span-2 sm:col-span-1">
                        <label for="currency" class="block mb-2 text-sm font-medium text-gray-900">Currency<span class="text-red-500">*</span></label>
                        <select id="currency" name="currency" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5" required>
                            @foreach(($currencies ?? collect()) as $c)
                            <option value="{{ $c }}">{{ strtoupper($c) }}</option>
                            @endforeach
                        </select>
                    </div> --}}
                    <div class="col-span-2 sm:col-span-1">
                        <label for="amount" class="block mb-2 text-sm font-medium text-gray-900">Amount<span class="text-red-500">*</span></label>
                        <input type="number" name="amount" id="amount" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" required>
                    </div>
                    <div class="col-span-2">
                        <label for="reference" class="block mb-2 text-sm font-medium text-gray-900">Reference (Optional)</label>
                        <input type="text" name="reference" id="reference" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" placeholder="e.g., VCH-00045 | Fuel | INV-3882">
                    </div>
                    <div class="col-span-2">
                        <label for="notes" class="block mb-2 text-sm font-medium text-gray-900">Notes (Optional)</label>
                        <textarea rows="5" name="notes" id="notes" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" placeholder="e.g., Add any additional notes about this expense...">
                        </textarea>
                    </div>
                    <hr class="col-span-2">
                    <div class="col-span-2">
                        <label for="receipt" class="block mb-2 text-sm font-medium text-gray-900">
                            Receipt (Optional)
                        </label>

                        <div class="dropzone-container flex flex-col items-center justify-center w-full h-40 rounded-lg border-2 border-dashed border-gray-300 bg-gray-50 hover:bg-gray-100 transition cursor-pointer relative">
                            <input name="receipt" type="file" accept="image/*,application/pdf" class="absolute inset-0 opacity-0 cursor-pointer dropzone-input">
                            <div class="text-center pointer-events-none dropzone-content">
                                <svg class="w-8 h-8 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 16V4a1 1 0 011-1h8a1 1 0 011 1v12m-5 4l-3-3h6l-3 3z" />
                                </svg>
                                <p class="text-sm text-gray-500"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                                <p class="text-xs text-gray-400">PNG, JPG, or PDF up to 5 MB</p>
                            </div>
                            <div class="dropzone-preview hidden absolute inset-0 flex flex-col items-center justify-center bg-white rounded-lg overflow-hidden">
                                <img class="dropzone-image max-h-32 object-contain" alt="Preview">
                                <button type="button" class="mt-2 text-xs text-red-500 underline hover:text-red-700 dropzone-remove">Remove</button>
                            </div>
                        </div>
                    </div>
                    <hr class="col-span-2">
                </div>
                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" class="closeExpenseModal block items-center border bg-background text-foreground hover:bg-accent hover:text-accent-foreground focus:ring-4 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Cancel
                    </button>
                    <button type="submit" class="text-white block items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Save Expense
                    </button>
                </div>
            </form>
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
                    {{-- <span class="count-filter hidden items-center justify-center rounded-md border px-2 py-0.5 text-xs font-medium w-fit whitespace-nowrap shrink-0 focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] transition-[color,box-shadow] overflow-hidden border-transparent bg-blue-100 text-blue-700">0</span> --}}
                </div>
                <button class="clear-filter hidden items-center justify-center whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 outline-none hover:bg-accent h-8 rounded-md gap-1.5 px-3 text-gray-500 hover:text-gray-700">
                    <i data-lucide="x" class="w-4 h-4 mr-1"></i>
                    Clear All
                </button>
            </div>
            <div class="flex flex-wrap items-center gap-4">

                <div class="flex-1 relative">
                    <i data-lucide="search" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4"></i>
                    <input id="searchExpenseTable" type="search" class="placeholder:text-muted-foreground border-0 flex h-9 w-full min-w-[200px] rounded-md px-3 py-1 text-base bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 pl-10" placeholder="Search by id, reference..." value="" @disabled(count($expenses) <=0)>
                </div>
                <select name="bank" id="banksSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[140px]" @disabled(count($expenses) <=0)>
                    <option value="">All Banks</option>
                    @foreach(($banks ?? collect()) as $bank)
                        <option value="{{ $bank->account_show_name }}">{{ $bank->account_show_name }}</option>
                    @endforeach
                </select>
                <select name="status" id="statusSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[140px]" @disabled(count($expenses) <=0)>
                    <option value="">All Statuses</option>
                    @foreach($statuses ?? collect()  as $st)
                    <option value="{{ $st }}">{{ ucwords(str_replace('_', ' ', $st)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-wrap items-center gap-4">
                <div id="date-range-picker" class="flex items-center">
                    <div class="relative">
                        <input id="datepicker-range-start" name="start" type="text" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600" placeholder="mm/dd/yyyy">
                    </div>
                    <span class="mx-4 text-gray-600 text-sm">to</span>
                    <div class="relative">
                        <input id="datepicker-range-end" name="end" type="text" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600" placeholder="mm/dd/yyyy">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border-0 shadow-black/5 ">
    <div class="p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <p class="text-sm text-gray-500"><span id="expenseTableInfo">Showing - of - expenses</span></p>
            </div>

        </div>
        <div class="table-holder">
            <div class="overflow-x-auto">
                <div class="relative w-full overflow-x-auto">
                    <table id="expenseTable">
                        <thead>
                            <tr>
                                <th>Date/Time</th>
                                <th>ID</th>
                                <th>Source</th>
                                <th class="hidden">Bank</th>
                                <th>Vendor</th>
                                <th>Amount</th>
                                <th>Currency</th>
                                <th>Method</th>
                                <th>Status</th>
                                <th>Reference</th>
                                <th>Category</th>
                                <th class="no-sort">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($expenses as $row)
                            <tr data-id="{{ $row->id }}">
                                <td>
                                    <div class="font-mono text-sm">
                                        <div class="font-medium">{{ optional($row->received_at)->format('Y-m-d') }}</div>
                                        <div class="text-gray-500">{{ optional($row->received_at)->format('H:i') }}</div>
                                    </div>
                                </td>
                                <td data-order="{{ $row->id }}" data-filte="{{ $row->id }}">EXP-{{ $row->id }}</td>
                                <td>{{ ucfirst($row->source) }}</td>
                                @php
                                    $accountName = $row->schoolAccount->account_show_name
                                        ?? $row->schoolAccount->bank_name
                                        ?? optional($row->transaction)->bank_name
                                        ?? '-';
                                @endphp
                                <td class="hidden">{{ $accountName }}</td>
                                <td>{{ optional($row->vendor)->name ?? '-' }}</td>
                                <td data-order="{{ (float)$row->amount }}" data-filte="{{ (float)$row->amount }}">
                                    <span class="font-mono font-medium">${{ number_format((float)$row->amount, 2) }}</span>
                                </td>
                                <td>
                                    <span class="simple-badge {{ strtoupper($row->currency) === 'USD' ? 'success' : 'info' }}">{{ strtoupper($row->currency) }}</span>
                                </td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        @php $method = strtolower($row->method ?? ''); @endphp
                                        @if($method === strtolower(\App\Models\Transaction::METHOD_BANK_TRANSFER))
                                            <i data-lucide="building" class="w-4 h-4 text-blue-500"></i>
                                        @elseif($method === strtolower(\App\Models\Transaction::METHOD_MOBILE_MONEY))
                                            <span class="w-4 h-4 text-green-500 text-xs font-bold">M</span>
                                        @elseif($method === strtolower(\App\Models\Transaction::METHOD_CASH_DEPOSIT))
                                            <span class="w-4 h-4 text-orange-500 text-xs font-bold">$</span>
                                        @elseif($method === strtolower(\App\Models\Transaction::METHOD_CARD_PAYMENT))
                                            <i data-lucide="credit-card" class="w-4 h-4 text-purple-500"></i>
                                        @else
                                            <i data-lucide="building" class="w-4 h-4 text-blue-500"></i>
                                        @endif
                                        <span class="text-sm">{{ ucwords($row->method ?? '') }}</span>
                                    </div>
                                </td>
                                <td>
                                    @php $st = ($row->status ?? ''); @endphp
                                    <span class="status-badge hover view-link {{ $st === 'done' ? 'success' : 'warning' }}">{{ ucfirst($row->status) }}</span>
                                </td>
                                <td>{{ Str::limit($row->reference, 30) ?? '-' }}</td>
                                <td>{{ optional($row->category)->name ?? '-' }}</td>
                                <td>
                                    <div class="action-btns">
                                        <a href="#" class="view-link">
                                            <i data-lucide="eye" class="w-4 h-4"></i>
                                        </a>
                                        @directcan('expense.edit')
                                        <a href="#" class="action-btn cat-assign" data-cat-id="{{ optional($row->category)->id ?? "" }}" type="button">
                                            <i data-lucide="folder-open" class="w-4 h-4"></i>
                                        </a>
                                        @enddirectcan
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div id="expenseTablePagination" class="pagination mt-10"></div>
    </div>
</div>


<div id="details-modal" tabindex="-1" aria-hidden="true" class="so-modal hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-lg shadow-sm">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">
                        Expense Details & Allocation
                    </h3>
                    <p class="text-muted-foreground text-sm font-normal">View expense information and allocate to vendor and category</p>
                </div>
                <button type="button" class="closeDetailsModal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                    <i data-lucide="X" class="w-5 h-5"></i>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <div class="p-4 md:p-5">
                <div class="grid grid-cols-2 gap-4 p-4 bg-gray-50 rounded-lg">
                    <div class="space-y-3">
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Transaction ID</p>
                            <p class="text-sm font-medium exp-details-id">—</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Date / Time</p>
                            <p class="text-sm exp-details-datetime">—</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Source</p>
                            <p class="text-sm exp-details-source">—</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Bank</p>
                            <p class="text-sm exp-details-bank">—</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Category</p>
                            <p class="text-sm exp-details-category">—</p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-600 mb-1">Reference</p>
                            <p class="text-sm break-all exp-details-reference">—</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Amount</p>
                            <p class="text-xl font-medium exp-details-amount">—</p>
                            <p class="text-xs text-red-600 mt-1 exp-details-fx hidden">—</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Currency</p>
                            <p class="text-sm exp-details-currency">—</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Payment Method</p>
                            <p class="text-sm exp-details-method">—</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Status</p><span class="status-badge exp-details-status">—</span>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Vendor</p>
                            <p class="text-sm exp-details-vendor">—</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Notes</p>
                            <p class="text-sm exp-details-notes">—</p>
                        </div>
                    </div>
                </div>
                @directcan('expense.allocate')
                <form id="allocateExpense" action="{{ route('expense.allocate') }}" method="POST" enctype="multipart/form-data" class="space-y-4 p-4 border-2 border-blue-200 rounded-lg bg-blue-50 mt-4 hidden">
                    @csrf
                    <input type="hidden" class="expense_id" name="expense_id" value="">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="bg-blue-600 text-white p-1 rounded">
                                <i data-lucide="check" class="w-4 h-4"></i>
                            </div>
                            <h3 class="font-medium">Allocate Expense</h3>
                        </div>
                        <label for="cash_on_hand" class="block mb-2 text-sm font-medium text-gray-900">
                            <input type="checkbox" name="cash_on_hand" id="cash_on_hand" class="w-6 h-6 mt-[-5px] text-blue-600 bg-gray-100 border-gray-300 rounded-[4px] focus:ring-0 disabled:pointer-events-none disabled:opacity-50"> Mark as Cash on Hand
                        </label>
                    </div>

                    <div class="space-y-4 vendor-cat-allocation">
                        <div class="allocated_vendor  space-y-2">
                            <label for="vendor" class="block mb-2 text-sm font-medium text-gray-900">Vendor <span class="text-red-500">*</span></label>
                            <select id="vendor" name="vendor_id" class="select-fields bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 disabled:pointer-events-none disabled:opacity-50" required>
                                <option value="">--Select Vendor--</option>
                                @foreach(($vendors ?? collect()) as $ven)
                                <option value="{{ $ven->id }}">{{ $ven->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="allocated_account space-y-2">
                            <label for="edit_bank_account" class="block mb-2 text-sm font-medium text-gray-900">Select Account <span class="text-red-500">*</span></label>
                            <select id="edit_bank_account" name="bank_account" class="select-fields bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 disabled:pointer-events-none disabled:opacity-50" disabled>
                                <option value="">--Select Account--</option>
                                @foreach($bank_account as $c)
                                <option data-currencycode="{{ strtoupper($c->currency->code ?? 'USD') }}" value="{{ $c->id }}">{{ ucfirst($c->account_show_name ?? $c->bank_name) }} - ({{ ucfirst($c->currency->code ?? 'USD') }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label for="category" class="block mb-2 text-sm font-medium text-gray-900">Category <span class="text-red-500">*</span></label>
                            <select id="category" name="category_id" class="select-fields bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 disabled:pointer-events-none disabled:opacity-50" required>
                                <option value="">--Select Category--</option>
                                @foreach(($categories ?? collect()) as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label for="notes" class="block mb-2 text-sm font-medium text-gray-900">Notes (Optional)</label>
                            <textarea name="notes" id="" rows="5" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400 " placeholder="Add any additional notes about this expense..."></textarea>
                        </div>
                        <div class="space-y-2">
                            <label for="reciept" class="block mb-2 text-sm font-medium text-gray-900">Reciept (Optional)</label>
                            <div class="dropzone-container flex flex-col items-center justify-center w-full h-40 rounded-lg border-2 border-dashed border-gray-300 bg-gray-50 hover:bg-gray-100 transition cursor-pointer relative">
                                <input name="receipt" type="file" accept="image/*,application/pdf" class="absolute inset-0 opacity-0 cursor-pointer dropzone-input">

                                <div class="text-center pointer-events-none dropzone-content">
                                    <svg class="w-8 h-8 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 16V4a1 1 0 011-1h8a1 1 0 011 1v12m-5 4l-3-3h6l-3 3z" />
                                    </svg>
                                    <p class="text-sm text-gray-500"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                                    <p class="text-xs text-gray-400">PNG, JPG, or PDF up to 5 MB</p>
                                </div>

                                <div class="dropzone-preview hidden absolute inset-0 flex flex-col items-center justify-center bg-white rounded-lg overflow-hidden">
                                    <img class="dropzone-image max-h-32 object-contain" alt="Preview">
                                    <button type="button" class="mt-2 text-xs text-red-500 underline hover:text-red-700 dropzone-remove">Remove</button>
                                </div>
                            </div>
                        </div>

                    </div>
                    <button type="submit" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] h-9 px-3 py-2 w-full bg-blue-700 hover:bg-blue-800 text-white">
                        <i data-lucide="check" class="w-4 h-4 mr-2"></i>
                        Allocate Expense
                    </button>
                </form>
                @enddirectcan
                <hr class="my-6">
                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" class="closeDetailsModal block items-center border bg-background text-foreground hover:bg-accent hover:text-accent-foreground focus:ring-4 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="assign-category" tabindex="-1" aria-hidden="true" class="so-modal hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-md max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-lg shadow-sm">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    Assign Category
                </h3>
                <button type="button" class="close-assign-category-modal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                    <i data-lucide="X" class="w-5 h-5"></i>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <form class="p-4 md:p-5" method="Post" action="{{route('expense.assign.category')}}">
                @csrf
                <input type="hidden" id="category_expense_id" name="expense_id">
                <div class="grid gap-4 mb-4 grid-cols-2">
                    <div class="col-span-2">
                        <label for="editName" class="block mb-2 text-sm font-medium text-gray-900">Category <span class="text-red-500">*</span></label>
                        <select type="category" name="category" id="sh-category" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" required>
                            @foreach($categories as $t)
                                <option value="{{ $t->id }}">{{ ucfirst($t->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <hr class="col-span-2">
                </div>
                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" class="close-assign-category-modal block items-center border bg-background text-foreground hover:bg-accent hover:text-accent-foreground focus:ring-4 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Close
                    </button>
                    <button type="submit" class="text-white block items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Save
                    </button>
                </div>
            </form>
        </div>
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
        $("input[type='date']").each(function () {
            if (!this.value) this.value = todayDate;

            // ✅ Use native event to allow showPicker()
            this.addEventListener("click", function () {
                try { this.showPicker(); } catch (e) {}
            });
        });

        // -------- DATETIME-LOCAL INPUTS --------
        $("input[type='datetime-local']").each(function () {
            if (!this.value) this.value = todayDateTime;

            this.addEventListener("click", function () {
                try { this.showPicker(); } catch (e) {}
            });
        });
    }
    function filterBankAccountsByCurrency(currency, $select) {
        // reset & enable
        // $select.val('');
        // $select.prop('disabled', false);
        currency = currency && currency.trim() !== '' ? currency : 'USD';

        $select.find('option').each(function () {
            if (!this.value) return; // keep "--Select Account--"

            const optionCurrency = this.dataset.currencycode;

            this.hidden = optionCurrency !== currency;
        });
    }
</script>
<script>
    $(function() {
        let expenseTable = $('#expenseTable').DataTable({
            buttons: [
                {
                    extend: 'csvHtml5',
                    title: 'expenses_export',
                    exportOptions: {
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

            columnDefs: [
                {
                    targets: 'no-sort'
                    , orderable: false
                },
                {
                    targets: [3]
                    , visible: false
                },
            ]
            , dom: 'tp'
            , drawCallback: function() {

                const api = this.api();
                const pageInfo = api.page.info();

                // Move pagination controls to custom container
                $('#expenseTable_paginate')
                    .detach()
                    .appendTo('#expenseTablePagination');

                // Hide pagination container if no records to show
                if (pageInfo.recordsDisplay === 0) {
                    $('#expenseTablePagination').hide();
                } else {
                    $('#expenseTablePagination').show();
                }
                $('#expenseTableInfo').text(
                    `Showing ${pageInfo.end} of ${pageInfo.recordsDisplay} expenses`
                );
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
            expenseTable.button('.buttons-csv').trigger();
        });

        // Universal Dropzone
        $(document).on('change', '.dropzone-input', function (e) {
            const $input = $(this);
            const $dropzone = $input.closest('.dropzone-container');
            const $preview = $dropzone.find('.dropzone-preview');
            const $image = $dropzone.find('.dropzone-image');
            const $remove = $dropzone.find('.dropzone-remove');
            const $content = $dropzone.find('.dropzone-content');

            const maxSize = 5 * 1024 * 1024; // 5MB

            const file = e.target.files[0];
            if (!file) return;

            if (file.size > maxSize) {
                alert('File must be smaller than 5 MB.');
                return resetDropzone($dropzone);
            }

            showPreview($dropzone, file);
        });

        // Handle drag and drop
        $(document).on('dragover', '.dropzone-container', function (e) {
            e.preventDefault();
            $(this).addClass('border-blue-500 bg-blue-50');
        });

        $(document).on('dragleave drop', '.dropzone-container', function (e) {
            e.preventDefault();
            $(this).removeClass('border-blue-500 bg-blue-50');
        });

        $(document).on('drop', '.dropzone-container', function (e) {
            const $dropzone = $(this);
            const $input = $dropzone.find('.dropzone-input');
            const file = e.originalEvent.dataTransfer.files[0];
            if (!file) return;

            const maxSize = 5 * 1024 * 1024;
            if (file.size > maxSize) {
                alert('File must be smaller than 5 MB.');
                return resetDropzone($dropzone);
            }

            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            $input[0].files = dataTransfer.files;

            showPreview($dropzone, file);
        });

        $(document).on('click', '.dropzone-remove', function (e) {
            e.preventDefault();
            const $dropzone = $(this).closest('.dropzone-container');
            resetDropzone($dropzone);
        });

        // Helper Functions
        function showPreview($dropzone, file) {
            const $image = $dropzone.find('.dropzone-image');
            const $preview = $dropzone.find('.dropzone-preview');
            const $content = $dropzone.find('.dropzone-content');
            const reader = new FileReader();

            reader.onload = function (e) {
                if (file.type.startsWith('image/')) {
                    $image.attr('src', e.target.result).show();
                } else if (file.type === 'application/pdf') {
                    $image.attr('src', 'https://upload.wikimedia.org/wikipedia/commons/8/87/PDF_file_icon.svg').show();
                } else {
                    alert('Only JPG, PNG, or PDF files are allowed.');
                    return resetDropzone($dropzone);
                }

                $content.addClass('hidden');
                $preview.removeClass('hidden');
            };
            reader.readAsDataURL(file);
        }

        function resetDropzone($dropzone) {
            const $input = $dropzone.find('.dropzone-input');
            const $preview = $dropzone.find('.dropzone-preview');
            const $content = $dropzone.find('.dropzone-content');
            const $image = $dropzone.find('.dropzone-image');

            $input.val('');
            $preview.addClass('hidden');
            $content.removeClass('hidden');
            $image.attr('src', '');
            $dropzone.removeClass('border-blue-500 bg-blue-50');
        }

        const activeFilters = {
            search: false
            , bank: false
            , status: false
            , date: false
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
        let searchTimeout;
        $(document).on('input', '#searchExpenseTable', function(e) {
            e.preventDefault();
            clearTimeout(searchTimeout);

            const query = this.value.trim();

            updateFilterCount('search', query !== '');
            searchTimeout = setTimeout(() => {
                expenseTable.search(query).draw();
            }, 250);
        });
        const dateRangePickerEl = document.getElementById('date-range-picker'); // Assuming you have a container with this ID
        let dateRangePicker = new window.DateRangePicker(dateRangePickerEl, {
            format: 'mm/dd/yyyy'
            , autohide: false
        , });

        function resetDateRangePicker() {
            const startInput = document.getElementById('datepicker-range-start');
            const endInput = document.getElementById('datepicker-range-end');

            // Clear input fields
            startInput.value = '';
            endInput.value = '';

            // Destroy old instance completely (this clears internal states)
            if (dateRangePicker) {
                dateRangePicker.destroy();
            }

            // Recreate a fresh picker instance
            dateRangePicker = new window.DateRangePicker(dateRangePickerEl, {
                autohide: false
                , format: 'mm/dd/yyyy'
            , });
        }

        $(document).on('click', '.clear-filter', function(e) {
            e.preventDefault();

            $('#searchIncomeTable').val('');
            $('#banksSelect').val('');
            $('#statusSelect').val('');
            resetDateRangePicker();

            // reset DataTable
            expenseTable.search('').columns().search('').draw();

            // redraw
            expenseTable.draw();
            $('.count-filter').text(0);
            $('.count-filter').addClass('hidden').removeClass('inline-flex');
            $('.clear-filter').addClass('hidden').removeClass('inline-flex');
            Object.keys(activeFilters).forEach(key => {
                activeFilters[key] = false;
            });
        });

        function toggleClearBtn() {
            $('.clear-filter').removeClass('hidden').addClass('inline-flex');
        }

        // 🎯 Status filter
        $('#statusSelect').on('change', function() {
            let val = expenseTable.column(8).search(this.value).draw();
            updateFilterCount('status', val !== '');
            toggleClearBtn();
        });

        // 🎯 Currency filter
        $('#banksSelect').on('change', function() {
            let val = expenseTable.column(3).search(this.value).draw();
            updateFilterCount('bank', val !== '');
            toggleClearBtn();
        });

        function parseDate(dateStr, endOfDay = false) {
            if (!dateStr) return null;

            let date;
            if (dateStr.includes('-')) {
                date = new Date(dateStr);
            } else {
                const [month, day, year] = dateStr.split('/');
                date = new Date(`${year}-${month}-${day}`);
            }

            // Normalize to start or end of day
            if (endOfDay) {
                date.setHours(23, 59, 59, 999); // end of day
            } else {
                date.setHours(0, 0, 0, 0); // start of day
            }

            return date;
        }

        $.fn.dataTable.ext.search.push(function(settings, data) {
            const start = $('#datepicker-range-start').val();
            const end = $('#datepicker-range-end').val();
            const dateStr = data[0] || '';
            const rowDate = parseDate(dateStr);

            if (!start && !end) return true;

            const startDate = parseDate(start, false);
            const endDate = parseDate(end, true);

            return (!startDate || rowDate >= startDate) &&
                (!endDate || rowDate <= endDate);
        });

        $('#datepicker-range-start, #datepicker-range-end').on('changeDate changw', function() {
            expenseTable.draw();

            const hasRange = $('#datepicker-range-start').val() || $('#datepicker-range-end').val();
            updateFilterCount('date', hasRange);
        });



        const expenseModalEl = document.getElementById('expense-modal');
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
        const expenseModal = new Modal(expenseModalEl, options, instanceOptions);
        $(document).on('click', '#openExpenseModal', function(e) {
            e.preventDefault();
            setCurrentDate();
            expenseModal.show();
        });
        // expenseModal.show();
        $(document).on('click', '.closeExpenseModal', function(e) {
            e.preventDefault();
            if (document.activeElement) {
                document.activeElement.blur();
            }
            $(expenseModalEl).find('form')[0]?.reset();
            let $dropzone = $(expenseModalEl).find('form').find('.dropzone-container');
            resetDropzone($dropzone);
            expenseModal.hide();
        });

        const detailsModalEl = document.getElementById('details-modal');
        const detailsModal = new Modal(detailsModalEl, options, instanceOptions);
        // detailsModal.show();
        $(document).on('click', '.view-link', function(e) {
            e.preventDefault();
            $('#cash_on_hand')
                .prop('checked', false)
                .trigger('change');
            let encId = $(this).closest('tr').data('id');
            const urlTemplate = "{{ route('expense.details', ['expense' => 'ID']) }}";
            const url = urlTemplate.replace('ID', encId);
            $.get(url).done(function(resp){
                $(detailsModalEl).find('.exp-details-id').text('EXP-' + resp.id);
                $(detailsModalEl).find('.exp-details-datetime').text(resp.received_at || '—');
                $(detailsModalEl).find('.exp-details-source').text(resp.source || '—');
                $(detailsModalEl).find('.exp-details-bank').text(resp.bank || '-');
                $(detailsModalEl).find('.exp-details-method').text(resp.method || '—');
                const amt = parseFloat(resp.amount).toFixed(2);
                $(detailsModalEl).find('.exp-details-amount').text(`$${amt}`);
                $(detailsModalEl).find('.exp-details-currency').text((resp.currency || '').toUpperCase());
                const fxFrom = (resp.fx_from_code || '').toString().toUpperCase();
                const fxTo = (resp.fx_to_code || '').toString().toUpperCase();
                const fxOriginal = resp.original_amount ?? null;
                const fxRate = resp.fx_rate ? String(resp.fx_rate).replace(/0+$/,'').replace(/\.$/,'') : '';
                let fxDate = '';
                if (resp.fx_used_date) {
                    fxDate = String(resp.fx_used_date).split('T')[0].split(' ')[0];
                }
                const $fx = $(detailsModalEl).find('.exp-details-fx');
                if (fxFrom && fxTo && fxOriginal !== null && fxFrom !== fxTo) {
                    const originalText = `${fxFrom} ${Number(fxOriginal).toFixed(2)}`;
                    const rateText = fxRate ? ` * ${fxRate}` : '';
                    $fx.text(`Converted ${originalText}${rateText}`).removeClass('hidden');
                } else {
                    $fx.text('—').addClass('hidden');
                }
                $(detailsModalEl).find('.exp-details-reference').text(resp.reference || '—');
                const $st = $(detailsModalEl).find('.exp-details-status');
                $st.removeClass('success warning info danger').addClass(resp.status?.class || 'warning').text(resp.status?.value || 'need review');
                $(detailsModalEl).find('.exp-details-notes').text(resp.notes || '—');
                $(detailsModalEl).find('.exp-details-category').text(resp.category || '—');
                $(detailsModalEl).find('.exp-details-vendor').text(resp.vendor_name || '—');
                const allocate_form = $('#allocateExpense');
                if(resp.show_allocate_form) {
                    allocate_form.removeClass('hidden');
                    allocate_form.find('input.expense_id').val(encId);
                }
                else{
                    allocate_form.addClass('hidden');
                }

                filterBankAccountsByCurrency(resp.fx_from_code, $(detailsModalEl).find('#edit_bank_account'));
                detailsModal.show();
                lucide.createIcons({ icons: lucide.icons });
            }).fail(function(){
                showToast('error', 'Failed to load expense details');
            });
        });
        $(document).on('click', '.closeDetailsModal', function(e) {
            e.preventDefault();
            if (document.activeElement) {
                document.activeElement.blur();
            }
            $(detailsModalEl).find('form')[0]?.reset();
            let $dropzone = $(detailsModalEl).find('.dropzone-container');
            resetDropzone($dropzone);
            detailsModal.hide();
        });

        $(document).on('change', '#cash_on_hand', function (e) {
            let fields = $(this).closest('form').find('.allocated_vendor');
            let account_fields = $(this).closest('form').find('.allocated_account');
            fields.find('.select-fields').prop('disabled', $(this).is(':checked'));
            fields.find('.select-fields').prop('required', !$(this).is(':checked'));
            account_fields.find('.select-fields').prop('disabled', !$(this).is(':checked'));
            account_fields.find('.select-fields').prop('required', $(this).is(':checked'));
        });

        //
        const assignCategoryModalEl = document.getElementById('assign-category');
        const assignCategoryModal = new Modal(assignCategoryModalEl, options, instanceOptions);
        $(document).on('click', '.cat-assign', function(e) {
            e.preventDefault();
            let _id = $(this).closest('tr').data('id');
            let cat_id = $(this).data('cat-id');
            $(assignCategoryModalEl).find('input[name="expense_id"]').val(_id);
            $(assignCategoryModalEl).find('#category').val(cat_id).trigger('change');

            assignCategoryModal.show();
        });
        $(document).on('click', '.close-assign-category-modal', function(e) {
            e.preventDefault();
            if (document.activeElement) {
                document.activeElement.blur();
            }
            $(assignCategoryModalEl).find('form')[0].reset();
            assignCategoryModal.hide();
        });


        setCurrentDate()
    });
</script>


@endsection

