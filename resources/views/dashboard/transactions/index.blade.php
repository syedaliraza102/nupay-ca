@extends('dashboard.layouts.default')
@section('title', 'Transactions')
@section('page_heading', 'Master Transactions')
@section('content')
<div class="flex items-start md:items-center justify-between">
    <div>
        <h1 class="font-semibold text-gray-900">Transactions</h1>
        <p class="text-sm text-gray-500 mt-1">Comprehensive transaction management and monitoring</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <button class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-9 px-4 py-2">
            <i data-lucide="refresh-cw" class="w-4 h-4 mr-2"></i>
            Refresh
        </button>
        <button id="openTransactionModal" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-9 px-4 py-2">
            <i data-lucide="plus" class="w-4 h-4 mr-2"></i>
            Add Transaction
        </button>
        <button class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] bg-primary text-white hover:bg-primary/90 h-9 px-4 py-2" @disabled(count($transactions) <= 0)>
            <i data-lucide="download" class="w-4 h-4 mr-2"></i>
            Export
        </button>
    </div>
</div>

<div id="transaction-modal" tabindex="-1" aria-hidden="true" class="so-modal hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-md max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-lg shadow-sm">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    Create New Transaction
                </h3>
                <button type="button" class="closeTransactionModal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                    <i data-lucide="X" class="w-5 h-5"></i>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <form class="p-4 md:p-5" method="POST" action="{{ route('transactions.store') }}">
                @csrf
                <div class="grid gap-4 mb-4 grid-cols-2">
                    {{-- <div class="col-span-2">
                        <label for="school_name" class="block mb-2 text-sm font-medium text-gray-900">School</label>
                        <input type="text" name="school_name" id="school_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" required>
                    </div> --}}
                    <div class="col-span-2">
                        <label for="account_number" class="block mb-2 text-sm font-medium text-gray-900">Account No.</label>
                        <input type="text" name="account_number" id="account_number" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" required>
                    </div>
                    <hr class="col-span-2">
                    <div class="col-span-2">
                        <label for="bank_name" class="block mb-2 text-sm font-medium text-gray-900">Bank Name</label>
                        <input type="text" name="bank_name" id="bank_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" required>
                    </div>
                    <div class="col-span-2">
                        <label for="reference" class="block mb-2 text-sm font-medium text-gray-900">Reference (Student/ADM)</label>
                        <input type="text" name="reference" id="reference" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" required>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label for="type" class="block mb-2 text-sm font-medium text-gray-900">Type</label>
                        <select id="type" name="type" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5" required>
                            @foreach(['credit','debit'] as $t)
                                <option value="{{ $t }}">{{ ucfirst($t) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label for="method" class="block mb-2 text-sm font-medium text-gray-900">Method</label>
                        <select id="method" name="method" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5" required>
                            @foreach(($methods ?? collect()) as $m)
                                <option value="{{ $m }}">{{ ucwords($m) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label for="currency" class="block mb-2 text-sm font-medium text-gray-900">Currency</label>
                        <select id="currency" name="currency" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5" required>
                            @foreach(($currencies ?? collect()) as $c)
                                <option value="{{ $c->code }}">{{ strtoupper($c->code)}} - {{$c->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label for="amount" class="block mb-2 text-sm font-medium text-gray-900">Amount</label>
                        <input type="number" name="amount" id="amount" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 placeholder:text-gray-400" required>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label for="reason" class="block mb-2 text-sm font-medium text-gray-900">Reason</label>
                        <input type="text" name="reason" id="reason" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" placeholder="School Fees, Boarding, Tuition..." required>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label for="datetime" class="block mb-2 text-sm font-medium text-gray-900">Date/Time</label>
                        <input type="datetime-local" name="datetime" id="datetime" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" required>
                    </div>
                    {{-- <hr class="col-span-2"> --}}
                    {{-- <div class="col-span-2 sm:col-span-1">
                        <label for="actor" class="block mb-2 text-sm font-medium text-gray-900">Actor</label>
                        <select id="actor" name="actor" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5">
                            @foreach(($actors ?? collect()) as $a)
                                <option value="{{ $a }}" @selected($a === \App\Models\Transaction::ACTOR_AUTOMATIC)>{{ ucfirst($a) }}</option>
                            @endforeach
                        </select>
                    </div> --}}

                    <hr class="col-span-2">
                </div>
                <button type="submit" class="text-white block items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center ml-auto">
                    Save
                </button>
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
                    <input id="searchTransactionsTable" type="search" class="placeholder:text-muted-foreground border-0 flex h-9 w-full min-w-[200px] rounded-md px-3 py-1 text-base bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 pl-10" placeholder="Search by amount, reference, student name..." value="" @disabled(count($transactions) <= 0)>
                </div>
                <select name="school" id="schoolsSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[180px]" @disabled(count($transactions) <= 0)>
                    <option value="">All Schools</option>
                    @foreach(($schools ?? collect()) as $name)
                        <option value="{{ $name }}">{{ $name }}</option>
                    @endforeach
                </select>
                <select name="status" id="statusSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[140px]" @disabled(count($transactions) <= 0)>
                    <option value="">All Status</option>
                    @foreach(($statuses ?? collect()) as $status)
                        <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <select name="time" id="timeSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[140px]" @disabled(count($transactions) <= 0)>
                    <option value="">All Time</option>
                    <option value="today">Today</option>
                    <option value="last 7 days">Last 7 Days</option>
                    <option value="last 30 days">Last 30 Days</option>

                </select>

            </div>
            <div class="flex flex-wrap items-center gap-4">
                <select name="currency" id="currencySelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[112px]" @disabled(count($transactions) <= 0)>
                    <option value="">All Currency</option>
                    @foreach(($currencies ?? collect()) as $currency)
                        <option value="{{ $currency }}">{{ strtoupper($currency) }}</option>
                    @endforeach
                </select>
                <select name="methods" id="methodsSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[168px]" @disabled(count($transactions) <= 0)>
                    <option value="">All Methods</option>
                    @foreach(($methods ?? collect()) as $method)
                        <option value="{{ $method }}">{{ ucwords($method) }}</option>
                    @endforeach
                </select>
                <div class="flex items-center gap-2">
                    <input type="number" class="minmax placeholder:text-muted-foreground border-input flex h-9 min-w-0 rounded-md border px-3 py-1 text-base bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus-visible:border-ring focus:ring-[1px] focus:ring-blue-600 w-32" placeholder="Min Amount" value="" @disabled(count($transactions) <= 0)>
                    <span class="text-gray-400">to</span>
                    <input type="number" class="minmax placeholder:text-muted-foreground border-input flex h-9 min-w-0 rounded-md border px-3 py-1 text-base bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus-visible:border-ring focus:ring-[1px] focus:ring-blue-600  w-32" placeholder="Max Amount" value="" @disabled(count($transactions) <= 0)>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border-0 shadow-black/5 ">
    <div class="p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <p class="text-sm text-gray-500"><span id="transactionsTableInfo">Showing - of - transactions</span> • Total USD: ${{$total_usd ?? 0}}</p>
            </div>
            <div class="flex items-center gap-2">
                <button id="exportSelected" class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-8 rounded-md gap-1.5 px-3" @disabled(count($transactions) <= 0)>
                    <i data-lucide="download" class="w-4 h-4 mr-2"></i>
                    Export Selected
                </button>
            </div>
        </div>
        <div class="table-holder">
            <div class="overflow-x-auto">
                <div class="relative w-full overflow-x-auto">
                    <table id="transactionsTable">
                        <thead>
                            <tr>
                                <th class="no-sort checkbox-th">
                                    <input type="checkbox" name="check_all" class="check-all w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded-[4px] focus:ring-0 disabled:pointer-events-none disabled:opacity-50" @disabled(count($transactions) <= 0)>
                                </th>
                                <th>Date/Time</th>
                                <th>School</th>
                                <th>Bank Account</th>
                                <th>Amount</th>
                                <th>Type</th>
                                <th>Currency</th>
                                <th>Method</th>
                                {{-- <th>Reference</th> --}}
                                <th>Status</th>
                                <th>Reference (Student/ADM)</th>
                                <th>Actor</th>
                                <th class="no-sort">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $tx)
                                @php
                                    $school = $tx->schools->first();
                                    $account = $school?->accounts->where('account_number', $tx->account_number)->first();
                                    $bankName = $account?->account_show_name ?? $account?->bank_name ?? $tx?->bank_name ?? '-';
                                    $acc = $account?->account_number;
                                    $maskedAcc = $acc ? ('****' . substr($acc, -4)) : '-';
                                    $typeClass = strtolower($tx->type) === 'credit' ? 'success' : 'danger';
                                    $statusClass = match (strtolower($tx->status)) {
                                        \App\Models\Transaction::STATUS_FAILED => 'danger',
                                        \App\Models\Transaction::STATUS_ADMIN_NEED_REVIEW => 'warning',
                                        \App\Models\Transaction::STATUS_STUDENT_MATCHED_WITHOUT_INVOICE => 'warning',
                                        \App\Models\Transaction::STATUS_NEED_REVIEW => 'warning',
                                        \App\Models\Transaction::STATUS_STUDENT_MATCHED => 'success',
                                        default => 'warning',
                                    };
                                @endphp
                                <tr>
                                    <td class="checkbox-td">
                                        <input type="checkbox" name="transactionId[]" value="{{ $tx->id }}" class="check-single w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded-[4px] focus:ring-0">
                                    </td>
                                    <td>
                                        <div class="font-mono text-sm">
                                            <div class="font-medium">{{ $tx->transacted_at?->format('Y-m-d')  }}</div>
                                            <div class="text-gray-500">{{ $tx->transacted_at?->format('H:i:s') }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="font-medium">{{ $school?->name ?? '-' }}</div>
                                    </td>
                                    <td>
                                        <div class="text-sm">
                                            <div class="font-medium">{{ $bankName }}</div>
                                            <div class="text-gray-500 font-mono text-xs">{{ $maskedAcc }}</div>
                                            <div class="text-gray-500 text-xs">{{ $tx->bank_payload && !empty($tx->bank_payload['reference']) ? $tx->bank_payload['reference'] : ($tx->reason ?? '-') }}</div>
                                        </div>
                                    </td>
                                    <td data-order="{{ (float) $tx->amount }}" data-filter="{{ (float) $tx->amount }}" data-type="{{ strtolower($tx->type) }}">
                                        <span class="font-mono font-medium">{{ strtoupper($tx->currency) === 'USD' ? '$' : strtoupper($tx->currency) . ' ' }}{{ number_format((float) $tx->amount, 2) }}</span>
                                    </td>
                                    <td>
                                        <span class="simple-badge {{ $typeClass }}">{{ ucfirst($tx->type) }}</span>
                                    </td>
                                    <td>
                                        <span class="simple-badge {{ strtoupper($tx->currency) === 'USD' ? 'success' : 'info' }}">{{ strtoupper($tx->currency) }}</span>
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-2">
                                            @if($tx->method === 'bank transfer')
                                                <i data-lucide="building" class="w-4 h-4 text-blue-500"></i>
                                            @elseif($tx->method === 'mobile money')
                                                <span class="w-4 h-4 text-green-500 text-xs font-bold">M</span>
                                            @elseif($tx->method === 'cash deposit')
                                                <span class="w-4 h-4 text-orange-500 text-xs font-bold">$</span>
                                            @elseif($tx->method === 'card payment')
                                                <i data-lucide="credit-card" class="w-4 h-4 text-purple-500"></i>
                                            @else
                                                <i data-lucide="building" class="w-4 h-4 text-blue-500"></i>
                                            @endif
                                            <span class="text-sm">{{ ucwords($tx->method) }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="status-badge {{ $statusClass }}">{{ ucfirst($tx->status) }}</span>
                                    </td>
                                    <td>
                                        <div class="text-sm">
                                            <div class="font-medium">{{ $tx->reference }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-2">
                                            {{-- @if($tx->actor === \App\Models\Transaction::ACTOR_AUTOMATIC)
                                                <div class="w-4 h-4 bg-green-100 rounded-full flex items-center justify-center">
                                                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                                </div>
                                                @else
                                                    <div class="w-4 h-4 bg-orange-100 rounded-full flex items-center justify-center">
                                                        <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                                                    </div>
                                                @endif
                                            <span class="text-sm text-gray-500">{{ ucfirst($tx->actor) }}</span> --}}
                                            @if($tx->id)
                                                @if($tx->status == \App\Models\Transaction::STATUS_STUDENT_MATCHED)
                                                    <div class="w-4 h-4 bg-green-100 rounded-full flex items-center justify-center">
                                                        <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                                    </div>
                                                    @else
                                                        <div class="w-4 h-4 bg-orange-100 rounded-full flex items-center justify-center">
                                                            <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                                                        </div>
                                                    @endif
                                                <span class="text-sm text-gray-500">{{ $tx->status == \App\Models\Transaction::STATUS_STUDENT_MATCHED ? 'Automatic' : 'Manual' }}</span>
                                            @else
                                                <div class="w-4 h-4 bg-orange-100 rounded-full flex items-center justify-center">
                                                    <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                                                </div>
                                                <span class="text-sm text-gray-500">Manual</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            <a href="#" class="view-link">
                                                <i data-lucide="eye" class="w-4 h-4"></i>
                                            </a>
                                            <a href="#" class="action-btn" type="button">
                                                <i data-lucide="ellipsis" class="w-4 h-4"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>

                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div id="transactionsTablePagination" class="pagination mt-10"></div>
    </div>
</div>


@endsection

@section('JS')
<!-- Jquery CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<!-- Datatable JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.21/js/jquery.dataTables.min.js" integrity="sha512-BkpSL20WETFylMrcirBahHfSnY++H2O1W+UnEEO4yNIl+jI2+zowyoGJpbtk6bx97fBXf++WJHSSK2MV4ghPcg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script>
    $(function () {
        let transactionsTable = $('#transactionsTable').DataTable({
            order: [[1, 'desc']],

            columnDefs: [
                {
                    targets: 'no-sort',
                    orderable: false
                },

            ],
            dom: 'tp',
            drawCallback: function () {
                // Re-initialize Flowbite dropdowns after pagination / search / ordering
                initFlowbite();

                const api = this.api();
                const pageInfo = api.page.info();

                // Move pagination controls to custom container
                $('#transactionsTable_paginate')
                    .detach()
                    .appendTo('#transactionsTablePagination');

                // Hide pagination container if no records to show
                if (pageInfo.recordsDisplay === 0) {
                    $('#transactionsTablePagination').hide();
                } else {
                    $('#transactionsTablePagination').show();
                }
                $('#transactionsTableInfo').text(
                    `Showing ${pageInfo.end} of ${pageInfo.recordsDisplay} transactions`
                );
            },
            language: {
                paginate: {
                    previous: `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left-icon lucide-chevron-left"><path d="m15 18-6-6 6-6"/></svg>`,
                    next: `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right-icon lucide-chevron-right"><path d="m9 18 6-6-6-6"/></svg>`
                },
            },
            pageLength: 100,
        });
        $(document).on('change', '.check-all', function () {
            $('.check-single').prop('checked', this.checked);
        });

        const activeFilters = {
            search: false,
            school: false,
            status: false,
            currency: false,
            methods: false,
            time: false,
            amount: false,
        };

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
        $(document).on('input', '#searchTransactionsTable', function (e) {
            e.preventDefault();
            clearTimeout(searchTimeout);

            const query = this.value.trim();

            updateFilterCount('search', query !== '');
            searchTimeout = setTimeout(() => {
                transactionsTable.search(query).draw();
            }, 250);
        });

        $(document).on('input', '#main-search-input', function (e) {
            e.preventDefault();
            clearTimeout(searchTimeout);
            const query = this.value.trim();
            updateFilterCount('search', query !== '');
            searchTimeout = setTimeout(() => {
                transactionsTable.search(query).draw();
            }, 250);
        });

        $('#exportSelected').on('click', function () {
            let selectedData = [];

            // Extract header row
            let header = [];
            $('#transactionsTable thead tr th, #transactionsTable thead tr td').each(function (i) {
                if ($(this).hasClass('no-sort')) return; // skip checkbox col
                header.push($(this).text().trim());
            });
            selectedData.push(header);

            // Extract selected rows
            $('#transactionsTable tbody .check-single:checked').each(function () {
                let row = $(this).closest('tr');
                let rowData = [];

                row.find('td').each(function (i) {
                    if (i === 0) return; // skip checkbox col

                    let text = $(this).text().trim().replace(/\s+/g, ' ');

                    // Wrap in quotes if contains comma, quote, or newline
                    if (/[",\n]/.test(text)) {
                        text = '"' + text.replace(/"/g, '""') + '"';
                    }

                    rowData.push(text);
                });

                selectedData.push(rowData);
            });

            if (selectedData.length === 1) { // only header, no rows
                alert('Please select at least one row.');
                return;
            }

            // Convert to CSV
            let csvContent = "data:text/csv;charset=utf-8,";
            csvContent += selectedData.map(row => row.join(",")).join("\n");

            // Trigger download
            const encodedUri = encodeURI(csvContent);
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", "selected_transactions.csv");
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        });


        $(document).on('click', '.clear-filter', function (e) {
            e.preventDefault();

            // reset inputs
            $('#main-search-input').val('');
            $('#searchTransactionsTable').val('');
            $('#schoolsSelect').val('');
            $('#statusSelect').val('');
            $('#timeSelect').val('');
            $('#currencySelect').val('');
            $('#methodsSelect').val('');
            $('.minmax').val('');

            // reset DataTable
            transactionsTable.search('').columns().search('').draw();

            // remove our custom filters
            $.fn.dataTable.ext.search = [];
            // redraw
            transactionsTable.draw();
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

    // 🎯 School filter
    $('#schoolsSelect').on('change', function () {
        let val = transactionsTable.column(2).search(this.value).draw();
        updateFilterCount('school', val !== '');
        toggleClearBtn();
    });

    // 🎯 Status filter
    $('#statusSelect').on('change', function () {
        let val = transactionsTable.column(8).search(this.value).draw();
        updateFilterCount('status', val !== '');
        toggleClearBtn();
    });

    // 🎯 Currency filter
    $('#currencySelect').on('change', function () {
        let val = transactionsTable.column(6).search(this.value).draw();
        updateFilterCount('currency', val !== '');
        toggleClearBtn();
    });

    // 🎯 Methods filter
    $('#methodsSelect').on('change', function () {
        let val = transactionsTable.column(7).search(this.value).draw();
        updateFilterCount('methods', val !== '');
        toggleClearBtn();
    });

    // 🎯 Time filter (custom)
    $('#timeSelect').on('change', function () {
        const value = this.value;

        // remove previous time filters
        $.fn.dataTable.ext.search = $.fn.dataTable.ext.search.filter(f => !f._timeFilter);

        if (value) {
            const timeFilter = function (settings, rowData, dataIndex) {
            // get the row node and read the date & time from your cells
            const rowNode = transactionsTable.row(dataIndex).node();
            if (!rowNode) return true;

            const dateText = $(rowNode).find('td').eq(1).find('.font-medium').first().text().trim(); // e.g. 2024-08-19
            const timeText = $(rowNode).find('td').eq(1).find('.text-gray-500').first().text().trim(); // e.g. 14:32:18

            // Build an ISO datetime to avoid locale parsing issues
            let dt;
            if (dateText && timeText) {
                dt = new Date(dateText + 'T' + timeText);
            } else if (dateText) {
                dt = new Date(dateText);
            } else {
                return false;
            }

            if (isNaN(dt.getTime())) return false;

            const now = new Date();
            const startOfToday = new Date(now.getFullYear(), now.getMonth(), now.getDate());

            if (value === 'today') {
                return dt >= startOfToday && dt < (startOfToday.getTime() + 24 * 3600 * 1000);
            } else if (value === 'last 7 days') {
                const past = new Date();
                past.setDate(now.getDate() - 7);
                return dt >= past;
            } else if (value === 'last 30 days') {
                const past = new Date();
                past.setDate(now.getDate() - 30);
                return dt >= past;
            }
            return true;
            };

            // tag & push
            timeFilter._timeFilter = true;
            $.fn.dataTable.ext.search.push(timeFilter);
        }

        transactionsTable.draw();
        updateFilterCount('time', value !== '');
        $('.clear-filter').removeClass('hidden').addClass('inline-flex');
    });


    // 🎯 Amount range filter
    $('.minmax').on('input', function () {
        const minVal = parseFloat($('.minmax').eq(0).val());
        const maxValRaw = $('.minmax').eq(1).val();
        const min = isNaN(minVal) ? -Infinity : minVal;
        const max = (maxValRaw === '' || isNaN(Number(maxValRaw))) ? Infinity : parseFloat(maxValRaw);

        // remove previous amount filters
        $.fn.dataTable.ext.search = $.fn.dataTable.ext.search.filter(f => !f._amountFilter);
        let active = false;
        // if both empty => no filter
        if (!(min === -Infinity && max === Infinity)) {
            const amountFilter = function (settings, rowData, dataIndex) {
                const rowNode = transactionsTable.row(dataIndex).node();
                if (!rowNode) return false;

                // prioritized: data-filter, then data-order
                const $td = $(rowNode).find('td').eq(4);
                let raw = $td.data('filter');
                if (raw === undefined) raw = $td.data('order');
                if (raw === undefined) {
                    // try to extract digits from displayed text
                    const text = $td.text().replace(/[^0-9.-]/g, '');

                    raw = text ? parseFloat(text) : 0;
                }

                const amount = parseFloat(raw);
                if (isNaN(amount)) return false;

                return amount >= min && amount <= max;
            };

            amountFilter._amountFilter = true;
            $.fn.dataTable.ext.search.push(amountFilter);
            active = true;
        }

        transactionsTable.draw();
        $('.clear-filter').removeClass('hidden').addClass('inline-flex');
        updateFilterCount('amount', active);
    });


    const tagsModalEl = document.getElementById('transaction-modal');
    const options = {
            placement: 'center',
            backdrop: 'dynamic',
            closable: false,
        };
        // instance options object
        const instanceOptions = {
            id: 'modalEl',
            override: true
        };
    const tagsModal = new Modal(tagsModalEl, options, instanceOptions);

    $(document).on('click', '#openTransactionModal', function (e) {
        e.preventDefault();
        setCurrentDate();
        tagsModal.show();
    });

    $(document).on('click', '.closeTransactionModal', function (e) {
        e.preventDefault();
        $(tagsModalEl).find('form')[0].reset();
        if (document.activeElement) {
            document.activeElement.blur();
        }
        tagsModal.hide();
    });
});

</script>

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
@endsection
