@extends('dashboard.layouts.default')
@section('title', 'Income')
@section('page_heading', 'Income')
@section('content')
<div class="flex items-start md:items-center justify-between">
    <div>
        <h1 class="font-semibold text-gray-900">Income</h1>
        <p class="text-sm text-gray-500 mt-1">Manual + Bank Feed</p>
    </div>
    <div class="flex flex-wrap gap-2">
        {{-- <button class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-9 px-4 py-2">
            <i data-lucide="refresh-cw" class="w-4 h-4 mr-2"></i>
            Refresh
        </button> --}}
        @directcan('income.add')
        <button id="openIncomeModal" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-9 px-4 py-2">
            <i data-lucide="plus" class="w-4 h-4 mr-2"></i>
            Add Income
        </button>
        @enddirectcan
        <button id="exportCSV" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] bg-primary text-white hover:bg-primary/90 h-9 px-4 py-2" @disabled(count($incomes) <=0)>
            <i data-lucide="download" class="w-4 h-4 mr-2"></i>
            Export
        </button>
    </div>
</div>

<div id="income-modal" tabindex="-1" aria-hidden="true" class="so-modal hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-md max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-lg shadow-sm">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    Create Income - Manual
                </h3>
                <button type="button" class="closeIncomeModal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                    <i data-lucide="X" class="w-5 h-5"></i>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <form id="addIncomeForm" class="p-4 md:p-5" method="POST" action="{{ route('income.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="grid gap-4 mb-4 grid-cols-2">
                    {{-- <div class="col-span-2">
                        <label for="school_name" class="block mb-2 text-sm font-medium text-gray-900">School</label>
                        <input type="text" name="school_name" id="school_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" required>
                    </div> --}}
                    <div class="col-span-2">
                        <label for="date" class="block mb-2 text-sm font-medium text-gray-900">Date<span class="text-red-500">*</span></label>
                        <input type="date" name="date" id="date" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" required>
                    </div>
                    <hr class="col-span-2">
                    <div class="col-span-2">
                        <label for="bank_account" class="block mb-2 text-sm font-medium text-gray-900">Bank Account</label>
                        {{-- <input type="text" value="Undeposited Funds" name="bank_account" id="bank_account" class="bg-gray-200 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400 pointer-events-none"> --}}
                        <select id="bank_account" name="bank_account" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5" required>
                            @foreach(($bank_account ?? collect(['Undeposited SDC', 'Undeposited CBZ'])) as $c)
                            <option value="{{ $c }}">{{ ucfirst($c) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-2">
                        <label for="payer_name" class="block mb-2 text-sm font-medium text-gray-900">Payer Name<span class="text-red-500">*</span></label>
                        <input type="text" name="payer_name" id="payer_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" required>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label for="category" class="block mb-2 text-sm font-medium text-gray-900">Category<span class="text-red-500">*</span></label>
                        <select id="category" name="category" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5" required>
                            @foreach($categories as $t)
                            <option value="{{ $t->id }}">{{ ucfirst($t->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label for="method" class="block mb-2 text-sm font-medium text-gray-900">Method<span class="text-red-500">*</span></label>
                        <select id="method" name="method" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5" required>
                            @foreach(($methods ?? collect()) as $m)
                            <option value="{{ $m }}">{{ ucwords($m) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label for="currency" class="block mb-2 text-sm font-medium text-gray-900">Currency<span class="text-red-500">*</span></label>
                        <select id="currency" name="currency" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5" required>
                            <option value="{{ strtoupper($school->defaultCurrency?->code) }}">{{ strtoupper($school->defaultCurrency?->code) }} - {{$school->defaultCurrency?->name}}</option>
                        </select>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label for="amount" class="block mb-2 text-sm font-medium text-gray-900">Amount<span class="text-red-500">*</span></label>
                        <input type="number" name="amount" id="amount" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" required>
                    </div>
                    <div class="col-span-2">
                        <label for="reason" class="block mb-2 text-sm font-medium text-gray-900">Reference/Note<span class="text-red-500">*</span></label>
                        <input type="text" name="reason" id="reason" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" placeholder="Add reference number or additional notes" required>
                    </div>
                    <hr class="col-span-2">
                    <div class="col-span-2">
                        <label for="receipt" class="block mb-2 text-sm font-medium text-gray-900">
                            Receipt
                        </label>

                        <div id="receipt-dropzone" class="flex flex-col items-center justify-center w-full h-40 rounded-lg border-2 border-dashed border-gray-300 bg-gray-50 hover:bg-gray-100 transition cursor-pointer relative">
                            <input id="receipt" name="receipt" type="file" accept="image/*,application/pdf" class="absolute inset-0 opacity-0 cursor-pointer" required>

                            <div class="text-center pointer-events-none" id="dropzone-content">
                                <svg class="w-8 h-8 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4a1 1 0 011-1h8a1 1 0 011 1v12m-5 4l-3-3h6l-3 3z" />
                                </svg>
                                <p class="text-sm text-gray-500"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                                <p class="text-xs text-gray-400">PNG, JPG, or PDF up to 5 MB</p>
                            </div>

                            <div id="receipt-preview" class="hidden absolute inset-0 flex flex-col items-center justify-center bg-white rounded-lg overflow-hidden">
                                <img id="receipt-image" class="max-h-32 object-contain" alt="Preview">
                                <button type="button" class="mt-2 text-xs text-red-500 underline hover:text-red-700" id="receipt-remove">Remove</button>
                            </div>
                        </div>
                    </div>
                    <hr class="col-span-2">
                </div>
                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" class="closeIncomeModal block items-center border bg-background text-foreground hover:bg-accent hover:text-accent-foreground focus:ring-4 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Cancel
                    </button>
                    <button type="submit" class="text-white block items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Save Income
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
                    <input id="searchIncomeTable" type="search" class="placeholder:text-muted-foreground border-0 flex h-9 w-full min-w-[200px] rounded-md px-3 py-1 text-base bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 pl-10" placeholder="Search by id, reference..." value="" @disabled(count($incomes) <=0)>
                </div>
                <select name="source" id="sourcesSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[180px]" @disabled(count($incomes) <=0)>
                    <option value="">All Sources</option>
                    @foreach(($sources ?? collect(\App\Models\SchoolIncome::sources())) as $src)
                    <option value="{{ $src }}">{{ ucwords($src) }}</option>
                    @endforeach
                </select>
                <select name="bank" id="banksSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[140px]" @disabled(count($incomes) <=0)>
                    <option value="">All Banks</option>
                    @foreach(($banks ?? collect()) as $bank)
                    <option value="{{ $bank->account_show_name }}">{{ $bank->account_show_name }}</option>
                    @endforeach
                </select>
                <select name="status" id="statusSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[140px]" @disabled(count($incomes) <=0)>
                    <option value="">All Statuses</option>
                    @foreach($statuses  as $st)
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
                <p class="text-sm text-gray-500"><span id="incomeTableInfo">Showing - of - income</span></p>
            </div>

        </div>
        <div class="table-holder">
            <div class="overflow-x-auto">
                <div class="relative w-full overflow-x-auto">
                    <table id="incomeTable">
                        <thead>
                            <tr>
                                <th class="show_sort">Date/Time</th>
                                <th>ID</th>
                                <th>Source</th>
                                <th>Bank</th>
                                <th>Currency</th>
                                <th>Amount</th>
                                <th>Original Amount</th>
                                <th>Method</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Actor</th>
                                <th>Reference (Student/ADM)</th>
                                <th>Category</th>
                                <th class="no-sort">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($incomes as $row)
                            <tr data-id="{{ encrypt($row->id) }}">
                                <td data-order="{{ optional($row->received_at)->format('Y-m-d H:i') }}">
                                    <div class="font-mono text-sm">
                                        <div class="font-medium">{{optional($row->received_at)->format('Y-m-d')}}</div>
                                        <div class="text-gray-500">{{optional($row->received_at)->format('H:i')}}</div>
                                    </div>
                                </td>
                                <td>{{ $row->id }}</td>
                                <td>{{ strtoupper($row->source) }}</td>
                                @php
                                    $tx = $row->transaction;
                                    $txAccount = $tx?->school_account_id ? $tx?->schoolAccount : null;
                                    $bankDisplay = $txAccount?->account_show_name
                                        ?: ($tx?->bank_name ?: '-');
                                @endphp
                                <td>{{ $row->is_undeposite_funds ? 'Undeposited Funds' : $bankDisplay }}</td>
                                <td>
                                    <span class="simple-badge {{ strtoupper($row->currency) === 'USD' ? 'success' : 'info' }}">{{ strtoupper($row->currency) }}</span>
                                </td>
                                <td data-order="{{$row->amount}}" data-filte="{{$row->amount}}">
                                    <span class="font-mono font-medium">${{number_format((float) $row->amount, 2)}}</span>
                                </td>
                                <td data-order="{{ $row->original_amount ?? $row->amount }}">
                                    @php
                                        $origCode = strtoupper((string) ($row->fx_from_code ?: $row->currency));
                                        $origAmt = (float) ($row->original_amount ?? $row->amount);
                                    @endphp
                                    <span class="font-mono font-medium"><span class="simple-badge {{ strtoupper($origCode) === 'USD' ? 'success' : 'info' }}"> {{ $origCode }}</span> {{ number_format($origAmt, 2) }}</span>
                                </td>

                                <td>
                                <div class="flex items-center gap-2">
                                    @php
                                        $method = $row->method;
                                    @endphp
                                    @if($method === \App\Models\Transaction::METHOD_BANK_TRANSFER)
                                        <i data-lucide="building" class="w-4 h-4 text-blue-500"></i>
                                    @elseif($method === \App\Models\Transaction::METHOD_MOBILE_MONEY)
                                        <span class="w-4 h-4 text-green-500 text-xs font-bold">M</span>
                                    @elseif($method === \App\Models\Transaction::METHOD_CASH_DEPOSIT)
                                        <span class="w-4 h-4 text-orange-500 text-xs font-bold">$</span>
                                    @elseif($method === \App\Models\Transaction::METHOD_CARD_PAYMENT)
                                        <i data-lucide="credit-card" class="w-4 h-4 text-purple-500"></i>
                                    @else
                                        <i data-lucide="building" class="w-4 h-4 text-blue-500"></i>
                                    @endif
                                    <span class="text-sm">{{ ucwords($method) }}</span>
                                </div>
                                </td>
                                <td>
                                    @php
                                        $type = $row->type ?: \App\Models\SchoolIncome::TYPE_AUTO;
                                    @endphp
                                    <span class="text-sm text-gray-700">{{ ucwords($type) }}</span>
                                </td>
                                <td>
                                    @if($row->transaction_id)
                                        <span class="status-badge hover view-link {{$row->transaction?->status == \App\Models\Transaction::STATUS_STUDENT_MATCHED ? 'success' : 'warning'}}">{{ucfirst($row->transaction?->status)}}</span>
                                    @else
                                        <span class="status-badge hover view-link  info">Categorised</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        @if($row->transaction_id)
                                            @if($row->transaction?->status == \App\Models\Transaction::STATUS_STUDENT_MATCHED)
                                                <div class="w-4 h-4 bg-green-100 rounded-full flex items-center justify-center">
                                                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                                </div>
                                                @else
                                                    <div class="w-4 h-4 bg-orange-100 rounded-full flex items-center justify-center">
                                                        <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                                                    </div>
                                                @endif
                                            <span class="text-sm text-gray-500">{{ $row->transaction?->status == \App\Models\Transaction::STATUS_STUDENT_MATCHED ? 'Automatic' : 'Manual' }}</span>
                                        @else
                                            <div class="w-4 h-4 bg-orange-100 rounded-full flex items-center justify-center">
                                                <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                                            </div>
                                            <span class="text-sm text-gray-500">Manual</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $ref = optional($row->invoiceStudent)->code
                                            ?: optional($row->transaction)->reference
                                            ?: ($row->payer_name ?? '—');
                                        $ref = Str::limit($ref, 30);
                                        $student = optional($row->invoiceStudent)->student ?? optional($row->transaction)->student;
                                        $sName = trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? ''));
                                        $sAdm = $student->admission_no ?? null;
                                        $depositId = (int) ($row->school_undeposited_deposit_id ?? 0);
                                        $depositUrl = $depositId && !empty($school?->id)
                                            ? (route('schools.undeposited.manage.generated.codes', ['school' => $school->id]) . '?deposit_id=' . $depositId)
                                            : null;
                                    @endphp

                                    @if($depositUrl)
                                        <a href="{{ $depositUrl }}" class="text-blue-600 hover:underline">{{ $ref }}</a>
                                    @else
                                        {{ $ref }}
                                    @endif
                                    @if($sName || $sAdm)
                                        ({{ $sName }}@if($sName && $sAdm) / @endif{{ $sAdm ? 'ADM' . $sAdm : '' }})
                                    @endif

                                </td>
                                <td>{{ optional($row->category)->name ?? '—' }}</td>
                                <td>
                                    <div class="action-btns">
                                        <a href="#" class="view-link">
                                            <i data-lucide="eye" class="w-4 h-4"></i>
                                        </a>
                                        @directcan('income.edit')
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
        <div id="incomeTablePagination" class="pagination mt-10"></div>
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
                        Transaction Details
                    </h3>
                    <p class="text-muted-foreground text-sm font-normal">View transaction information and allocate to student if needed</p>
                </div>
                <button type="button" class="closeDetailsModal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                    <i data-lucide="X" class="w-5 h-5"></i>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <div class="p-4 md:p-5">
                @csrf
                <div class="grid grid-cols-2 gap-4 p-4 bg-gray-50 rounded-lg">
                    <div class="space-y-3">
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Transaction ID</p>
                            <p class="text-sm font-medium details-id">—</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Date / Time</p>
                            <p class="text-sm details-datetime">—</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Source</p>
                            <p class="text-sm details-source">—</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Bank</p>
                            <p class="text-sm details-bank">—</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Payment Method</p>
                            <p class="text-sm details-method">—</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Amount</p>
                            <p class="text-xl font-medium details-amount">—</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Currency</p>
                            <p class="text-sm details-currency">—</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Reference</p>
                            <p class="text-sm break-all details-reference">—</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Status</p><span class="status-badge details-status">—</span>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Current Student</p>
                            <p class="text-sm details-student">—</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Current Category</p>
                            <p class="text-sm details-category">—</p>
                        </div>
                    </div>
                </div>
                @directcan('income.allocate')
                <form id="allocateStudents" method="POST" action="{{route('income.allocate.student')}}" class="space-y-4 p-4 border-2 border-blue-200 rounded-lg bg-blue-50 mt-4">
                    @csrf
                    <input type="hidden" id="selected_student_input" name="student_id" value="">
                    <input type="hidden" id="selected_income_id" name="selected_income_id" value="">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="bg-blue-600 text-white p-1 rounded">
                                <i data-lucide="check" class="w-4 h-4"></i>
                            </div>
                            <h3 class="font-medium">Allocate Transaction</h3>

                        </div>
                        <div id="allocationOptions">
                            <input type="hidden" name="allocate_undeposited_fund" value="0">
                            <input type="hidden" name="other_income" value="0">
                            <input type="hidden" name="multi_students" value="0">
                            <input type="hidden" name="allocate_to_student" value="0">
                            <div id="studentOption" class="mb-2">
                                <label for="allocate_to_student" class="block text-sm font-medium text-gray-900">
                                    <input type="checkbox" name="allocate_to_student" id="allocate_to_student" value="1" class="w-6 h-6 mt-[-5px] text-indigo-600 bg-gray-100 border-gray-300 rounded-[4px] focus:ring-0 disabled:pointer-events-none disabled:opacity-50"> Allocate to Student
                                </label>
                            </div>
                            <div id="otherIncomeOption" class="mb-2">
                                <label for="other_income" class="block text-sm font-medium text-gray-900">
                                    <input type="checkbox" name="other_income" id="other_income" value="1" class="w-6 h-6 mt-[-5px] text-blue-600 bg-gray-100 border-gray-300 rounded-[4px] focus:ring-0 disabled:pointer-events-none disabled:opacity-50"> Mark as Other Income
                                </label>
                            </div>
                            <div id="udfOption" class="mb-2">
                                <label for="allocate_undeposited_fund" class="block text-sm font-medium text-gray-900">
                                    <input type="checkbox" name="allocate_undeposited_fund" id="allocate_undeposited_fund" value="1" class="w-6 h-6 mt-[-5px] text-green-600 bg-gray-100 border-gray-300 rounded-[4px] focus:ring-0 disabled:pointer-events-none disabled:opacity-50"> Allocate to an Undeposited Fund
                                </label>
                            </div>
                            <div id="multiStudentsOption" class="mb-2">
                                <label for="multi_students" class="block text-sm font-medium text-gray-900">
                                    <input type="checkbox" name="multi_students" id="multi_students" value="1" class="w-6 h-6 mt-[-5px] text-purple-600 bg-gray-100 border-gray-300 rounded-[4px] focus:ring-0 disabled:pointer-events-none disabled:opacity-50"> Select Multiple Students
                                </label>
                            </div>
                        </div>
                    </div>
                    <div id="singleStudentFields" class="student-allocate-fields">
                    <div class="mb-2 border border-blue-400 p-5 rounded-lg bg-blue-200 suggestions">
                        <p class="text-sm font-bold text-blue-800">Suggestions</p>
                        <div class="overflow-x-auto w-full">
                            <div id="suggested_student_list" class="flex gap-2 mt-2 w-full min-h-9 py-4 suggested_student_list">
{{--                                <button type="button" class="status-badge success hover" data-id="1">--}}
{{--                                    John Doe - ADM1012--}}
{{--                                </button>--}}

                            </div>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div class="space-y-2">
                            <label for="student" class="block mb-2 text-sm font-medium text-gray-900">Search Student<span class="text-red-500">*</span></label>
                            <div class="flex-1 relative">
                                <i data-lucide="search" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4"></i>
                                <input id="searchStudents" type="search" class="placeholder:text-muted-foreground border border-gray-300 w-full rounded-lg p-2.5 text-base bg-gray-50 transition-[color,box-shadow] disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-0 focus:border-blue-600 pl-10" placeholder="Search by name, admission no..." value="">
                                <ul id="searchStudentsResults" class="search-results absolute top-[100%] left-0 z-10 bg-white border border-gray-300 w-full mt-1 rounded-lg max-h-60 overflow-y-auto hidden">
{{--                                    <li class="select-student px-4 py-2 hover:bg-gray-100 cursor-pointer" data-id="1">John Doe - ADM1012</li>--}}
                                </ul>
                            </div>
                        </div>
                        <div id="selected_student_badge" class="hidden items-center justify-start gap-2 selected-student-badge">
                            <p class="text-sm font-medium inline-block px-2.5 py-1 bg-blue-600 text-white rounded-md"></p>
                        </div>
                        <div id="student_invoice_holder" class="space-y-2 student-invoices-holder hidden">
                            <label for="student_invoice" class="block mb-2 text-sm font-medium text-gray-900">Student Invoice (Optional)</label>
                            <select id="student_invoice" name="invoice_student_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50" disabled>
                                <option value="">--Select invoice--</option>
                            </select>
                        </div>
                        <div id="multiStudentFields" class="space-y-2 multi-allocate-fields hidden">
                            <div class="text-sm font-medium text-gray-900">Selected Students</div>
                            <div id="selectedMultiStudents" class="selected-multi-students space-y-2"></div>
                            <div class="text-xs text-gray-600">Split the total amount across students. Sum must equal the payment amount.</div>
                        </div>
                    </div>
                    </div>
                        <div id="udfAllocateFields" class="space-y-2 udf-allocate-fields hidden">
                            <label for="undeposited_fund" class="block mb-2 text-sm font-medium text-gray-900">Undeposited Fund<span class="text-red-500">*</span></label>
                            <select id="undeposited_fund" name="undeposited_fund" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50" disabled>
                                <option value="">--Select an option--</option>
                            </select>
                        </div>
                        <div id="otherIncomeFields" class="space-y-2 hidden">
                            <div class="text-sm text-gray-600">This income will be marked as Other Income without student allocation.</div>
                        </div>
                        <div class="space-y-2">
                            <label for="category" class="block mb-2 text-sm font-medium text-gray-900">Category<span class="text-red-500">*</span></label>
                            <select id="category" name="category_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5" required>
                                @foreach(($categories ?? collect()) as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>

                            <button type="submit" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] h-9 px-3 py-2 w-full bg-blue-700 hover:bg-blue-800 text-white">
                                <i data-lucide="check" class="w-4 h-4 mr-2"></i>
                                Allocate Transaction
                            </button>
                        </div>
                    </div>
                </form>
                @enddirectcan
                <hr class="my-6">
                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end p-4 pt-0">
                    <button type="button" class="closeDetailsModal block items-center border bg-background text-foreground hover:bg-accent hover:text-accent-foreground focus:ring-4 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Close
                    </button>
                    <form id="download_income_receipt_form" action="#">
                        @csrf
                        <input type="hidden" class="income_id" name="income_id" value="">
                        <button type="submit" name="" class="text-white block items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                            Download Receipt
                        </button>
                    </form>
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
            <form class="p-4 md:p-5" method="Post" action="{{route('income.assign.category')}}">
                @csrf
                <input type="hidden" id="income_id" name="income_id">
                <div class="grid gap-4 mb-4 grid-cols-2">
                    <div class="col-span-2">
                        <label for="editName" class="block mb-2 text-sm font-medium text-gray-900">Category <span class="text-red-500">*</span></label>
                        <select type="category" name="category" id="category" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" required>
                            <option value="">--Select Category</option>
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
</script>
<script>
    $(function() {
        let incomeTable = $('#incomeTable').DataTable({
            buttons: [
                {
                    extend: 'csvHtml5',
                    title: 'income_export',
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
                [0, 'desc']
            ],

            columnDefs: [{
                    targets: 'no-sort'
                    , orderable: false
                },

            ]
            , dom: 'tp'
            , drawCallback: function() {

                const api = this.api();
                const pageInfo = api.page.info();

                // Move pagination controls to custom container
                $('#incomeTable_paginate')
                    .detach()
                    .appendTo('#incomeTablePagination');

                // Hide pagination container if no records to show
                if (pageInfo.recordsDisplay === 0) {
                    $('#incomeTablePagination').hide();
                } else {
                    $('#incomeTablePagination').show();
                }
                $('#incomeTableInfo').text(
                    `Showing ${pageInfo.end} of ${pageInfo.recordsDisplay} income`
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
            incomeTable.button('.buttons-csv').trigger();
        });

        //Dropzone
        const $dropzone = $('#receipt-dropzone');
        const $input = $('#receipt');
        const $preview = $('#receipt-preview');
        const $image = $('#receipt-image');
        const $remove = $('#receipt-remove');
        const $content = $('#dropzone-content');

        const maxSize = 5 * 1024 * 1024; // 5MB limit

        function resetDropzone() {
            $input.val('');
            $preview.addClass('hidden');
            $content.removeClass('hidden');
            $image.attr('src', '');
            $dropzone.removeClass('border-blue-500 bg-blue-50');
        }

        function showPreview(file) {
            const fileType = file.type;
            const reader = new FileReader();

            reader.onload = function(e) {
                if (fileType.startsWith('image/')) {
                    $image.attr('src', e.target.result).show();
                } else if (fileType === 'application/pdf') {
                    $image.attr('src', 'https://upload.wikimedia.org/wikipedia/commons/8/87/PDF_file_icon.svg').show();
                } else {
                    alert('Only JPG, PNG, or PDF files are allowed.');
                    return resetDropzone();
                }
                $content.addClass('hidden');
                $preview.removeClass('hidden');
            };

            reader.readAsDataURL(file);
        }

        // When user selects file via click
        $input.on('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;

            if (file.size > maxSize) {
                alert('File must be smaller than 5 MB.');
                return resetDropzone();
            }

            showPreview(file);
        });

        // Drag over visual
        $dropzone.on('dragover', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $dropzone.addClass('border-blue-500 bg-blue-50');
        });

        // Drag leave
        $dropzone.on('dragleave', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $dropzone.removeClass('border-blue-500 bg-blue-50');
        });

        // Handle file drop
        $dropzone.on('drop', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $dropzone.removeClass('border-blue-500 bg-blue-50');

            const file = e.originalEvent.dataTransfer.files[0];
            if (!file) return;

            if (file.size > maxSize) {
                alert('File must be smaller than 5 MB.');
                return resetDropzone();
            }

            // assign dropped file to input so Laravel can receive it
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            $input[0].files = dataTransfer.files;

            showPreview(file);
        });

        // Remove file
        $remove.on('click', function(e) {
            e.preventDefault();
            resetDropzone();
        });

        const activeFilters = {
            search: false
            , source: false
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
        $(document).on('input', '#searchIncomeTable', function(e) {
            e.preventDefault();
            clearTimeout(searchTimeout);

            const query = this.value.trim();

            updateFilterCount('search', query !== '');
            searchTimeout = setTimeout(() => {
                incomeTable.search(query).draw();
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
            $('#sourcesSelect').val('');
            $('#banksSelect').val('');
            $('#statusSelect').val('');
            resetDateRangePicker();

            // reset DataTable
            incomeTable.search('').columns().search('').draw();

            // redraw
            incomeTable.draw();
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

        // 🎯 Source filter
        $('#sourcesSelect').on('change', function() {
            let val = incomeTable.column(2).search(this.value).draw();
            updateFilterCount('source', val !== '');
            toggleClearBtn();
        });

        // 🎯 Status filter
        $('#statusSelect').on('change', function() {
            // Status column index changed after inserting "Type"
            let val = incomeTable.column(9).search(this.value).draw();
            updateFilterCount('status', val !== '');
            toggleClearBtn();
        });

        // 🎯 Currency filter
        $('#banksSelect').on('change', function() {
            let val = incomeTable.column(3).search(this.value).draw();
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
            incomeTable.draw();

            const hasRange = $('#datepicker-range-start').val() || $('#datepicker-range-end').val();
            updateFilterCount('date', hasRange);
        });



        const incomeModalEl = document.getElementById('income-modal');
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
        const incomeModal = new Modal(incomeModalEl, options, instanceOptions);
        $(document).on('click', '#openIncomeModal', function(e) {
            e.preventDefault();
            setCurrentDate();
            incomeModal.show();
        });
        $(document).on('click', '.closeIncomeModal', function(e) {
            e.preventDefault();
            if (document.activeElement) {
                document.activeElement.blur();
            }
            $(incomeModalEl).find('form')[0].reset();
            resetDropzone();
            incomeModal.hide();
        });

        const detailsModalEl = document.getElementById('details-modal');
        const detailsModal = new Modal(detailsModalEl, options, instanceOptions);
        $(document).on('click', '.view-link', function(e) {
            e.preventDefault();
            let encId = $(this).closest('tr').data('id');
            const urlTemplate = "{{ route('income.details', ['income' => 'ID']) }}";
            const url = urlTemplate.replace('ID', encId);

            $.get(url).done(function(resp){
                $(detailsModalEl).find('.details-id').text('INC-' + resp.id);
                $(detailsModalEl).find('.details-datetime').text(resp.received_at || '—');
                $(detailsModalEl).find('.details-source').text(resp.source || '—');
                $(detailsModalEl).find('.details-bank').text(resp.bank || '-');
                $(detailsModalEl).find('.details-method').text(resp.method || '—');
                const baseAmt = (resp.amount ?? '0');
                // If FX present and cross-currency, append a small conversion line
                const fxFrom = (resp.fx_from_code || '').toString().toUpperCase();
                const fxTo = ((resp.fx_to_code || '') || (resp.currency || '')).toString().toUpperCase();
                let fxHtml = '';
                if (fxFrom && fxTo && fxFrom !== fxTo) {
                    const originalAmt = (resp.original_amount ?? '');
                    const rate = resp.fx_rate ? String(resp.fx_rate).replace(/0+$/,'').replace(/\.$/,'') : '';
                    const rateStr = rate ? ` * ${rate}` : '';
                    fxHtml = `<div class="text-[11px] text-red-600 mt-0.5">Converted ${fxFrom} ${originalAmt}${rateStr} → ${fxTo} ${baseAmt}</div>`;
                }
                $(detailsModalEl).find('.details-amount').html(`${baseAmt}${fxHtml}`);
                $(detailsModalEl).find('.details-currency').text((resp.currency||'').toUpperCase());
                $(detailsModalEl).find('.details-reference').text(resp.reference || '—');
                const $status = $(detailsModalEl).find('.details-status');
                $status.removeClass('success warning info danger').addClass(resp.status?.class || 'info').text(resp.status?.value || '—');
                const sname = (resp.student?.name || '').trim();
                const sadm = resp.student?.admission_no ? `ADM${resp.student.admission_no}` : '';
                $(detailsModalEl).find('.details-student').text(sname || sadm ? `${sname}${sname && sadm ? ' / ' : ''}${sadm}` : '—');
                $(detailsModalEl).find('.details-category').text(resp.category || '—');

                const $udf = $(detailsModalEl).find('#undeposited_fund');
                $udf.empty().append('<option value="">--Select an option--</option>');
                (resp.pending_deposits || []).forEach(function (d) {
                    const label = `${d.code} - (${d.items} Students | ${d.currency} ${d.amount} | Paid ${d.total_paid} | Rem ${d.remaining_amount} | Over ${d.overpaid_amount} | ${d.status})`;
                    $udf.append(`<option value="${d.id}">${label}</option>`);
                });

                // set receipt download action
                const receiptUrlTemplate = "{{ route('income.receipt', ['income' => 'ID']) }}";
                const receiptUrl = receiptUrlTemplate.replace('ID', encId);
                $('#download_income_receipt_form').attr('action', receiptUrl).attr('method','GET');
                $('#download_income_receipt_form .income_id').val(encId);



                // Toggle allocateStudents form based on status
                if (resp.allocated_form === true) {
                    $(detailsModalEl).find('#allocateStudents').removeClass('hidden');
                    const $form = $(detailsModalEl).find('#allocateStudents');
                    $form.find('#selected_income_id').val(resp.id);
                    $form.find('#selected_student_input').val('');
                    $form.find('#selected_student_badge').addClass('hidden');
                    $form.find('#selectedMultiStudents').empty();
                    setAllocationMode($form, 'student');
                    $form.find('#student_invoice').val('').prop('disabled', true);
                    $form.find('#student_invoice_holder').addClass('hidden');
                    // Populate suggested students
                    const $suggWrap = $(detailsModalEl).find('#suggested_student_list');
                    $suggWrap.empty();
                    (resp.suggested_students || []).forEach(function(s){
                        const label = `${s.name}${s.admission_no ? ' - '+s.admission_no : ''}`;
                    $suggWrap.append(`<button type="button" class="status-badge success hover" data-id="${s.id}" data-name="${s.name || ''}" data-adm="${s.admission_no || ''}">${label}</button>`);
                    });

                } else {
                    $(detailsModalEl).find('#allocateStudents').addClass('hidden');
                }

                updateAllocateUI($(detailsModalEl).find('#allocateStudents'));

                detailsModal.show();
                lucide.createIcons({ icons: lucide.icons });
            }).fail(function(){
                showToast('error', 'Failed to load income details');
            });
        });
        $(document).on('click', '.closeDetailsModal', function(e) {
            e.preventDefault();
            if (document.activeElement) {
                document.activeElement.blur();
            }
            detailsModal.hide();
        })

        let searchStudentsTimeout;
        $(document).on('input', '#details-modal #searchStudents', function (e) {
            e.preventDefault();
            const $results = $(detailsModalEl).find('#searchStudentsResults');
            $results.addClass('hidden').empty();
            const query = this.value.trim();
            if(query === ''){
                return;
            }
            clearTimeout(searchStudentsTimeout);
            searchStudentsTimeout = setTimeout(function(){
                const url = "{{ route('income.search.students') }}";
                $.get(url, { q: query })
                    .done(function(list){
                        if (!Array.isArray(list) || list.length === 0) {
                            $results.html('<li class="px-4 py-2 text-sm text-gray-500">No results</li>').removeClass('hidden');
                            return;
                        }
                        const items = list.map(function(s){
                            const label = `${s.name}${s.admission_no ? ' - '+s.admission_no : ''}`;
                            return `<li class="select-student px-4 py-2 hover:bg-gray-100 cursor-pointer" data-id="${s.id}" data-name="${s.name || ''}" data-adm="${s.admission_no || ''}">${label}</li>`;
                        }).join('');
                        $results.html(items).removeClass('hidden');
                    })
                    .fail(function(){
                        $results.html('<li class="px-4 py-2 text-sm text-red-500">Search failed</li>').removeClass('hidden');
                    });
            }, 250);
        });

        $(document).on('click', '.search-results .select-student', function (e) {
            e.preventDefault();
            let _id = $(this).data('id');
            const $form = $(this).closest('form');
            const multi = $form.find('#multi_students').is(':checked');
            if (multi) {
                addMultiStudent($form, {
                    id: _id,
                    name: $(this).data('name') || $(this).text(),
                    admission_no: $(this).data('adm') || ''
                });
                $(this).closest('.search-results').addClass('hidden');
                $(this).closest('form').find('#searchStudents').val('');
                return;
            }

            $(this).closest('form').find('#selected_student_input').val(_id);
            $(this).closest('form').find('#selected_student_badge p').text($(this).text());
            $(this).closest('form').find('#selected_student_badge').removeClass('hidden');
            $(this).closest('.search-results').addClass('hidden');
            $(this).closest('form').find('#searchStudents').val('');
            loadStudentInvoices($(this).closest('form'), _id);
        });
        $(document).on('click', '#details-modal .suggestions button', function (e) {
            e.preventDefault();
            let _id = $(this).data('id');
            console.log(_id);
            const $form = $(this).closest('form');
            const multi = $form.find('#multi_students').is(':checked');
            if (multi) {
                addMultiStudent($form, {
                    id: _id,
                    name: $(this).data('name') || $(this).text(),
                    admission_no: $(this).data('adm') || ''
                });
                return;
            }

            $(this).closest('form').find('#selected_student_input').val(_id);
            $(this).closest('form').find('#selected_student_badge p').text($(this).text());
            $(this).closest('form').find('#selected_student_badge').removeClass('hidden');
            loadStudentInvoices($(this).closest('form'), _id);

        });
        function addMultiStudent($form, student) {
            const $list = $form.find('#selectedMultiStudents');
            const existing = $list.find(`.multi-student-item[data-id="${student.id}"]`);
            if (existing.length) {
                return;
            }

            const label = `${student.name}${student.admission_no ? ' - '+student.admission_no : ''}`;
            const item = `
                <div class="multi-student-item flex items-center justify-between gap-2 p-2 rounded border bg-white" data-id="${student.id}">
                    <div class="text-sm font-medium">${label}</div>
                    <div class="flex items-center gap-2">
                        <input type="hidden" name="student_ids[]" value="${student.id}">
                        <input type="number" step="0.01" min="0" name="student_amounts[${student.id}]" class="w-32 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg p-2" placeholder="Amount">
                        <button type="button" class="remove-multi-student text-red-600 text-xs">Remove</button>
                    </div>
                </div>
            `;
            $list.append(item);
        }
        $(document).on('click', '.remove-multi-student', function (e) {
            e.preventDefault();
            const $item = $(this).closest('.multi-student-item');
            $item.remove();
        });
        function loadStudentInvoices($form, studentId) {
            const $holder = $form.find('#student_invoice_holder');
            const $select = $form.find('#student_invoice');
            $select.prop('disabled', true).empty().append('<option value="">--Select invoice--</option>');
            $holder.addClass('hidden');
            if (!studentId) {
                return;
            }
            const url = "{{ route('income.student.invoices', ['student' => '__ID__']) }}".replace('__ID__', studentId);
            $.getJSON(url)
                .done(function(list){
                    if (!Array.isArray(list) || list.length === 0) {
                        return;
                    }
                    const options = list.map(function(it){
                        const label = `${it.title} (${it.code}) - ${it.currency} ${it.remaining}`;
                        return `<option value="${it.id}">${label}</option>`;
                    }).join('');
                    $select.append(options);
                    $select.prop('disabled', false);
                    $holder.removeClass('hidden');
                })
                .fail(function(){
                    showToast('error', 'Failed to load student invoices.');
                });
        }
        function setAllocationMode($form, mode) {
            const $student = $form.find('#allocate_to_student');
            const $other = $form.find('#other_income');
            const $udfCheck = $form.find('#allocate_undeposited_fund');
            const $multi = $form.find('#multi_students');
            $student.prop('checked', false);
            $other.prop('checked', false);
            $udfCheck.prop('checked', false);
            $multi.prop('checked', false);
            if (mode === 'student') $student.prop('checked', true);
            if (mode === 'other') $other.prop('checked', true);
            if (mode === 'udf') $udfCheck.prop('checked', true);
            if (mode === 'multi') $multi.prop('checked', true);
            updateAllocateUI($form);
        }

        function updateAllocateUI($form) {
            const studentMode = $form.find('#allocate_to_student').is(':checked');
            const otherIncome = $form.find('#other_income').is(':checked');
            const allocateUdf = $form.find('#allocate_undeposited_fund').is(':checked');
            const multiStudents = $form.find('#multi_students').is(':checked');
            const $singleFields = $form.find('#singleStudentFields');
            const $udfFields = $form.find('#udfAllocateFields');
            const $otherFields = $form.find('#otherIncomeFields');
            const $searchfield = $form.find('#searchStudents');
            const $udf = $form.find('#undeposited_fund');
            const $invoiceHolder = $form.find('#student_invoice_holder');
            const $invoiceSelect = $form.find('#student_invoice');
            const $multiHolder = $form.find('#multiStudentFields');

            $otherFields.addClass('hidden');
            $udfFields.addClass('hidden');
            $multiHolder.addClass('hidden');
            $singleFields.addClass('hidden');

            if (otherIncome) {
                $otherFields.removeClass('hidden');
                $searchfield.prop('disabled', true);
                $udf.prop('disabled', true);
                $invoiceSelect.prop('disabled', true).val('');
                $invoiceHolder.addClass('hidden');
                $form.find('#selected_student_input').val('');
                $form.find('#selected_student_badge').addClass('hidden');
                $form.find('#selectedMultiStudents').empty();
                return;
            }

            if (allocateUdf) {
                $udfFields.removeClass('hidden');
                $searchfield.prop('disabled', true);
                $udf.prop('disabled', false);
                $invoiceSelect.prop('disabled', true).val('');
                $invoiceHolder.addClass('hidden');
                $form.find('#selected_student_input').val('');
                $form.find('#selected_student_badge').addClass('hidden');
                $form.find('#selectedMultiStudents').empty();
                return;
            }

            if (multiStudents) {
                $singleFields.removeClass('hidden');
                $multiHolder.removeClass('hidden');
                $searchfield.prop('disabled', false);
                $udf.prop('disabled', true);
                $invoiceSelect.prop('disabled', true).val('');
                $invoiceHolder.addClass('hidden');
                $form.find('#selected_student_input').val('');
                $form.find('#selected_student_badge').addClass('hidden');
                return;
            }

            if (studentMode) {
                $singleFields.removeClass('hidden');
                $searchfield.prop('disabled', false);
                $udf.prop('disabled', true);
            }
        }

        $(document).on('change', '#allocate_to_student', function (e) {
            setAllocationMode($(this).closest('form'), $(this).is(':checked') ? 'student' : 'student');
        });

        $(document).on('change', '#other_income', function (e) {
            setAllocationMode($(this).closest('form'), $(this).is(':checked') ? 'other' : 'student');
        });

        $(document).on('change', '#allocate_undeposited_fund', function (e) {
            setAllocationMode($(this).closest('form'), $(this).is(':checked') ? 'udf' : 'student');
        });
        $(document).on('change', '#multi_students', function (e) {
            setAllocationMode($(this).closest('form'), $(this).is(':checked') ? 'multi' : 'student');
        });
        const assignCategoryModalEl = document.getElementById('assign-category');
        const assignCategoryModal = new Modal(assignCategoryModalEl, options, instanceOptions);
        $(document).on('click', '.cat-assign', function(e) {
            e.preventDefault();
            let _id = $(this).closest('tr').data('id');
            let cat_id = $(this).data('cat-id');
            $(assignCategoryModalEl).find('input[name="income_id"]').val(_id);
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
    });

    setCurrentDate();

</script>


@endsection

