@extends('dashboard.layouts.default')
@section('title', 'Transactions')
@section('page_heading', 'School Management')
@section('content')

<div class="flex flex-wrap gap-4 items-center justify-end md:justify-between">
    <div class="flex items-center gap-4">
        @role(\App\Models\User::ROLE_ADMIN)
        <a href="{{route('schools.index')}}" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] hover:bg-accent hover:text-accent-foreground h-9 px-4 py-3">
            <i data-lucide="arrow-left" class="w-4 h-4 mr-2"></i>
            Back to Schools
        </a>
        @endrole
        <div>
            <h1 class="font-semibold text-gray-900 flex items-center gap-2">
                <i data-lucide="building" class="w-5 h-5"></i>
                {{ $school->name ?? '—' }}</h1>
            <p class="text-sm text-gray-500 mt-1">Detailed school information and transaction management</p>
        </div>
    </div>
    <div class="flex flex-wrap gap-2">
        @role(\App\Models\User::ROLE_ADMIN)
        <a href="{{ route('staff.members', ($school->id)) }}" class="inline-flex flex-1 items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-9 px-4 py-3">
            <i data-lucide="user-check" class="w-4 h-4 mr-2"></i>
            Staff Members
        </a>
        @endrole
        <a href="{{ route('settings.general') }}" class="inline-flex flex-1 items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-9 px-4 py-3">
            <i data-lucide="settings" class="w-4 h-4 mr-2"></i>
            Settings
        </a>
        <button id="addSchoolAccount" class="inline-flex flex-1 items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-9 px-4 py-3">
            <i data-lucide="plus" class="w-4 h-4 mr-2"></i>
            Add Account
        </button>
        <button id="syncBankApiBtn" class="inline-flex flex-1 items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-9 px-4 py-3">
            <i data-lucide="refresh-cw" class="w-4 h-4 mr-2"></i>
            Sync Bank API
        </button>
        {{-- <button class="flex-1 inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] bg-primary text-primary-foreground hover:bg-primary/90 h-9 px-4 py-3">
            <i data-lucide="file-text" class="w-4 h-4 mr-2"></i>
            Generate Report
        </button> --}}
    </div>
</div>

@if(!auth()->user()?->hasRole(\App\Models\User::ROLE_ADMIN) && $school->default_currency_id === null)
<div class="alert p-6 border border-orange-500 bg-orange-50 text-orange-700 rounded-lg mt-6">
    <div class="alert-content flex items-center gap-4">
        <i data-lucide="info" class="w-4 h-4 shrink-0"></i>
        <div>
            <p class="text-sm">Note: Please set the default currency for this school from settings or ask <span class="font-bold">School Administrator</span> to do that to ensure proper financial reporting.
                @if(auth()->user()?->hasRole(\App\Models\User::ROLE_SCHOOL_ADMIN))
                <a href="{{ route('settings.currencies') }}" class="underline font-bold">Access currency settings.</a>
                @endif
            </p>
        </div>
    </div>
</div>
@endif

<div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border-0 shadow-black/5">
    <div class="p-6">
        {{-- <div class="grid grid-cols-1 md:grid-cols-4 gap-6"> --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <i data-lucide="map-pin" class="w-4 h-4 text-gray-400"></i>
                    <div>
                        <div class="font-medium">{{ $school->sch_address ?? '—' }}</div>
                        <div class="text-sm text-gray-500">Address</div>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <i data-lucide="users" class="w-4 h-4 text-gray-400"></i>
                    <div>
                        <div class="font-medium">{{ $school->total_students ?? '—' }}</div>
                        <div class="text-sm text-gray-500">Total Students</div>
                    </div>
                </div>
            </div>
            <div class="space-y-3">
                {{-- <div class="flex items-center gap-3">
                    <i data-lucide="phone" class="w-4 h-4 text-gray-400"></i>
                    <span>+263 4 123 4567</span>
                </div> --}}
                <div class="flex items-center gap-3">
                    <i data-lucide="mail" class="w-4 h-4 text-gray-400"></i>
                    <span>{{ $school->admin_email ?? '—' }}</span>
                </div>
            </div>
{{--            <div class="space-y-3">--}}
{{--                <div>--}}
{{--                    <div class="text-2xl font-semibold text-green-600">94.2%</div>--}}
{{--                    <div class="text-sm text-gray-600">Auto-match Rate</div>--}}
{{--                </div>--}}
{{--            </div>--}}
            <div class="space-y-3">
                <div>
                    <div class="text-2xl font-semibold text-blue-600">$
                        @directcan('dashboard.view_bank_balances')
                            {{$total_usd}}
                        @else
                            ****
                        @enddirectcan
                    </div>
                    <div class="text-sm text-gray-600">Monthly Volume</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border-0 shadow-black/5">
    <div class="p-6">
        <div class="flex flex-col gap-2 h-full">
            <div class="accordion-holder">
                <ul class="" id="school-details-tab" data-tabs-toggle="#school-details-tab-content" data-tabs-active-classes="active" data-tabs-inactive-classes="accordion-btn" role="tablist">
                    <li class="accordion-li" role="presentation">
                        <button class="accordion-btn" id="overview-tab" data-type="overview" data-tabs-target="#overview" type="button" role="tab" aria-controls="overview" aria-selected="false">overview</button>
                    </li>
                    @directcan('dashboard.access_transactions')
                    <li class="accordion-li" role="presentation">
                        <button class="accordion-btn" id="transactions-tab" data-type="transactions" data-tabs-target="#transactions" type="button" role="tab" aria-controls="transactions" aria-selected="false">transactions</button>
                    </li>
                    @enddirectcan
                    @directcan('dashboard.access_income')
                    <li class="accordion-li" role="presentation">
                        <button class="accordion-btn" id="income-tab" data-type="income" data-tabs-target="#income" type="button" role="tab" aria-controls="income" aria-selected="false">income</button>
                    </li>
                    @enddirectcan
                    @directcan('dashboard.access_expenses')
                    <li class="accordion-li" role="presentation">
                        <button class="accordion-btn" id="expense-tab" data-type="expense" data-tabs-target="#expense" type="button" role="tab" aria-controls="expense" aria-selected="false">expense</button>
                    </li>
                    @enddirectcan
                    @directcan('dashboard.access_undeposited_funds')
                    <li class="accordion-li" role="presentation">
                        <button class="accordion-btn" id="undepositedfunds-tab" data-type="undepositedfunds" data-tabs-target="#undepositedfunds" type="button" role="tab" aria-controls="undepositedfunds" aria-selected="false">Undeposited Funds</button>
                    </li>
                    @enddirectcan
                </ul>
            </div>
            <div id="school-details-tab-content">
                <div class="hidden accordion-content-holder" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="bg-card text-card-foreground flex flex-col gap-1 rounded-xl shadow-sm border-0 shadow-black/5 order-2">
                            <div class="grid auto-rows-min grid-rows-[auto_auto] items-start gap-1.5 px-6 pt-6 pb-6">
                                <h4 class="leading-none flex items-center gap-2">
                                    <i data-lucide="credit-card" class="w-4 h-4"></i>
                                    Account Summary
                                </h4>
                            </div>
                            <div class="px-6">
                                <div class="space-y-4">
                                    @php
                                        $totalsByCurrency = array();
                                        $cashOnHandByCurrency = array();
                                    @endphp
                                    @foreach($accountsForOverview as $key => $item)
                                        @php
                                            $pointer_class = 'bg-blue-600';
                                            $operating_type = 'Bank Account';
                                            $total_income = getTotalAmount($item->account_number);
                                            $total_expense = getTotalAmount($item->account_number, 'debit');
                                            $amount = $total_income - $total_expense;
                                            if($item->type ===\App\Models\SchoolAccount::TYPE_UNDEPOSITED_FUNDS){
                                                $operating_type = 'Undeposited Funds';
                                                $pointer_class = 'bg-purple-500';
                                                $amount = $item->undepositedFunds->where('status', '!=', \App\Models\SchoolUndepositedFund::STATUS_DEPOSITED)->sum('amount') ?? 0;
                                            }
                                            if($item->type ===\App\Models\SchoolAccount::TYPE_CASH_ON_HAND){
                                                $operating_type = 'Cash on Hand';
                                                $pointer_class = 'bg-orange-500';
                                                $amount = getTotalAmountForCashInHand($item->id);
                                            }
                                            $currency_icon = $item->currency->symbol ?? $item->currency->code ?? '$';
                                            $formatted = ($amount < 0 ? '-'.$currency_icon : $currency_icon) . number_format(abs($amount), 2);


                                            $currencyCode = $item->currency->code ?? 'USD';

                                            // initialize buckets
                                            $totalsByCurrency[$currencyCode] ??= 0;
                                            $cashOnHandByCurrency[$currencyCode] ??= 0;

                                            if ($item->type === \App\Models\SchoolAccount::TYPE_CASH_ON_HAND) {
                                                // keep separate
                                                $cashOnHandByCurrency[$currencyCode] += $amount;
                                            } else {
                                                // normal accounts
                                                $totalsByCurrency[$currencyCode] += $amount;
                                            }

                                            $itemStateClass = $item->is_active === \App\Models\SchoolAccount::INACTIVE ? 'bg-green-600 hover:bg-green-700' : 'bg-red-500 hover:bg-red-700';
                                            $itemStateIcon = $item->is_active === \App\Models\SchoolAccount::INACTIVE ? 'shield-check' : 'shield-minus';
                                            $isDisabled = $item->is_active === \App\Models\SchoolAccount::INACTIVE ? 'line-through' : '';
                                            $pointer_class = $item->is_active === \App\Models\SchoolAccount::INACTIVE ? 'bg-red-500' : $pointer_class;
                                        @endphp

                                    <div class="group flex items-center justify-between p-3 rounded-lg bg-gray-50 relative overflow-hidden">
                                        <div class="flex items-center gap-3">
                                            <div class="w-3 h-3 rounded-full {{$pointer_class}}"></div>
                                            <div>
                                                <div class="font-medium text-sm {{ $isDisabled }}">{{$operating_type}}</div>
                                                <div class="text-xs text-gray-500">{{$item->account_show_name ?? $item->bank_name}}{{$item->account_number ? ' - ' . $item->account_number : ''}}</div>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <div class="font-mono font-medium {{ $isDisabled }}">
                                                @directcan('dashboard.view_bank_balances')
                                                    {{$formatted}}
                                                @else
                                                    ****
                                                @enddirectcan
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                <span class="inline-flex items-center justify-center rounded-md border px-2 py-0.5 text-xs font-medium w-fit whitespace-nowrap shrink-0 gap-1 transition-[color,box-shadow] overflow-hidden border-transparent {{$amount > 0 ? 'bg-green-100 text-green-700' : 'bg-orange-100 text-orange-700 '}}">
                                                    @if($amount > 0)
                                                        <i data-lucide="wifi" class="w-3 h-3 mr-1"></i>
                                                        Healthy
                                                    @else
                                                        <i data-lucide="triangle-alert" class="w-3 h-3 mr-1"></i>
                                                        Warning
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 flex items-center gap-2 z-10">
                                            <div data-id="{{ encrypt($item->id) }}" class="edit-account group-hover:translate-y-0 -translate-y-20 cursor-pointer w-[30px] h-[30px] bg-blue-600 hover:bg-blue-800 flex items-center justify-center text-white gap-1 transition-all duration-500 z-10 rounded-md">
                                                <i data-lucide="square-pen"  class="w-4 h-4"></i>
                                            </div>
                                            @if($operating_type === 'Bank Account')
                                                <div data-id="{{ encrypt($item->id) }}" class="edit-account-password group-hover:translate-y-0 -translate-y-20 cursor-pointer w-[30px] h-[30px] bg-sky-500 hover:bg-sky-600 flex items-center justify-center text-white gap-1 transition-all delay-75 duration-500 z-10 rounded-md">
                                                    <i data-lucide="lock-keyhole"  class="w-4 h-4"></i>
                                                </div>
                                                <form action="{{ route('schools.account.state.toggle') }}" method="POST">
                                                    @csrf
                                                    <input name="account_id" type="hidden" value="{{ encrypt($item->id) }}">
                                                    <button type="submit" class="toggle-account-state group-hover:translate-y-0 -translate-y-20 cursor-pointer w-[30px] h-[30px] {{ $itemStateClass }} flex items-center justify-center text-white gap-1 transition-all delay-100 duration-500 z-10 rounded-md">
                                                        <i data-lucide="{{$itemStateIcon}}"  class="w-4 h-4"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>

                                    </div>
                                    @endforeach
                                    {{-- <div class="flex items-center justify-between p-3 rounded-lg bg-gray-50">
                                        <div class="flex items-center gap-3">
                                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                                            <div>
                                                <div class="font-medium text-sm">Cash on Hand</div>
                                                <div class="text-xs text-gray-500">Physical Cash</div>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            @php
                                                $formatted_cash_in_hand = ($cash_in_hand < 0 ? '-$' : '$') . number_format(abs($cash_in_hand), 2);
                                            @endphp
                                            <div class="font-mono font-medium">
                                                @directcan('dashboard.view_bank_balances')
                                                    {{ $formatted_cash_in_hand }}
                                                @else
                                                    ****
                                                @enddirectcan
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                <span class="inline-flex items-center justify-center rounded-md border px-2 py-0.5 text-xs font-medium w-fit whitespace-nowrap shrink-0 gap-1 transition-[color,box-shadow] overflow-hidden border-transparent bg-green-100 text-green-700">
                                                    <i data-lucide="wifi" class="w-3 h-3 mr-1"></i>
                                                    Healthy
                                                </span>
                                            </div>
                                        </div>
                                    </div> --}}
                                    </div>
                                </div>
                            </div>
                        <div class="text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border-0 shadow-black/5 bg-gradient-to-br from-white to-blue-50/30">
                            <div class="grid auto-rows-min grid-rows-[auto_auto] items-start gap-1.5 px-6 pt-6 pb-4">
                                <h4 data-slot="card-title" class="leading-none flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <div class="p-2 bg-blue-100 rounded-lg">
                                            <i data-lucide="banknote" class="w-4 h-4 text-blue-600"></i>
                        </div>
                                        <div>
                                            <div class="font-semibold text-gray-900">Bank Account Balances</div>
                                            <div class="text-sm text-gray-500 mt-0.5">Current account standings</div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-sm text-gray-500">Total Balance</div>
                                        @php
                                            $netTotalsByCurrency = [];
                                            foreach ($totalsByCurrency as $currency => $total) {
                                                $cash = $cashOnHandByCurrency[$currency] ?? 0;
                                                $netTotalsByCurrency[$currency] = $total + $cash;
                                                }
                                                // dd($totalsByCurrency, $cashOnHandByCurrency, $netTotalsByCurrency);
                                        @endphp
                                        {{-- @php
                                            $total_balance = $total_usd+$cash_in_hand;
                                        @endphp --}}
                                        @directcan('dashboard.view_bank_balances')
                                            @foreach($netTotalsByCurrency as $key => $value)
                                            <div class="font-semibold text-sm {{ $value <= 0 ? 'text-red-600' : 'text-green-600' }}">{{ $key }}   {{number_format($value, 2)}}</div>
                                            @endforeach
                                        @else
                                            <div class="font-semibold text-sm text-green-600">
                                                ****
                                            </div>
                                        @enddirectcan
                                    </div>
                                </h4>
                            </div>
                            @directcan('dashboard.view_bank_balances')
                                <div class="px-6 pb-6 pt-0">
                                    <div class="h-[320px] w-full">
                                        <canvas id="accountsChart"></canvas>
                                    </div>
                                    <div class="flex items-center justify-center mt-4 pt-4 border-t border-gray-100">
                                        <div class="flex items-center gap-6 text-sm">
                                            <div class="flex items-center gap-2">
                                                <div class="w-3 h-3 bg-blue-600 rounded-lg"></div><span class="text-gray-600">Bank Accounts</span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <div class="w-3 h-3 bg-purple-600 rounded-lg"></div><span class="text-gray-600">Undeposited Funds</span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <div class="w-3 h-3 bg-orange-500 rounded-lg"></div><span class="text-gray-600">Cash on Hand</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @enddirectcan
                        </div>

                    </div>
                </div>
                @directcan('dashboard.access_transactions')
                    <div class="hidden accordion-content-holder" id="transactions" role="tabpanel" aria-labelledby="transactions-tab">
                        <div class="flex items-center justify-between mb-8">
                            <h3 class="font-semibold">All Transactions ({{$transactionCount}})</h3>
                        </div>
                        <div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border-0 shadow-black/5 mb-6">
                            <div class="pb-6 p-4">
                                <div class="flex flex-wrap justify-start items-center gap-4">
                                    <div class="flex-1 relative">
                                        <i data-lucide="search" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4"></i>
                                        <input id="searchTransactionsTable" type="search" class="placeholder:text-muted-foreground border-0 flex h-9 w-full min-w-[200px] rounded-md px-3 py-1 text-base bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 pl-10" placeholder="Search by amount, reference, student name..." value="" @disabled($transactionCount <= 0)>
                                    </div>
                                    <select name="time" id="timeSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[140px]" @disabled($transactionCount <= 0)>
                                        <option value="">All Time</option>
                                        <option value="today">Today</option>
                                        <option value="last 7 days">Last 7 Days</option>
                                        <option value="last 30 days">Last 30 Days</option>
                                    </select>

                                    <select name="bank" id="bankSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[140px]" @disabled($transactionCount <= 0)>
                                        <option value="">All Banks</option>
                                        @foreach(($banksAll ?? collect()) as $bank)
                                            @if($bank->type === \App\Models\SchoolAccount::TYPE_ACCOUNT && !empty($bank->account_show_name))
                                                <option value="{{ $bank->account_show_name }}">{{ $bank->account_show_name }}</option>
                                            @endif
                                        @endforeach
                                    </select>

                                    <select name="status" id="statusSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[140px]" @disabled($transactionCount <= 0)>
                                        <option value="">All Status</option>
                                        @foreach(($statuses ?? collect()) as $status)
                                            <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                                        @endforeach
                                    </select>

                                    <select name="currency" id="currencySelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[112px]" @disabled($transactionCount <= 0)>
                                        <option value="">All Currency</option>
                                        @foreach(($currencies ?? collect()) as $currency)
                                            <option value="{{ $currency->code }}">{{ strtoupper($currency->code) }}</option>
                                        @endforeach
                                    </select>

                                    <select name="methods" id="methodsSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[168px]" @disabled($transactionCount <= 0)>
                                        <option value="">All Methods</option>
                                        @foreach(($methods ?? collect()) as $method)
                                            <option value="{{ $method }}">{{ ucwords($method) }}</option>
                                        @endforeach
                                    </select>

                                    <button class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-8 rounded-md gap-1.5 px-2.5 export-dt" @disabled($transactionCount <= 0) data-target="#transactionsTable">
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
                                        <table id="transactionsTable">
                                            <thead>
                                                <tr>
                                                    <th>Date/Time</th>
                                                    <th>Bank Account</th>
                                                    <th>Amount</th>
                                                    <th>Currency</th>
                                                    <th>Method</th>
                                                    <th>Status</th>
                                                    <th>Student/ADM</th>
                                                    <th>Actor</th>
                                                    <th>Type</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                {{-- @foreach($transactions as $tx)
                                                    @php
                                                        $school = $tx->schools->first();
                                                        $account = $school?->accounts->where('account_number', $tx->account_number)->first();
                                                        $bankName = $account?->bank_name ?? $tx?->bank_name ?? '-';
                                                        $acc = $account?->account_number;
                                                        $maskedAcc = $acc ? ('****' . substr($acc, -4)) : '-';
                                                        $typeClass = strtolower($tx->type) === 'credit' ? 'success' : 'danger';
                                                        $statusClass = match (strtolower($tx->status)) {
                                                            'failed' => 'danger',
                                                            'allocated' => 'info',
                                                            default => 'success',
                                                        };
                                                    @endphp
                                                    <tr>
                                                        <td>
                                                            <div class="font-mono text-sm">
                                                                <div class="font-medium">{{ $tx->transacted_at?->format('Y-m-d')  }}</div>
                                                                <div class="text-gray-500">{{ $tx->transacted_at?->format('H:i:s') }}</div>
                                                            </div>
                                                        </td>
                                                        <td data-order="{{ $bankName }}" data-filter="{{ $bankName }}">
                                                            {{ $bankName }} - {{ $maskedAcc }}
                                                        </td>
                                                        <td data-order="{{ (float) $tx->amount }}" data-filter="{{ (float) $tx->amount }}" data-type="{{        strtolower($tx->type) }}">
                                                            <span class="font-mono font-medium">{{ strtoupper($tx->currency) === 'USD' ? '$' : strtoupper($tx->currency) . ' ' }}{{ number_format((float) $tx->amount, 2) }}</span>
                                                        </td>
                                                        <td>
                                                            <span class="simple-badge {{ strtoupper($tx->currency) === 'USD' ? 'success' : 'info' }}">{{ strtoupper($tx->currency) }}</span>
                                                        </td>
                                                        <td data-order="{{$tx->method}}" data-filter="{{$tx->method}}">
                                                            {{ ucwords($tx->method) }}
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
                                                                @if($tx->actor === \App\Models\Transaction::ACTOR_AUTOMATIC)
                                                                    <div class="w-4 h-4 bg-green-100 rounded-full flex items-center justify-center">
                                                                        <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                                                    </div>
                                                                    @else
                                                                        <div class="w-4 h-4 bg-orange-100 rounded-full flex items-center justify-center">
                                                                            <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                                                                        </div>
                                                                    @endif
                                                                <span class="text-sm text-gray-500">{{ ucfirst($tx->actor) }}</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <span class="simple-badge {{ $typeClass }}">{{ ucfirst($tx->type) }}</span>
                                                        </td>
                                                        <td>
                                                            <div class="action-btns">
                                                                <a href="#" class="view-link">
                                                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach --}}
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div id="transactionsTablePagination" class="pagination mt-5"></div>
                        </div>
                    </div>
                @enddirectcan
                @directcan('dashboard.access_income')
                <div class="hidden accordion-content-holder" id="income" role="tabpanel" aria-labelledby="income-tab">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="font-semibold flex items-center gap-2"><i data-lucide="plus" class="w-4 h-4 text-green-600"></i> Income Transactions ({{$transactionIncomeCount}})</h3>
                    </div>
                    <div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border-0 shadow-black/5 mb-6">
                        <div class="pb-6 p-4">
                            <div class="flex flex-wrap justify-start items-center gap-4">
                                <div class="flex-1 relative">
                                    <i data-lucide="search" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4"></i>
                                    <input id="searchIncomeTable" type="search" class="placeholder:text-muted-foreground border-0 flex h-9 w-full min-w-[200px] rounded-md px-3 py-1 text-base bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 pl-10" placeholder="Search by amount, reference, student name..." value="" @disabled($transactionIncomeCount <= 0)>
                                </div>
                                <select name="time" id="timeIncomeSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[140px]" @disabled($transactionIncomeCount <= 0)>
                                    <option value="">All Time</option>
                                    <option value="today">Today</option>
                                    <option value="last 7 days">Last 7 Days</option>
                                    <option value="last 30 days">Last 30 Days</option>
                                </select>

                                <select name="bank" id="bankIncomeSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[140px]" @disabled($transactionIncomeCount <= 0)>
                                    <option value="">All Banks</option>
                                    @foreach(($banksAll ?? collect()) as $bank)
                                        @if($bank->type === \App\Models\SchoolAccount::TYPE_ACCOUNT && !empty($bank->account_show_name))
                                            <option value="{{ $bank->account_show_name }}">{{ $bank->account_show_name }}</option>
                                        @endif
                                    @endforeach
                                </select>

                                <select name="status" id="statusIncomeSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[140px]" @disabled($transactionIncomeCount <= 0)>
                                    <option value="">All Status</option>
                                    @foreach(($statuses ?? collect()) as $status)
                                        <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>

                                <select name="currency" id="currencyIncomeSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[112px]" @disabled($transactionIncomeCount <= 0)>
                                    <option value="">All Currency</option>
                                    @foreach(($currencies ?? collect()) as $currency)
                                        <option value="{{ $currency->code }}">{{ strtoupper($currency->code) }}</option>
                                    @endforeach
                                </select>

                                <select name="methods" id="methodsIncomeSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[168px]" @disabled($transactionIncomeCount <= 0)>
                                    <option value="">All Methods</option>
                                    @foreach(($methods ?? collect()) as $method)
                                        <option value="{{ $method }}">{{ ucwords($method) }}</option>
                                    @endforeach
                                </select>

                                <button class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-8 rounded-md gap-1.5 px-2.5 export-dt" @disabled($transactionIncomeCount <= 0) data-target="#incomeTable">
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
                                    <table id="incomeTable">
                                        <thead>
                                            <tr>
                                                <th>Date/Time</th>
                                                <th>Bank Account</th>
                                                <th>Amount</th>
                                                <th>Currency</th>
                                                <th>Method</th>
                                                <th>Status</th>
                                                <th>Student/ADM</th>
                                                <th>Actor</th>
                                                <th>Type</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {{-- @foreach($transactionIncomeCount as $tx)
                                                @php
                                                    $school = $tx->schools->first();
                                                    $account = $school?->accounts->where('account_number', $tx->account_number)->first();
                                                    $bankName = $account?->bank_name ?? $tx?->bank_name ?? '-';
                                                    $acc = $account?->account_number;
                                                    $maskedAcc = $acc ? ('****' . substr($acc, -4)) : '-';
                                                    $typeClass = strtolower($tx->type) === 'credit' ? 'success' : 'danger';
                                                    $statusClass = match (strtolower($tx->status)) {
                                                        'failed' => 'danger',
                                                        'allocated' => 'info',
                                                        default => 'success',
                                                    };
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <div class="font-mono text-sm">
                                                            <div class="font-medium">{{ $tx->transacted_at?->format('Y-m-d')  }}</div>
                                                            <div class="text-gray-500">{{ $tx->transacted_at?->format('H:i:s') }}</div>
                                                        </div>
                                                    </td>
                                                    <td data-order="{{ $bankName }}" data-filter="{{ $bankName }}">
                                                        {{ $bankName }} - {{ $maskedAcc }}
                                                    </td>
                                                    <td data-order="{{ (float) $tx->amount }}" data-filter="{{ (float) $tx->amount }}" data-type="{{        strtolower($tx->type) }}">
                                                        <span class="font-mono font-medium">{{ strtoupper($tx->currency) === 'USD' ? '$' : strtoupper($tx->currency) . ' ' }}{{ number_format((float) $tx->amount, 2) }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="simple-badge {{ strtoupper($tx->currency) === 'USD' ? 'success' : 'info' }}">{{ strtoupper($tx->currency) }}</span>
                                                    </td>
                                                    <td data-order="{{$tx->method}}" data-filter="{{$tx->method}}">
                                                        {{ ucwords($tx->method) }}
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
                                                            @if($tx->actor === \App\Models\Transaction::ACTOR_AUTOMATIC)
                                                                <div class="w-4 h-4 bg-green-100 rounded-full flex items-center justify-center">
                                                                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                                                </div>
                                                                @else
                                                                    <div class="w-4 h-4 bg-orange-100 rounded-full flex items-center justify-center">
                                                                        <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                                                                    </div>
                                                                @endif
                                                            <span class="text-sm text-gray-500">{{ ucfirst($tx->actor) }}</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="simple-badge {{ $typeClass }}">{{ ucfirst($tx->type) }}</span>
                                                    </td>
                                                    <td>
                                                        <div class="action-btns">
                                                            <a href="#" class="view-link">
                                                                <i data-lucide="eye" class="w-4 h-4"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach --}}
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div id="incomeTablePagination" class="pagination mt-5"></div>
                    </div>
                </div>
                @enddirectcan
                @directcan('dashboard.access_expenses')
                <div class="hidden accordion-content-holder" id="expense" role="tabpanel" aria-labelledby="expense-tab">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="font-semibold flex items-center gap-2"><i data-lucide="minus" class="w-4 h-4 text-red-600"></i> Expense &amp; Withdrawals ({{$transactionExpenseCount}})</h3>
                    </div>
                    <div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border-0 shadow-black/5 mb-6">
                        <div class="pb-6 p-4">
                            <div class="flex flex-wrap justify-start items-center gap-4">
                                <div class="flex-1 relative">
                                    <i data-lucide="search" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4"></i>
                                    <input id="searchexpenseTable" type="search" class="placeholder:text-muted-foreground border-0 flex h-9 w-full min-w-[200px] rounded-md px-3 py-1 text-base bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 pl-10" placeholder="Search by amount, reference, student name..." value="" @disabled($transactionExpenseCount <= 0)>
                                </div>
                                <select name="time" id="timeDebitSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[140px]" @disabled($transactionExpenseCount <= 0)>
                                    <option value="">All Time</option>
                                    <option value="today">Today</option>
                                    <option value="last 7 days">Last 7 Days</option>
                                    <option value="last 30 days">Last 30 Days</option>
                                </select>

                                <select name="bank" id="bankDebitSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[140px]" @disabled($transactionExpenseCount <= 0)>
                                    <option value="">All Banks</option>
                                    @foreach(($banksAll ?? collect()) as $bank)
                                        @if(in_array($bank->type, [\App\Models\SchoolAccount::TYPE_ACCOUNT, \App\Models\SchoolAccount::TYPE_UNDEPOSITED_FUNDS], true) && !empty($bank->account_show_name))
                                            <option value="{{ $bank->account_show_name }}">{{ $bank->account_show_name }}</option>
                                        @endif
                                    @endforeach
                                </select>

                                <select name="status" id="statusDebitSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[140px]" @disabled($transactionExpenseCount <= 0)>
                                    <option value="">All Status</option>
                                    @foreach(($statuses ?? collect()) as $status)
                                        <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>

                                <select name="currency" id="currencyDebitSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[112px]" @disabled($transactionExpenseCount <= 0)>
                                    <option value="">All Currency</option>
                                    @foreach(($currencies ?? collect()) as $currency)
                                        <option value="{{ $currency->code }}">{{ strtoupper($currency->code) }}</option>
                                    @endforeach
                                </select>

                                <select name="methods" id="methodsDebitSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[168px]" @disabled($transactionExpenseCount <= 0)>
                                    <option value="">All Methods</option>
                                    @foreach(($methods ?? collect()) as $method)
                                        <option value="{{ $method }}">{{ ucwords($method) }}</option>
                                    @endforeach
                                </select>

                                <button class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-8 rounded-md gap-1.5 px-2.5 export-dt" @disabled($transactionExpenseCount <= 0) data-target="#expenseTable">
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
                                    <table id="expenseTable">
                                        <thead>
                                            <tr>
                                                <th>Date/Time</th>
                                                <th>Bank Account</th>
                                                <th>Amount</th>
                                                <th>Currency</th>
                                                <th>Method</th>
                                                <th>Status</th>
                                                <th>Student/ADM</th>
                                                <th>Actor</th>
                                                <th>Type</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {{-- @foreach($transactions->where('type',\App\Models\Transaction::DEBIT) as $tx)
                                                @php
                                                    $school = $tx->schools->first();
                                                    $account = $school?->accounts->where('account_number', $tx->account_number)->first();
                                                    $bankName = $account?->bank_name ?? $tx?->bank_name ?? '-';
                                                    $acc = $account?->account_number;
                                                    $maskedAcc = $acc ? ('****' . substr($acc, -4)) : '-';
                                                    $typeClass = strtolower($tx->type) === 'credit' ? 'success' : 'danger';
                                                    $statusClass = match (strtolower($tx->status)) {
                                                        'failed' => 'danger',
                                                        'allocated' => 'info',
                                                        default => 'success',
                                                    };
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <div class="font-mono text-sm">
                                                            <div class="font-medium">{{ $tx->transacted_at?->format('Y-m-d')  }}</div>
                                                            <div class="text-gray-500">{{ $tx->transacted_at?->format('H:i:s') }}</div>
                                                        </div>
                                                    </td>
                                                    <td data-order="{{ $bankName }}" data-filter="{{ $bankName }}">
                                                        {{ $bankName }} - {{ $maskedAcc }}
                                                    </td>
                                                    <td data-order="{{ (float) $tx->amount }}" data-filter="{{ (float) $tx->amount }}" data-type="{{        strtolower($tx->type) }}">
                                                        <span class="font-mono font-medium">{{ strtoupper($tx->currency) === 'USD' ? '$' : strtoupper($tx->currency) . ' ' }}{{ number_format((float) $tx->amount, 2) }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="simple-badge {{ strtoupper($tx->currency) === 'USD' ? 'success' : 'info' }}">{{ strtoupper($tx->currency) }}</span>
                                                    </td>
                                                    <td data-order="{{$tx->method}}" data-filter="{{$tx->method}}">
                                                        {{ ucwords($tx->method) }}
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
                                                            @if($tx->actor === \App\Models\Transaction::ACTOR_AUTOMATIC)
                                                                <div class="w-4 h-4 bg-green-100 rounded-full flex items-center justify-center">
                                                                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                                                </div>
                                                                @else
                                                                    <div class="w-4 h-4 bg-orange-100 rounded-full flex items-center justify-center">
                                                                        <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                                                                    </div>
                                                                @endif
                                                            <span class="text-sm text-gray-500">{{ ucfirst($tx->actor) }}</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="simple-badge {{ $typeClass }}">{{ ucfirst($tx->type) }}</span>
                                                    </td>
                                                    <td>
                                                        <div class="action-btns">
                                                            <a href="#" class="view-link">
                                                                <i data-lucide="eye" class="w-4 h-4"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach --}}
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div id="expenseTablePagination" class="pagination mt-5"></div>
                    </div>
                </div>
                @enddirectcan
                @directcan('dashboard.access_undeposited_funds')
                <div class="hidden accordion-content-holder" id="undepositedfunds" role="tabpanel" aria-labelledby="undepositedfunds-tab">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="font-semibold flex items-center gap-2"><i data-lucide="clock" class="w-4 h-4 text-orange-600"></i> Undeposited Funds</h3>
                        <div class="flex items-center gap-2 justify-between">
                            <a href="{{ route('schools.undeposited.manage.generated.codes', $school) }}" class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] bg-primary-foreground text-primary hover:bg-primary hover:text-primary-foreground h-8 rounded-md gap-1.5 px-2.5 border cursor-pointer">
                                <i data-lucide="qr-code" class="w-4 h-4 mr-2"></i>
                                Manage generated codes
                            </a>
                        <button id="undeposited-bankfunds" class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-md gap-1.5 px-2.5" disabled>
                            <i data-lucide="banknote" class="w-4 h-4 mr-2"></i>
                            Bank Funds <span class="selected"></span>
                        </button>
                        </div>
                    </div>
                    <div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border-0 shadow-black/5 mb-6">
                        <div class="pb-6 p-4">
                            <div class="flex flex-wrap justify-start items-center gap-4">
                                <div class="flex-1 relative">
                                    <i data-lucide="search" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4"></i>
                                    <input id="searchundepositedTable" type="search" class="placeholder:text-muted-foreground border-0 flex h-9 w-full min-w-[200px] rounded-md px-3 py-1 text-base bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 pl-10" placeholder="Search by amount, reference, student name..." value="" @disabled($transactionUndepositedCount <= 0)>
                                </div>
                                <select name="time" id="timeUndepositedSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[140px]" @disabled($transactionUndepositedCount <= 0)>
                                    <option value="">All Time</option>
                                    <option value="today">Today</option>
                                    <option value="last 7 days">Last 7 Days</option>
                                    <option value="last 30 days">Last 30 Days</option>
                                </select>

                                <select name="bank" id="bankUndepositedSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[140px]" @disabled($transactionUndepositedCount <= 0)>
                                    <option value="">All Banks</option>
                                    @foreach(($undepositedAccounts ?? collect()) as $bank)
                                        <option value="{{ $bank->id }}">{{ $bank->account_show_name ?? '-' }}</option>
                                    @endforeach
                                </select>

                                <select name="status" id="statusUndepositedSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[140px]" @disabled($transactionUndepositedCount <= 0)>
                                    <option value="">All Status</option>
                                    <option value="undeposited">Undeposited</option>
                                    <option value="ready">Ready</option>
                                    <option value="deposited">Deposited</option>
                                </select>

                                <select name="currency" id="currencyUndepositedSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[112px]" @disabled($transactionUndepositedCount <= 0)>
                                    <option value="">All Currency</option>
                                    @foreach(($currencies ?? collect()) as $currency)
                                        <option value="{{ $currency->code }}">{{ strtoupper($currency->code) }}</option>
                                    @endforeach
                                </select>

                                <button class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-8 rounded-md gap-1.5 px-2.5 export-dt" @disabled($transactionUndepositedCount <= 0) data-target="#undepositedfundsTable">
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
                                    <table id="undepositedfundsTable">
                                        <thead>
                                            <tr>
                                                <th class="no-sort">
                                                    <input type="checkbox" name="check_all" class="check-all w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded-[4px] focus:ring-0 disabled:pointer-events-none disabled:opacity-50" @disabled($transactionUndepositedCount <= 0)>
                                                </th>
                                                <th>Date/Time</th>
                                                <th>Bank Account</th>
                                                <th>Amount</th>
                                                <th>Currency</th>
                                                <th>Student/ADM</th>
                                                <th>Status</th>
                                                <th>Ref</th>
                                                <th class="no-sort">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div id="undepositedfundsTablePagination" class="pagination mt-5"></div>
                    </div>
                </div>
                @enddirectcan
            </div>

        </div>
    </div>
</div>


<div id="bankFundModal" tabindex="-1" aria-hidden="true" class="so-modal hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-lg shadow-sm">
            <!-- Modal header -->
            <div class="flex items-start justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    <div class="inline-flex gap-1 items-center">
                        <i data-lucide="banknote" class="w-5 h-5 text-blue-600"></i>
                        Bank Funds - Create Deposit
                    </div>
                    <div class="text-muted-foreground text-sm font-normal">Review selected deposits and generate a banking code for this transaction.</div>
                </h3>
                <button type="button" class="closebankFundModal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                    <i data-lucide="X" class="w-5 h-5"></i>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <form class="p-4 md:p-5 space-y-6" method="POST" action="#">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
                        <div class="text-sm text-blue-700 mb-1">Total Deposits</div>
                        <div id="totalDeposits" class="text-2xl font-semibold text-blue-900">3</div>
                    </div>
                    <div class="p-4 bg-green-50 rounded-lg border border-green-200">
                        <div class="text-sm text-green-700 mb-1">Total Amount</div>
                        <div id="totalAmount" class="text-2xl font-semibold text-green-900 font-mono">$890.00</div>
                    </div>
                </div>
                <div>
                    <h3 class="font-semibold mb-3">Selected Deposits</h3>
                    <div class="table-holder">
                        <div class="overflow-x-auto">
                            <div class="relative w-full overflow-x-auto">
                                <table id="selectedUndepositedFundsTable">
                                    <thead>
                                        <tr>
                                            <th>Date/Time</th>
                                            <th>Student</th>
                                            <th>Account Type</th>
                                            <th>Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody id="selectedUndepositedFundsTbody"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="generateCodeHolder" class="p-6 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300 text-center">
                    <i data-lucide="banknote" class="w-12 h-12 text-gray-400 mx-auto mb-3"></i>
                    <p class="text-gray-600 mb-4">Click "Generate Banking Code" to create a reference code for this deposit.</p>
                    <button id="generateCode" type="button" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] bg-primary text-primary-foreground hover:bg-primary/90 h-9 px-3 py-2 gap-2">
                        <i data-lucide="banknote" class="w-4 h-4"></i>
                        Generate Banking Code
                    </button>
                </div>

                <div id="generatedCodeHolder" class="p-6 bg-gradient-to-br from-green-50 to-emerald-50 rounded-lg border-2 border-green-300 hidden">
                    <div class="flex items-start gap-3 mb-4">
                        <div class="p-2 bg-green-600 rounded-lg">
                            <i data-lucide="check" class="w-5 h-5 text-white"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-green-900">Banking Code Generated</h4>
                            <p class="text-sm text-green-700 mt-1">Use this code to reference this deposit after banking the funds.</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 p-4 bg-white rounded-lg border border-green-200">
                        <div class="flex-1">
                            <div class="text-sm text-gray-600 mb-1">Banking Reference Code</div>
                            <div id="referenceCode" class="text-2xl font-mono font-semibold text-gray-900 tracking-wider">BNK-20251125-W8BTL</div>
                        </div>
                        <button type="button" id="copyGeneratedCode" class="justify-center whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-8 rounded-md px-2.5 flex items-center gap-2">
                            <div class="icon">
                                <i data-lucide="copy" class="w-4 h-4"></i>
                            </div>
                            <span class="text">Copy</span>
                        </button>
                    </div>
                    <div class="flex items-start gap-2 mt-4 p-3 bg-amber-50 rounded-lg border border-amber-200">
                        <i data-lucide="circle-alert" class="w-4 h-4 text-amber-600 mt-0.5 flex-shrink-0"></i>
                        <p class="text-sm text-amber-800"><strong>Important:</strong> Save this code before closing. You'll need it to confirm the deposit after the funds are banked.</p>
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <div id="generatedCodeText" class="text-sm text-gray-500 flex justify-center items-center">Generate a code to proceed with banking</div>
                    <button type="button" class="closebankFundModal block items-center border bg-background text-foreground hover:bg-accent hover:text-accent-foreground focus:ring-4 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="addSchoolAccountsModal" tabindex="-1" aria-hidden="true" class="so-modal hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-lg shadow-sm">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    Add New Account
                    <div class="text-muted-foreground text-sm font-normal">Create a new financial account for tracking transactions</div>
                </h3>
                <button type="button" class="closeAddSchoolAccountsModal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                    <i data-lucide="X" class="w-5 h-5"></i>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <form class="p-4 md:p-5" method="POST" action="{{ route('schools.accounts.store') }}">
                @csrf
                <div class="grid gap-4 mb-4 grid-cols-2">
                    <input type="hidden" name="school_id" value="{{ encrypt($school->id) }}">
                    <div class="col-span-2">
                        <label for="account_type" class="block mb-2 text-sm font-medium text-gray-900">Account Type <span class="text-red-500">*</span></label>
                        <select id="account_type" name="account_type" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:border-blue-600 block w-full p-2.5" required>
                            <option value="">--Select an option--</option>
                            @foreach([\App\Models\SchoolAccount::TYPE_ACCOUNT, \App\Models\SchoolAccount::TYPE_UNDEPOSITED_FUNDS, \App\Models\SchoolAccount::TYPE_CASH_ON_HAND] as $t)
                            <option value="{{ $t }}">{{ ucwords($t) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="item bank-funds-holder col-span-2 mb-4 hidden">
                        <div class="grid gap-4 grid-cols-1">
                            <hr class="">
                            <div class="">
                                <label for="bank_account_name" class="block mb-2 text-sm font-medium text-gray-900">Bank Name <span class="text-red-500">*</span>
                                </label>
                                <input type="bank_account_name" name="bank_account_name" id="bank_account_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" placeholder="e.g. FBC Bank" required>
                            </div>
                            <div class="">
                                <label for="bank_diplay_name" class="block mb-2 text-sm font-medium text-gray-900">Account Display Name <span class="text-red-500">*</span>
                                </label>
                                <input type="bank_diplay_name" name="bank_diplay_name" id="bank_diplay_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" placeholder="e.g. FBC SDC Funds NOTRO" required>
                            </div>
                            <div class="">
                                <label for="bank_account_no" class="block mb-2 text-sm font-medium text-gray-900">Account Number <span class="text-red-500">*</span>
                                </label>
                                <input type="bank_account_no" name="bank_account_no" id="bank_account_no" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" placeholder="e.g. 8232123223" required>
                            </div>
                            <div class="">
                                <label for="bank_account_password" class="block mb-2 text-sm font-medium text-gray-900">Account Password
                                </label>
                                <input type="text" name="bank_account_password" id="bank_account_password" class="optional-field bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" placeholder="e.g. 123456789">
                            </div>
                            <div class="">
                                <label for="bank_currency" class="block mb-2 text-sm font-medium text-gray-900">Currency <span class="text-red-500">*</span></label>
                                <select id="bank_currency" name="bank_currency" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:border-blue-600 block w-full p-2.5" required>
                                    <option value="">--Select an option--</option>
                                    @foreach($currencies as $t)
                                        <option value="{{ $t->id }}">{{ strtoupper($t->code) }} - {{ $t->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="">
                                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 text-sm"><p class="text-blue-900"><strong>Bank Accounts</strong>   track funds held in financial institutions. Schools often maintain separate accounts for different departments and currencies.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="item undeposited-funds-holder col-span-2 mb-4 hidden">
                        <div class="grid gap-4 grid-cols-1">
                            <hr class="">
                            <div class="">
                                <label for="undeposited_account_name" class="block mb-2 text-sm font-medium text-gray-900">Account Display Name <span class="text-red-500">*</span>
                                </label>
                                <input type="undeposited_account_name" name="undeposited_account_name" id="undeposited_account_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" placeholder="e.g. SDC Department" required>
                            </div>
                            <div class="">
                                <label for="undeposited_currency" class="block mb-2 text-sm font-medium text-gray-900">Currency <span class="text-red-500">*</span></label>
                                <select id="undeposited_currency" name="undeposited_currency" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:border-blue-600 block w-full p-2.5" required>
                                    <option value="">--Select an option--</option>
                                    @foreach($currencies as $t)
                                    <option value="{{ $t->id }}">{{ strtoupper($t->code) }} - {{ $t->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="">
                                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 text-sm"><p class="text-blue-900"><strong>Undeposited Funds</strong> track cash collected before banking. Each department may maintain separate undeposited funds for accurate reconciliation.</p></div>
                            </div>
                        </div>
                    </div>
                    <div class="item cash-in-hand-funds-holder col-span-2 mb-4 hidden">
                        <div class="grid gap-4 grid-cols-1">
                            <hr class="">
                            <div class="">
                                <label for="cash_account_name" class="block mb-2 text-sm font-medium text-gray-900">Account Display Name<span class="text-red-500">*</span>
                                </label>
                                <input type="cash_account_name" name="cash_account_name" id="cash_account_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" placeholder="e.g. SDC Department" required>
                            </div>
                            <div class="">
                                <label for="cash_currency" class="block mb-2 text-sm font-medium text-gray-900">Currency <span class="text-red-500">*</span></label>
                                <select id="cash_currency" name="cash_currency" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:border-blue-600 block w-full p-2.5" required>
                                    <option value="">--Select an option--</option>
                                    @foreach($currencies as $t)
                                    <option value="{{ $t->id }}">{{ strtoupper($t->code) }} - {{ $t->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="">
                                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 text-sm"><p class="text-blue-900"><strong>Cash in Hand</strong>  tracks petty cash and walk-in payments. Different departments can manage their own cash independently.</p></div>
                            </div>
                        </div>
                    </div>
                    <hr class="col-span-2">


                </div>
                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" class="closeAddSchoolAccountsModal block items-center border bg-background text-foreground hover:bg-accent hover:text-accent-foreground focus:ring-4 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Cancel
                    </button>

                    <button type="submit" class="text-white block items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Create Account
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="editBankModal" tabindex="-1" aria-hidden="true" class="so-modal hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-lg shadow-sm">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    Edit Account
                    <div class="text-muted-foreground text-sm font-normal">Edit financial account's name</div>
                </h3>
                <button type="button" class="closeEditBankModal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                    <i data-lucide="X" class="w-5 h-5"></i>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <form class="p-4 md:p-5" method="POST" action="{{ route('schools.account.update') }}">
                @csrf
                <div class="append-fields grid gap-4 grid-cols-1 mb-4">

                </div>

                <hr class="mb-4">


                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">

                    <button type="button" class="closeEditBankModal block items-center border bg-background text-foreground hover:bg-accent hover:text-accent-foreground focus:ring-4 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Cancel
                    </button>

                    <button type="submit" class="text-white block items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="editBankPasswordModal" tabindex="-1" aria-hidden="true" class="so-modal hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-lg shadow-sm">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    Change Account Password
                    <div class="text-muted-foreground text-sm font-normal">Edit financial account's password</div>
                </h3>
                <button type="button" class="closeEditBankPasswordModal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                    <i data-lucide="X" class="w-5 h-5"></i>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <form class="p-4 md:p-5" method="POST" action="{{ route('schools.account.password.update') }}">
                @csrf
                <input type="hidden" name="account_id" id="edit_bank_password_account_id" value="">
                <div class="">
                    <label for="bank_account_password" class="block mb-2 text-sm font-medium text-gray-900">New Account Password <span class="text-red-500">*</span>
                    </label>
                    <input type="password" name="bank_account_password" id="bank_account_password" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" placeholder="e.g. 123456789" required>
                </div>

                <hr class="my-4">


                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">

                    <button type="button" class="closeEditBankPasswordModal block items-center border bg-background text-foreground hover:bg-accent hover:text-accent-foreground focus:ring-4 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Cancel
                    </button>

                    <button type="submit" class="text-white block items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="syncBankApiModal" tabindex="-1" aria-hidden="true" class="so-modal hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <div class="relative bg-white rounded-lg shadow-sm">
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    Sync Bank API
                    <div class="text-muted-foreground text-sm font-normal">Optional date range (defaults to last 7 days)</div>
                </h3>
                <button type="button" class="closeSyncBankApiModal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                    <i data-lucide="X" class="w-5 h-5"></i>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <form class="p-4 md:p-5" method="POST" action="{{ route('schools.accounts.sync-bank-api', ['school' => $school->id]) }}">
                @csrf
                <div class="grid gap-4 grid-cols-1 md:grid-cols-2 mb-4">
                    <div>
                        <label for="sync_start_date" class="block mb-2 text-sm font-medium text-gray-900">Start Date</label>
                        <input type="date" name="start_date" id="sync_start_date" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5">
                    </div>
                    <div>
                        <label for="sync_end_date" class="block mb-2 text-sm font-medium text-gray-900">End Date</label>
                        <input type="date" name="end_date" id="sync_end_date" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5">
                    </div>
                </div>
                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" class="closeSyncBankApiModal block items-center border bg-background text-foreground hover:bg-accent hover:text-accent-foreground focus:ring-4 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Cancel
                    </button>
                    <button type="submit" class="text-white block items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Sync
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- details drawer component -->
<div id="detailsDrawer" class="so-drawer fixed top-0 right-0 z-40 h-screen p-4 overflow-y-auto transition-transform translate-x-full bg-white min-w-[95vw] lg:min-w-[800px]" tabindex="-1" aria-labelledby="drawer-right-label">
    <div class="flex items-start justify-between pb-4 border-b rounded-t border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">
            Deposit Details
            <div class="text-muted-foreground text-xs font-normal">Student: <span class="udf-student-name">—</span> - <span class="udf-student-adm">—</span></div>
        </h3>
        <button type="button" class="closeDetailsDrawer text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
            <i data-lucide="X" class="w-5 h-5"></i>
            <span class="sr-only">Close drawer</span>
        </button>
    </div>
    <div class="space-y-6 py-10">
        <div class="max-w-md mx-auto">
            <div class="bg-white rounded-lg border border-gray-200 divide-y divide-gray-100">
                <div class="p-5 space-y-3">
                    <div class="flex items-center justify-between pb-1">
                        <span class="text-sm text-gray-600">Amount</span><span class="font-mono text-xl font-semibold text-gray-900 udf-amount">—</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Currency</span><span class="text-sm font-medium text-gray-900 udf-currency">—</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Date</span><span class="text-sm font-medium text-gray-900 udf-date">—</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Account Type</span><span class="text-sm font-medium text-gray-900 udf-account-type">—</span>
                    </div>
                </div>
                <div class="p-5">
                    <div class="mb-2.5 text-sm font-medium text-gray-600">Student Details</div>
                    <div class="space-y-1.5">
                        <div class="text-sm font-medium text-gray-900 udf-student-name">—</div>
                        <div class="font-mono text-sm text-gray-600 udf-student-adm">—</div>
                    </div>
                </div>
                <div class="p-5 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Payment Method</span><span class="text-sm font-medium text-gray-900 udf-method">—</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Collected By</span><span class="text-sm font-medium text-gray-900 udf-collected">—</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Status</span>
                        <span class="status-badge warning udf-status">undeposited</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Reference</span><span class="font-mono text-sm font-medium text-gray-900 udf-reference">—</span>
                    </div>
                </div>
            </div>
            <div class="mt-5 space-y-2.5">
                <button class="udf-bank-btn inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive text-primary-foreground h-9 py-2 px-3 w-full bg-green-600 hover:bg-green-700 hidden">
                    <i data-lucide="banknote" class="w-4 h-4 mr-2"></i>
                    Bank Funds
                </button>
                <button class="udf-receipt-btn inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive border bg-background text-foreground hover:bg-accent hover:text-accent-foreground dark:bg-input/30 dark:border-input dark:hover:bg-input/50 h-9 px-4 py-2 w-full">Generate Receipt</button>
            </div>
        </div>

    </div>
</div>
@endsection
@section('JS')
<!-- Jquery CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<!-- ChartJS CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Datatable JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.21/js/jquery.dataTables.min.js" integrity="sha512-BkpSL20WETFylMrcirBahHfSnY++H2O1W+UnEEO4yNIl+jI2+zowyoGJpbtk6bx97fBXf++WJHSSK2MV4ghPcg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<!-- Datatables Buttons  -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

<script>
    $(function() {
        const tnxColumns = [{
                data: 'date_time'
            }
            , {
                data: 'bank_account'
            }
            , {
                data: 'amount'
            }
            , {
                data: 'currency'
            }
            , {
                data: 'method'
            }
            , {
                data: 'status'
            }
            , {
                data: 'reference'
            }
            , {
                data: 'actor'
            }
            , {
                data: 'type'
            }
            , {
                data: 'action'
                , name: 'action'
                , orderable: false
            , }
        ];

        const incomeColumns = [{
                data: 'date_time'
            }
            , {
                data: 'bank_account'
            }
            , {
                data: 'amount'
            }
            , {
                data: 'currency'
            }
            , {
                data: 'method'
            }
            , {
                data: 'status'
            }
            , {
                data: 'reference'
            }
            , {
                data: 'actor'
            }
            , {
                data: 'type'
            }
            , {
                data: 'action'
                , name: 'action'
                , orderable: false
            , }
        ];

        const expenseColumns = [{
                data: 'date_time'
            }
            , {
                data: 'bank_account'
            }
            , {
                data: 'amount'
            }
            , {
                data: 'currency'
            }
            , {
                data: 'method'
            }
            , {
                data: 'status'
            }
            , {
                data: 'reference'
            }
            , {
                data: 'actor'
            }
            , {
                data: 'type'
            }
            , {
                data: 'action'
                , name: 'action'
                , orderable: false
            , }
        ];

        const undepositedFundColumns = [{
                data: 'checkbox_select'
            }
            , {
                data: 'date_time'
            }
            , {
                data: 'bank_account'
            }
            , {
                data: 'amount'
            }
            , {
                data: 'currency'
            }
            , {
                data: 'reference'
            }
            , {
                data: 'status'
            }
            , {
                data: 'ref'
            }
            , {
                data: 'action'
                , name: 'action'
                , orderable: false
            , }
        ];
        let transactionsTable, incomeTable, expenseTable, undepositedFundsTable;
        document.querySelectorAll('.accordion-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const type = btn.dataset.type;
                if (type === 'overview') {
                    setTimeout(() => {
                        renderAccountsChart();
                    }, 200); // small delay ensures tab content is visible
                } else if (type === 'transactions') {
                    if (transactionsTable) {
                        transactionsTable.destroy();
                    }
                    transactionsTable = formTable(type, '#transactionsTable', tnxColumns, '#timeSelect');
                } else if (type === 'income') {
                    if (incomeTable) {
                        incomeTable.destroy();
                    }
                    incomeTable = formTable(type, '#incomeTable', incomeColumns, '#timeIncomeSelect');
                }
                else if (type === 'expense') {
                    if (expenseTable) {
                        expenseTable.destroy();
                    }
                    expenseTable = formTable(type, '#expenseTable', expenseColumns, '#timeDebitSelect');
                }
                else if (type === 'undepositedfunds') {
                    if (undepositedFundsTable) {
                        undepositedFundsTable.destroy();
                    }
                    undepositedFundsTable = formTable(type, '#undepositedfundsTable', undepositedFundColumns, '#timeUndepositedSelect');
                }
            });
        });
        $(window).on('load', function() {
            if (!$("#overview").hasClass('hidden')) {
                renderAccountsChart();
            }
        });

        let searchTimeout;
        $(document).on('input', '#searchTransactionsTable', function (e) {
            e.preventDefault();
            clearTimeout(searchTimeout);

            const query = this.value.trim();
            searchTimeout = setTimeout(() => {
                transactionsTable.search(query).draw();
            }, 250);
        });

        // 🎯 Status filter
        $('#statusSelect').on('change', function () {
            let val = transactionsTable.column(5).search(this.value).draw();
        });

        // 🎯 Currency filter
        $('#currencySelect').on('change', function () {
            let val = transactionsTable.column(3).search(this.value).draw();
        });

        // 🎯 Methods filter
        $('#methodsSelect').on('change', function () {
            let val = transactionsTable.column(4).search(this.value).draw();
        });

        // 🎯 Methods filter
        $('#bankSelect').on('change', function () {
            let val = transactionsTable.column(1).search(this.value).draw();
        });


        $(document).on('input', '#searchIncomeTable', function (e) {
            e.preventDefault();
            clearTimeout(searchTimeout);

            const query = this.value.trim();
            searchTimeout = setTimeout(() => {
                incomeTable.search(query).draw();
            }, 250);
        });

        // 🎯 Status filter
        $('#statusIncomeSelect').on('change', function () {
            let val = incomeTable.column(5).search(this.value).draw();
        });

        // 🎯 Currency filter
        $('#currencyIncomeSelect').on('change', function () {
            let val = incomeTable.column(3).search(this.value).draw();
        });

        // 🎯 Methods filter
        $('#methodsIncomeSelect').on('change', function () {
            let val = incomeTable.column(4).search(this.value).draw();
        });

        // 🎯 Methods filter
        $('#bankIncomeSelect').on('change', function () {
            let val = incomeTable.column(1).search(this.value).draw();
        });


        $(document).on('input', '#searchexpenseTable', function (e) {
            e.preventDefault();
            clearTimeout(searchTimeout);

            const query = this.value.trim();
            searchTimeout = setTimeout(() => {
                expenseTable.search(query).draw();
            }, 250);
        });

        // 🎯 Status filter
        $('#statusDebitSelect').on('change', function () {
            let val = expenseTable.column(5).search(this.value).draw();
        });

        // 🎯 Currency filter
        $('#currencyDebitSelect').on('change', function () {
            let val = expenseTable.column(3).search(this.value).draw();
        });

        // 🎯 Methods filter
        $('#methodsDebitSelect').on('change', function () {
            let val = expenseTable.column(4).search(this.value).draw();
        });

        // 🎯 Methods filter
        $('#bankDebitSelect').on('change', function () {
            let val = expenseTable.column(1).search(this.value).draw();
        });

        // // 🎯 Time filter (custom)
        // $('#timeDebitSelect').on('change', function () {
        //     const value = this.value;

        //     // remove previous time filters
        //     $.fn.dataTable.ext.search = $.fn.dataTable.ext.search.filter(f => !f._timeFilter);
        //     if (value) {;
        //         const timeFilter = function (settings, rowData, dataIndex) {
        //             // get the row node and read the date & time from your cells
        //             const rowNode = expenseTable.row(dataIndex).node();

        //             if (!rowNode) return true;

        //             const dateText = $(rowNode).find('td').eq(0).find('.font-medium').first().text().trim(); // e.g. 2024-08-19
        //             const timeText = $(rowNode).find('td').eq(0).find('.text-gray-500').first().text().trim(); // e.g. 14:32:18

        //             // Build an ISO datetime to avoid locale parsing issues
        //             let dt;
        //             if (dateText && timeText) {
        //                 dt = new Date(dateText + 'T' + timeText);
        //             } else if (dateText) {
        //                 dt = new Date(dateText);
        //             } else {
        //                 return false;
        //             }

        //             if (isNaN(dt.getTime())) return false;

        //             const now = new Date();
        //             const startOfToday = new Date(now.getFullYear(), now.getMonth(), now.getDate());

        //             if (value === 'today') {
        //                 return dt >= startOfToday && dt < (startOfToday.getTime() + 24 * 3600 * 1000);
        //             } else if (value === 'last 7 days') {
        //                 const past = new Date();
        //                 past.setDate(now.getDate() - 7);
        //                 return dt >= past;
        //             } else if (value === 'last 30 days') {
        //                 const past = new Date();
        //                 past.setDate(now.getDate() - 30);
        //                 return dt >= past;
        //             }
        //             return true;
        //         };

        //         // tag & push
        //         timeFilter._timeFilter = true;
        //         $.fn.dataTable.ext.search.push(timeFilter);

        //     }

        //     expenseTable.draw();
        // });

        $(document).on('input', '#searchundepositedTable', function (e) {
            e.preventDefault();
            clearTimeout(searchTimeout);

            const query = this.value.trim();
            searchTimeout = setTimeout(() => {
                undepositedFundsTable.search(query).draw();
            }, 250);
        });

        // 🎯 Status filter
        $('#statusUndepositedSelect').on('change', function () {
            undepositedFundsTable.ajax.reload();
        });

        // 🎯 Currency filter
        $('#currencyUndepositedSelect').on('change', function () {
            undepositedFundsTable.ajax.reload();
        });

        // 🎯 Methods filter
        $('#bankUndepositedSelect').on('change', function () {
            undepositedFundsTable.ajax.reload();
        });



        $('#timeSelect').on('change', function () {
            transactionsTable.ajax.reload();
        });
        $('#timeIncomeSelect').on('change', function () {
            incomeTable.ajax.reload();
        });
        $('#timeDebitSelect').on('change', function () {
            expenseTable.ajax.reload();
        });
        $('#timeUndepositedSelect').on('change', function () {
            undepositedFundsTable.ajax.reload();
        });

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


        // Check/Uncheck all checkboxes (persist across pages for undeposited table)
        $(document).on('change', '.check-all', function () {
            const isChecked = this.checked;
            const $table = $(this).closest('table');

            // Only special-handle undeposited table
            if ($table.attr('id') !== 'undepositedfundsTable') {
            $table.find('.check-single').prop('checked', isChecked);
                updateCheckedCount($table);
                return;
            }

            $table.find('.check-single').each(function () {
                const $cb = $(this);
                if ($cb.is(':disabled')) {
                    return;
                }
                const id = String($cb.val());
                const currency = String($cb.data('currency') || '').toUpperCase();
                const amount = parseFloat($cb.data('amount') || 0);
                const accountId = String($cb.data('account-id') || '');
                const status = String($cb.data('status') || '').toLowerCase();
                if (status && status !== "{{ \App\Models\SchoolUndepositedFund::STATUS_UNDEPOSITED }}") {
                    $cb.prop('checked', false);
                    selectedUndepositedIds.delete(id);
                    return;
                }

                if (isChecked) {
                    // Enforce same currency
                    if (selectedUndepositedCurrency && currency && currency !== selectedUndepositedCurrency) {
                        $cb.prop('checked', false);
                        return;
                    }
                    if (!selectedUndepositedCurrency && currency) {
                        selectedUndepositedCurrency = currency;
                    }
                    selectedUndepositedIds.set(id, { currency, amount, accountId });
                    $cb.prop('checked', true);
                } else {
                    selectedUndepositedIds.delete(id);
                    $cb.prop('checked', false);
                }
            });

            if (selectedUndepositedIds.size === 0) {
                selectedUndepositedCurrency = null;
            }

            updateCheckedCount($table);
        });

        // Handle individual checkbox changes
        $(document).on('change', '.check-single', function () {
            const $cb = $(this);
            const $table = $cb.closest('table');

            // Only special-handle undeposited table
            if ($table.attr('id') !== 'undepositedfundsTable') {
            const $checkAll = $table.find('.check-all');
            const $allCheckboxes = $table.find('.check-single');
            const $checkedCheckboxes = $allCheckboxes.filter(':checked');
            if ($checkedCheckboxes.length === $allCheckboxes.length) {
                    $checkAll.prop('checked', true).prop('indeterminate', false);
            } else if ($checkedCheckboxes.length > 0) {
                    $checkAll.prop('checked', false).prop('indeterminate', true);
            } else {
                    $checkAll.prop('checked', false).prop('indeterminate', false);
                }
                updateCheckedCount($table);
                return;
            }

            const id = String($cb.val());
            const currency = String($cb.data('currency') || '').toUpperCase();
            const amount = parseFloat($cb.data('amount') || 0);
            const accountId = String($cb.data('account-id') || '');

            if ($cb.is(':checked')) {
                if (selectedUndepositedCurrency && currency && currency !== selectedUndepositedCurrency) {
                    $cb.prop('checked', false);
                    showToast('error', `You can only bank one currency at a time. Selected: ${selectedUndepositedCurrency}, tried: ${currency}`);
                } else {
                    if (!selectedUndepositedCurrency && currency) {
                        selectedUndepositedCurrency = currency;
                    }
                    selectedUndepositedIds.set(id, { currency, amount, accountId });
                }
            } else {
                selectedUndepositedIds.delete(id);
                if (selectedUndepositedIds.size === 0) {
                    selectedUndepositedCurrency = null;
                }
            }

            // Update check-all state for visible rows
            const $checkAll = $table.find('.check-all');
            const $all = $table.find('.check-single');
            const $checked = $table.find('.check-single:checked');
            if ($all.length && $checked.length === $all.length) {
                $checkAll.prop('checked', true).prop('indeterminate', false);
            } else if ($checked.length > 0) {
                $checkAll.prop('checked', false).prop('indeterminate', true);
            } else {
                $checkAll.prop('checked', false).prop('indeterminate', false);
            }

            updateCheckedCount($table);
        });

        const bankFundModalEl = document.getElementById('bankFundModal');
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
        const bankFundModal = new Modal(bankFundModalEl, options, instanceOptions);



        const addAccountModalEl = document.getElementById('addSchoolAccountsModal');
        const addAccountModal = new Modal(addAccountModalEl, options, instanceOptions);


        const editAccountModalEl = document.getElementById('editBankModal');
        const editAccountModal = new Modal(editAccountModalEl, options, instanceOptions);

        const editAccountPasswordModalEl = document.getElementById('editBankPasswordModal');
        const editAccountPasswordModal = new Modal(editAccountPasswordModalEl, options, instanceOptions);

        const syncBankApiModalEl = document.getElementById('syncBankApiModal');
        const syncBankApiModal = new Modal(syncBankApiModalEl, options, instanceOptions);


        $(document).on('click', '.edit-account', function (e) {
            e.preventDefault();
            let id = $(this).data('id');


            $.ajax({
                type: "POST",
                url: "{{ route('schools.account.details') }}",
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id
                },
                dataType: "JSON",
                success: function (response) {
                    let bank_html = `
                        <div class="">
                            <label for="edit_bank_account_name" class="block mb-2 text-sm font-medium text-gray-900">Bank Name <span class="text-red-500">*</span>
                            </label>
                            <input type="edit_bank_account_name" name="edit_bank_account_name" value="${response.bank_name}" id="edit_bank_account_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" placeholder="e.g. FBC Bank" required>
                        </div>
                    `;
                    if(response.bank_name == null || response.bank_name == ""){
                        bank_html = '';
                    }
                    let html = `
                    <input type="hidden" name="account_id" value="${id}">

                    ${bank_html}
                    <div class="">
                        <label for="edit_bank_diplay_name" class="block mb-2 text-sm font-medium text-gray-900">Account Display Name <span class="text-red-500">*</span>
                        </label>
                        <input type="edit_bank_diplay_name" name="edit_bank_diplay_name" value="${response.show_name}" id="edit_bank_diplay_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" placeholder="e.g. FBC SDC Funds NOTRO" required>
                    </div>
                    `;

                    $(editAccountModalEl).find('.append-fields').html(html);
                    editAccountModal.show();
                },
                error: function (xhr) {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to load details.';
                    showToast('error', msg);
                }
            });



        });

        $(document).on('click', '.closeEditBankModal', function (e) {
            e.preventDefault();
            $(editAccountModalEl).find('form')[0].reset();
            if (document.activeElement) {
                document.activeElement.blur();
            }

            editAccountModal.hide();
        });

        $(document).on('click', '.edit-account-password', function (e) {
            e.preventDefault();
            let id = $(this).data('id');
            $(editAccountPasswordModalEl).find('#edit_bank_password_account_id').val(id);
            editAccountPasswordModal.show();
        });
        $(document).on('click', '.closeEditBankPasswordModal', function (e) {
            e.preventDefault();
            $(editAccountPasswordModalEl).find('form')[0].reset();
            $(editAccountPasswordModalEl).find('#edit_bank_password_account_id').val('');
            if (document.activeElement) {
                document.activeElement.blur();
            }

            editAccountPasswordModal.hide();
        });

        $(document).on('click', '#syncBankApiBtn', function (e) {
            e.preventDefault();
            syncBankApiModal.show();
        });
        $(document).on('click', '.closeSyncBankApiModal', function (e) {
            e.preventDefault();
            $(syncBankApiModalEl).find('form')[0].reset();
            if (document.activeElement) {
                document.activeElement.blur();
            }
            syncBankApiModal.hide();
        });


        $(document).on('click', '#addSchoolAccount', function (e) {
            e.preventDefault();
            addAccountModal.show();
        });

        $(document).on('click', '.closeAddSchoolAccountsModal', function (e) {
            e.preventDefault();
            $(addAccountModalEl).find('form')[0].reset();
            $(addAccountModalEl).find('.item').addClass('hidden');
            if (document.activeElement) {
                document.activeElement.blur();
            }

            addAccountModal.hide();
        });

        const cash_in_hand = '{{ \App\Models\SchoolAccount::TYPE_CASH_ON_HAND }}';
        const undeposited_funds = '{{ \App\Models\SchoolAccount::TYPE_UNDEPOSITED_FUNDS }}';
        const bank_account = '{{ \App\Models\SchoolAccount::TYPE_ACCOUNT }}';
        $(addAccountModalEl).on('change', '#account_type', function (e) {
            e.preventDefault();
            let val = $(this).val();
            $(addAccountModalEl).find('.item').addClass('hidden')
            .find('input, select, textarea')
            .prop('required', false);
            $(addAccountModalEl).find('.item').find('input, select, textarea').each(function() {
                const $field = $(this);

                if ($field.is('select')) {
                    // Reset select to first option (usually empty/default)
                    $field.prop('selectedIndex', 0);
                } else if ($field.is(':checkbox') || $field.is(':radio')) {
                    // Uncheck checkboxes and radio buttons
                    $field.prop('checked', false);
                } else {
                    // Clear text inputs, textareas, etc.
                    $field.val('');
                }
            });
            let $visibleSection = null;
            if (val === cash_in_hand) {
                $visibleSection = $(addAccountModalEl).find('.cash-in-hand-funds-holder').removeClass('hidden');
            } else if (val === undeposited_funds) {
                $visibleSection = $(addAccountModalEl).find('.undeposited-funds-holder').removeClass('hidden');
            } else if (val === bank_account) {
                $visibleSection = $(addAccountModalEl).find('.bank-funds-holder').removeClass('hidden');
            }

            // Make visible fields required (you can be more selective here)
            if ($visibleSection) {
                $visibleSection.find('input:not([type="checkbox"]):not([type="radio"]):not(.optional-field), select, textarea')
                    .filter(':visible')
                    .prop('required', true);
            }
        });


        $(document).on('click', '#undeposited-bankfunds', function (e) {
            e.preventDefault();
            // Reset modal UI
            $(bankFundModalEl).find('#generateCodeHolder').removeClass('hidden');
            $(bankFundModalEl).find('#generatedCodeHolder').addClass('hidden');
            $(bankFundModalEl).find('#generatedCodeText').addClass('text-gray-500').removeClass('text-green-600 font-medium').text('Generate a code to proceed with banking');
            $(bankFundModalEl).removeData('singleIds');

            const ids = Array.from(selectedUndepositedIds.keys());
            if (!ids.length) {
                showToast('error', 'Please select at least one undeposited fund.');
                return;
            }

            const previewUrl = "{{ route('schools.undeposited.preview', ['school' => $school->id]) }}";
            $.ajax({
                url: previewUrl,
                method: 'POST',
                data: { ids: ids, _token: "{{ csrf_token() }}" },
                success: function (resp) {
                    $('#totalDeposits').text(resp.total_items || 0);
                    const cur = (resp.currency || '').toUpperCase();
                    $('#totalAmount').text(`${cur} ${(resp.total_amount || 0).toFixed(2)}`);

                    const $tbody = $('#selectedUndepositedFundsTbody');
                    $tbody.empty();
                    (resp.items || []).forEach(function (it) {
                        const tr = `
                            <tr>
                                <td>
                                    <div class="text-sm">
                                        <div class="font-medium">${it.date || ''}</div>
                                        <div class="text-gray-500 font-mono">${it.time || ''}</div>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-sm">
                                        <div class="font-medium">${it.student_name || '-'}</div>
                                        <div class="text-gray-500 font-mono">${it.admission_no || '-'}</div>
                                    </div>
                                </td>
                                <td><div class="status-badge info">${it.account_name || '-'}</div></td>
                                <td class="font-mono">${(it.currency || cur)} ${(parseFloat(it.amount || 0)).toFixed(2)}</td>
                            </tr>
                        `;
                        $tbody.append(tr);
                    });

            bankFundModal.show();
                    lucide.createIcons({ icons: lucide.icons });
                },
                error: function (xhr) {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to load selected deposits.';
                    showToast('error', msg);
                }
            });
        });
        $(document).on('click', '.closebankFundModal', function (e) {
            e.preventDefault();
            $(bankFundModalEl).find('#generateCodeHolder').removeClass('hidden');
            $(bankFundModalEl).find('#generatedCodeHolder').addClass('hidden');
            $(bankFundModalEl).find('#generatedCodeText').addClass('text-gray-500').removeClass('text-green-600 font-medium').text('Generate a code to proceed with banking');
            if (document.activeElement) {
                document.activeElement.blur();
            }
            bankFundModal.hide();

        });
        $(document).on('click', '#generateCode', function (e) {
            e.preventDefault();
            const storedIds = $(bankFundModalEl).data('singleIds') || [];
            const ids = Array.from(selectedUndepositedIds.keys());
            const finalIds = ids.length ? ids : storedIds;
            if (!finalIds.length) {
                showToast('error', 'No items selected.');
                return;
            }
            const depositUrl = "{{ route('schools.undeposited.deposit', ['school' => $school->id]) }}";
            const $btn = $(this);
            $btn.prop('disabled', true);
            $.ajax({
                url: depositUrl,
                method: 'POST',
                data: { ids: finalIds, _token: "{{ csrf_token() }}" },
                success: function (resp) {
                    $('#referenceCode').text(resp.reference_code || '');
                    $btn.closest('#generateCodeHolder').addClass('hidden');
                    $btn.closest('form').find('#generatedCodeHolder').removeClass('hidden');
                    $btn.closest('form').find('#generatedCodeText').removeClass('text-gray-500').addClass('text-green-600 font-medium').text('✓ Code generated and saved');

                    // Clear selection and reload table
                    selectedUndepositedIds.clear();
                    selectedUndepositedCurrency = null;
                    $('#undeposited-bankfunds').prop('disabled', true).find('.selected').html('');
                    $(bankFundModalEl).removeData('singleIds');
                    if (typeof undepositedFundsTable !== 'undefined' && undepositedFundsTable) {
                        undepositedFundsTable.ajax.reload();
                    }

            showToast('success', 'Banking code generated successfully!');
                },
                error: function (xhr) {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to generate banking code.';
                    showToast('error', msg);
                },
                complete: function () {
                    $btn.prop('disabled', false);
                }
            });
        });
        $(document).on('click', '#copyGeneratedCode', function(e) {
            e.preventDefault();
            const $button = $(this);
            const $icon = $button.find('.icon');
            const $text = $button.find('span');
            const textToCopy = $('#referenceCode').text();

            navigator.clipboard.writeText(textToCopy).then(function() {
                $icon.html('<i data-lucide="check" class="w-4 h-4 text-green-600"></i>')
                $text.html('Copied');
                lucide.createIcons({ icons: lucide.icons });
                showToast('success', 'Code copied to clipboard!');

                setTimeout(function() {
                    $text.text('Copy');
                    $icon.html('<i data-lucide="copy" class="w-4 h-4"></i>')
                    $button.removeClass('text-green-600');

                    lucide.createIcons({ icons: lucide.icons });
                }, 2000);
            }).catch(function(err) {
                console.error('Failed to copy text: ', err);
                showToast('error', 'Failed to copy to clipboard');
            });
        });



        const depositDetailDrawerEl = document.getElementById('detailsDrawer');

        const drawerOptions = {
            placement: 'right'
            , backdrop: 'dynamic'
            , bodyScrolling: 'true'
        }

        const depositDetailDrawer = new Drawer(depositDetailDrawerEl, drawerOptions);
        $(document).on('click', '.view-link.undeposited-details', function (e) {
            e.preventDefault();
            let _id = $(this).data('id');
            if (!_id) return;

            const url = "{{ route('schools.undeposited.details', ['school' => $school->id, 'fund' => '__ID__']) }}".replace('__ID__', _id);
            $(depositDetailDrawerEl).find('.udf-amount').text('—');
            $(depositDetailDrawerEl).find('.udf-currency').text('—');
            $(depositDetailDrawerEl).find('.udf-date').text('—');
            $(depositDetailDrawerEl).find('.udf-account-type').text('—');
            $(depositDetailDrawerEl).find('.udf-student-name').text('—');
            $(depositDetailDrawerEl).find('.udf-student-adm').text('—');
            $(depositDetailDrawerEl).find('.udf-method').text('—');
            $(depositDetailDrawerEl).find('.udf-collected').text('—');
            $(depositDetailDrawerEl).find('.udf-reference').text('—');
            $(depositDetailDrawerEl).find('.udf-status').text('undeposited');
            $(depositDetailDrawerEl).find('.udf-bank-btn').addClass('hidden');
            $(depositDetailDrawerEl).find('.udf-bank-btn').data('id', _id);
            $(depositDetailDrawerEl).find('.udf-receipt-btn').data('id', _id);

            $.getJSON(url)
                .done(function (resp) {
                    const status = (resp.status || 'undeposited').toLowerCase();
                    $(depositDetailDrawerEl).find('.udf-amount').text(`${resp.currency} ${resp.amount}`);
                    $(depositDetailDrawerEl).find('.udf-currency').text(resp.currency || '—');
                    $(depositDetailDrawerEl).find('.udf-date').text(resp.date || '—');
                    $(depositDetailDrawerEl).find('.udf-account-type').text(resp.account_type || '—');
                    $(depositDetailDrawerEl).find('.udf-student-name').text(resp.student_name || '—');
                    $(depositDetailDrawerEl).find('.udf-student-adm').text(resp.student_adm || '—');
                    $(depositDetailDrawerEl).find('.udf-method').text(resp.payment_method || '—');
                    $(depositDetailDrawerEl).find('.udf-collected').text(resp.collected_by || '—');
                    $(depositDetailDrawerEl).find('.udf-reference').text(resp.reference || '—');
                    $(depositDetailDrawerEl).find('.udf-status').text(status);
                    if (status === 'undeposited') {
                        $(depositDetailDrawerEl).find('.udf-bank-btn').removeClass('hidden');
                    }
                })
                .fail(function () {
                    showToast('error', 'Failed to load deposit details.');
                });

            depositDetailDrawer.show();
        });

        $(document).on('click', '.udf-bank-btn', function (e) {
            e.preventDefault();
            const id = $(this).data('id');
            if (!id) return;

            // Reset modal UI
            $(bankFundModalEl).find('#generateCodeHolder').removeClass('hidden');
            $(bankFundModalEl).find('#generatedCodeHolder').addClass('hidden');
            $(bankFundModalEl).find('#generatedCodeText').addClass('text-gray-500').removeClass('text-green-600 font-medium').text('Generate a code to proceed with banking');
            $(bankFundModalEl).data('singleIds', [id]);

            const previewUrl = "{{ route('schools.undeposited.preview', ['school' => $school->id]) }}";
            $.ajax({
                url: previewUrl,
                method: 'POST',
                data: { ids: [id], _token: "{{ csrf_token() }}" },
                success: function (resp) {
                    $('#totalDeposits').text(resp.total_items || 0);
                    const cur = (resp.currency || '').toUpperCase();
                    $('#totalAmount').text(`${cur} ${(resp.total_amount || 0).toFixed(2)}`);

                    const $tbody = $('#selectedUndepositedFundsTbody');
                    $tbody.empty();
                    (resp.items || []).forEach(function (it) {
                        const tr = `
                            <tr>
                                <td>
                                    <div class="text-sm">
                                        <div class="font-medium">${it.date || ''}</div>
                                        <div class="text-gray-500 font-mono">${it.time || ''}</div>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-sm">
                                        <div class="font-medium">${it.student_name || '-'}</div>
                                        <div class="text-gray-500 font-mono">${it.admission_no || '-'}</div>
                                    </div>
                                </td>
                                <td><div class="status-badge info">${it.account_name || '-'}</div></td>
                                <td class="font-mono">${(it.currency || cur)} ${(parseFloat(it.amount || 0)).toFixed(2)}</td>
                            </tr>
                        `;
                        $tbody.append(tr);
                    });

                    bankFundModal.show();
                    lucide.createIcons({ icons: lucide.icons });
                },
                error: function (xhr) {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to load selected deposits.';
                    showToast('error', msg);
                }
            });
        });

        $(document).on('click', '.udf-receipt-btn', function (e) {
            e.preventDefault();
            const id = $(this).data('id');
            if (!id) return;
            const url = "{{ route('schools.undeposited.receipt', ['school' => $school->id, 'fund' => '__ID__']) }}".replace('__ID__', id);
            window.open(url, '_blank');
        });
        $(document).on('click', '.closeDetailsDrawer' , function (e) {
            e.preventDefault();

            if (document.activeElement) {
                document.activeElement.blur();
            }

            depositDetailDrawer.hide();

        });
    });

    function formTable(type, tableId, columns, timeInputId) {
        const routeTemplate = "{{ route('schools.get.data', [':school', ':type']) }}";
        const schoolId = {{$school->id}};
        const exportTitle = `School_${{{$school->id}}}_${type}`;

        return $(tableId).DataTable({
            processing: true
            , serverSide: true
            // , ajax: routeTemplate.replace(':school', schoolId).replace(':type', type)
            , ajax: {
                url: routeTemplate.replace(':school', schoolId).replace(':type', type), // your route
                data: function (d) {
                    d.timeFilter = $(timeInputId).val(); // ✅ add this line
                    if (type === 'undepositedfunds') {
                        d.bank_id = ($('#bankUndepositedSelect').val() || '');
                        d.status = ($('#statusUndepositedSelect').val() || '');
                        d.currency = ($('#currencyUndepositedSelect').val() || '');
                    }
                }
            }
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
                const paginationContainer = $(`${tableId}Pagination`);
                const paginateEl = $(`${tableId}_paginate`);
                if (paginateEl.length && paginationContainer.length && !$.contains(paginationContainer[0], paginateEl[0])) {
                    paginationContainer.html(paginateEl);
                }

                // Restore undeposited selections across pagination
                if (type === 'undepositedfunds') {
                    const $tbl = $(tableId);
                    $tbl.find('.check-single').each(function () {
                        const id = String($(this).val());
                        if ($(this).is(':disabled')) {
                            $(this).prop('checked', false);
                            selectedUndepositedIds.delete(id);
                            return;
                        }
                        $(this).prop('checked', selectedUndepositedIds.has(id));
                    });
                    // Update "check all" state for visible rows
                    const $checkAll = $tbl.find('.check-all');
                    const $all = $tbl.find('.check-single');
                    const $checked = $tbl.find('.check-single:checked');
                    if ($all.length && $checked.length === $all.length) {
                        $checkAll.prop('checked', true).prop('indeterminate', false);
                    } else if ($checked.length > 0) {
                        $checkAll.prop('checked', false).prop('indeterminate', true);
                    } else {
                        $checkAll.prop('checked', false).prop('indeterminate', false);
                    }
                    updateCheckedCount($tbl);
                }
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

    // Persist undeposited selections across pages
    const selectedUndepositedIds = new Map(); // id -> {currency, amount, accountId}
    let selectedUndepositedCurrency = null;

    function updateCheckedCount($table, $btnId="undeposited-bankfunds") {
        const count = selectedUndepositedIds.size;
        const total = $table.find('.check-single').length;

        // Update your UI element that shows the count
        // Option 1: Update a specific element
        $('#selectedCount').text(count);
        $('#totalCount').text(total);

        // Option 2: Update a status message
        if (count > 0) {
            $('#selectionStatus').text(`${count} of ${total} items selected`).removeClass('hidden');
        } else {
            $('#selectionStatus').addClass('hidden');
        }

        // Option 3: Enable/disable action buttons based on selection
        let btn = $('#'+$btnId);
        if (count > 0) {
            btn.find('.selected').html(`(${count})`)
            btn.prop('disabled', false);
        } else {
            btn.prop('disabled', true);
            btn.find('.selected').html('')
        }
        return count;
    }




</script>
<script>
    let accountsChart;

    function getBarThickness() {
        const width = window.innerWidth;
        if (width < 1300) { // sm
            return 30;
        } else if (width <= 1440) { // lg
            return 50;
        } else { // xl+
            return 80;
        }
    }

    function renderAccountsChart() {
        // foreach($school->accounts as $key => $item)
        //                                 php
        //                                     $pointer_class = 'bg-blue-600';
        //                                     $operating_type = 'Bank Account';
        //                                     $total_income = getTotalAmount($item->account_number);
        //                                     $total_expense = getTotalAmount($item->account_number, 'debit');
        //                                     $amount = $total_income - $total_expense;
        //                                     if($item->type ===\App\Models\SchoolAccount::TYPE_UNDEPOSITED_FUNDS){
        //                                         $operating_type = 'Undeposited Funds';
        //                                         $pointer_class = 'bg-purple-500';
        //                                         $amount = $item->undepositedFunds->where('status', '!=', \App\Models\SchoolUndepositedFund::STATUS_DEPOSITED)->sum('amount') ?? 0;
        //                                     }
        //                                     if($item->type ===\App\Models\SchoolAccount::TYPE_CASH_ON_HAND){
        //                                         $operating_type = 'Cash on Hand';
        //                                         $pointer_class = 'bg-orange-500';
        //                                     }
        //                                     $currency_icon = $item->currency->symbol ?? $item->currency->code ?? '$';
        //                                     $formatted = ($amount < 0 ? '-'.$currency_icon : $currency_icon) . number_format(abs($amount), 2);


        //                                     $currencyCode = $item->currency->code ?? 'USD';

        //                                     // initialize buckets
        //                                     $totalsByCurrency[$currencyCode] ??= 0;
        //                                     $cashOnHandByCurrency[$currencyCode] ??= 0;

        //                                     if ($item->type === \App\Models\SchoolAccount::TYPE_CASH_ON_HAND) {
        //                                         // keep separate
        //                                         $cashOnHandByCurrency[$currencyCode] += $amount;
        //                                     } else {
        //                                         // normal accounts
        //                                         $totalsByCurrency[$currencyCode] += $amount;
        //                                     }
        //                                 endphp
        @php
            $chart_data = array();
            foreach($accountsForOverview as $key => $item){
                $label = $item->account_show_name ?? $item->bank_name;
                $total_income = getTotalAmount($item->account_number);
                $total_expense = getTotalAmount($item->account_number, 'debit');
                $amount = $total_income - $total_expense;
                $background = '#3b82f6';

                $final_amount = array($amount, 0, 0);

                if($item->type ===\App\Models\SchoolAccount::TYPE_UNDEPOSITED_FUNDS){
                    $label = $item->account_show_name ?? $item->bank_name;
                    $amount = $item->undepositedFunds->where('status', '!=', \App\Models\SchoolUndepositedFund::STATUS_DEPOSITED)->sum('amount') ?? 0;
                    $background = '#a855f7';
                    $final_amount = array( 0, $amount, 0);
                }
                if($item->type ===\App\Models\SchoolAccount::TYPE_CASH_ON_HAND){
                    $label = $item->account_show_name ?? $item->bank_name;
                    $background = '#f97316';
                    $amount = getTotalAmountForCashInHand($item->id);
                    $final_amount = array( 0, 0, $amount);
                }

                $currencyCode = $item->currency->symbol ?? $item->currency->code ?? '$';

                $temp = array(
                    'label' => $label,
                    'data' => $final_amount,
                    'currencyCode' => $currencyCode,
                    'backgroundColor' => $background,
                    'borderRadius' => 4,
                );
                array_push($chart_data, $temp);
            }
        @endphp
        @directcan('dashboard.view_bank_balances')

            const ctx = document.getElementById('accountsChart').getContext('2d');
            const datasets = @json($chart_data);
            // datasets.forEach(ds => {
            //     ds.barThickness = getBarThickness();
            // });
            const data = {
                labels: [
                    'Bank Accounts'
                    , 'Undeposited Funds'
                    , 'Cash on Hand'
                ]
                , datasets:  datasets
            };
            // console.log(data);

            const options = {
                responsive: true
                , maintainAspectRatio: false
                , scales: {
                    x: {
                        ticks: {
                            maxRotation: 40
                            , minRotation: 40
                        }
                        , grid: {
                            display: false
                        }
                    }
                    , y: {
                        beginAtZero: true
                        , ticks: {
                            callback: (value) => value.toLocaleString()
                        }
                        , grid: {
                            display: false
                        }
                    , }
                }
                , plugins: {
                    legend: {
                        display: false
                    , }
                    , tooltip: {
                        callbacks: {
                            label: (context) => {
                                const val = context.parsed.y || 0;
                                return `${context.dataset.label}: ${context.dataset.currencyCode}${val.toLocaleString()}`;
                            }
                        }
                    }
                , }
                , animation: {
                    duration: 2000
                    , easing: 'easeOutQuart'
                }
            };
            if (accountsChart) accountsChart.destroy();
            accountsChart = new Chart(ctx, {
                type: 'bar'
                , data
                , options
            });
        @enddirectcan
    }

</script>
@endsection

