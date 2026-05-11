@extends('dashboard.layouts.default')
@section('title', 'Expenses')
@section('page_heading', 'Expenses')
@section('content')
    <div class="p-9">
        <div class="flex justify-between items-center gap-2">
            <h1 class="text-[1.725rem] font-bold font-nunito flex items-center justify-start gap-1 text-heading">Active Accounts <i class="w-5 h-5 mt-2 text-gray-600" data-lucide="chevron-down"></i></h1>
            <div class="flex item-center gap-1">
                <button class="button-blue with-icon addNewAccountButton" type="button">
                    <i data-lucide="plus" class=""></i>
                    New
                </button>
                <button id="mainActionButton" data-dropdown-toggle="mainActiondropdown" class="action-button-more text-gray-600" type="button">
                    <i data-lucide="more-vertical" class="w-7 h-7"></i>
                </button>
                <!-- Dropdown menu -->
                <div id="mainActiondropdown" class="z-10 hidden bg-white border rounded-md shadow-lg w-44">
                    <ul class="p-2 text-sm text-body font-medium" aria-labelledby="mainActionButton">
                        <li>
                            <a href="#" class="inline-flex text-sm items-center w-full p-2 hover:bg-gray-100 rounded">Edit</a>
                        </li>
                        <li>
                            <a href="#" class="inline-flex text-sm items-center w-full p-2 hover:bg-gray-100 rounded">Delete</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>


        <div class="rounded-lg border border-gray-300 mt-8 h-[calc(100vh-300px)] overflow-y-scroll shadow-[0px_1px_4px_rgba(0,0,0,0.06)] so-accordion-holder">
            <div class="header">
                <div class="item"></div>
                <div class="item">
                    Account Name
                </div>
                <div class="item">
                    Account Code
                </div>
                <div class="item">
                    Acccount Type
                </div>
                <div class="item">Actions</div>
            </div>
            <div class="body">
                @foreach($chartOfAccounts as $key => $accounts)
                <div id="accordion-collapse-{{ $key }}" data-accordion="open" class="overflow-hidden">
                    <h2 id="accordion-collapse-heading-{{ $key }}">
                        <button type="button" class="outer-btn accordion-trigger" data-accordion-target="#accordion-collapse-body-{{ $key }}" aria-expanded="true" aria-controls="accordion-collapse-body-{{ $key }}">
                            <div class="item"></div>
                            <div class="item">
                                <div class="icon"><i data-accordion-icon data-lucide="chevron-down" class="w-5 h-5"></i></div>
                                    {{ $accounts->category }}
                            </div>
                            <div class="item">{{ $accounts->code }}</div>
                            <div class="item">{{ $accounts->description }}</div>
                            <div class="item">
                                <span id="mainactionButton-{{ $key }}" data-dropdown-toggle="mainactiondropdown-{{ $key }}" class="" type="button" onclick="event.stopPropagation()">
                                    <i data-lucide="more-vertical" class="w-5 h-5"></i>
                                </span>
                                <!-- Dropdown menu -->
                                <div id="mainactiondropdown-{{ $key }}" class="z-10 hidden bg-white border rounded-md shadow-lg w-44">
                                    <ul class="p-2 text-sm text-body font-medium" aria-labelledby="mainactionButton-{{ $key }}">
                                        {{-- <li>
                                            <a href="#" class="inline-flex items-center text-sm w-full p-2 hover:bg-gray-100 rounded editAccount" onclick="event.stopPropagation()">Edit</a>
                                        </li> --}}
                                        <li>
                                            <a href="#" class="inline-flex items-center text-sm w-full p-2 hover:bg-gray-100 rounded" onclick="event.stopPropagation()">Delete</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </button>
                    </h2>
                    <div id="accordion-collapse-body-{{ $key }}" class="hidden" aria-labelledby="accordion-collapse-heading-{{ $key }}">
                        <!-- Nested accordion -->
                        @foreach($accounts->types as $innerkey => $accountType)


                            <div id="accordion-nested-{{ $key.$innerkey }}" data-accordion="open" class="">
                                <h2 id="accordion-nested-heading">
                                    <button type="button" class="inner-btn accordion-trigger" data-accordion-target="#accordion-nested-body-{{$key.$innerkey}}" aria-expanded="true" aria-controls="accordion-nested-body-{{$key.$innerkey}}">
                                        <div class="item"></div>
                                        <div class="item">
                                            <div class="icon"><i data-accordion-icon data-lucide="chevron-down" class="w-4 h-4"></i></div>
                                            {{$accountType->name}}
                                        </div>
                                        <div class="item">{{$accountType->code}}</div>
                                        <div class="item">{{$accountType->type}}</div>
                                        <div class="item">
                                            <span id="inneractionButton-{{ $key.$innerkey }}" data-dropdown-toggle="inneractiondropdown-{{ $key.$innerkey }}" class="" type="button" onclick="event.stopPropagation()">
                                                <i data-lucide="more-vertical" class="w-5 h-5"></i>
                                            </span>
                                            <!-- Dropdown menu -->
                                            <div id="inneractiondropdown-{{ $key.$innerkey }}" class="z-10 hidden bg-white border rounded-md shadow-lg w-44">
                                                <ul class="p-2 text-sm text-body font-medium" aria-labelledby="inneractionButton-{{ $key.$innerkey }}">
                                                    {{-- <li>
                                                        <a href="#" class="inline-flex items-center text-sm w-full p-2 hover:bg-gray-100 rounded" onclick="event.stopPropagation()">Edit</a>
                                                    </li> --}}
                                                    <li>
                                                        <a href="#" class="inline-flex items-center text-sm w-full p-2 hover:bg-gray-100 rounded" onclick="event.stopPropagation()">Delete</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </button>
                                </h2>
                                <div id="accordion-nested-body-{{$key.$innerkey}}" class="hidden" aria-labelledby="accordion-nested-heading-{{$key.$innerkey}}">
                                    @foreach($accountType->accounts as $moreinnerkey => $account)
                                        <div class="inner-body">
                                            <div class="item">
                                                <div class="checkbox">
                                                    <input id="default-checkbox" type="checkbox" value="{{ $account->id }}" class="w-5 h-5 border text-blue-600 border-gray-200 rounded-md bg-white focus:ring-0 disabled:bg-slate-300" {{ $account->locked ? 'disabled' : '' }}>
                                                </div>
                                            </div>
                                            <div class="item">
                                                <div class="bank-title">{{$account->name}}</div>
                                            </div>
                                            <div class="item">{{$account->code}}</div>
                                            <div class="item">{{$account->type}}</div>
                                            <div class="item">
                                                @if($account->locked)

                                                @else
                                                <span id="actionButton-{{ $key.$innerkey.$moreinnerkey }}" data-dropdown-toggle="actiondropdown-{{ $key.$innerkey.$moreinnerkey }}" class="accordion-trigger" type="button" onclick="event.stopPropagation()">
                                                    <i data-lucide="more-vertical" class="w-5 h-5"></i>
                                                </span>
                                                <!-- Dropdown menu -->
                                                <div id="actiondropdown-{{ $key.$innerkey.$moreinnerkey }}" class="z-10 hidden bg-white border rounded-md shadow-lg w-44">
                                                    <ul class="p-2 text-sm text-body font-medium" aria-labelledby="actionButton-{{ $key.$innerkey.$moreinnerkey }}">
                                                        <li>
                                                            <a href="#" class="inline-flex items-center text-sm w-full p-2 hover:bg-gray-100 rounded editAccount" >Edit</a>
                                                        </li>
                                                        <li>
                                                            <a href="#" class="inline-flex items-center text-sm w-full p-2 hover:bg-gray-100 rounded">Delete</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                        <!-- End of  Nested accordion -->
                    </div>
                </div>
                @endforeach

            </div>
        </div>


        <!-- New Account Modal -->
        <div id="accountModal" tabindex="-1" aria-hidden="true" class="so-new-modal hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
            <div class="relative p-4 w-full max-w-3xl max-h-full">
                <!-- Modal content -->
                <div class="relative bg-white rounded-lg shadow-sm">
                    <button type="button" class="closeAccountModal cross-btn">
                        <i data-lucide="X" class="w-5 h-5"></i>
                        <span class="sr-only">Close modal</span>
                    </button>
                    <div class="content-holder">
                        <div class="left">
                            <h3>New Account</h3>

                            <div class="tabs-holder">
                                <ul data-tabs-toggle="#account-tab-content" role="tablist">
                                    <li>
                                        <button class="" id="expense-tab" data-tabs-target="#expenses" type="button" role="tab" aria-controls="expenses" aria-selected="false">
                                            <div class="icon">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M14 2.20004C13.3538 2.06886 12.6849 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12C22 11.3151 21.9311 10.6462 21.8 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                                    <path d="M12 9C10.8954 9 10 9.67157 10 10.5C10 11.3284 10.8954 12 12 12C13.1046 12 14 12.6716 14 13.5C14 14.3284 13.1046 15 12 15M12 9C12.8708 9 13.6116 9.4174 13.8862 10M12 9V8M12 15C11.1292 15 10.3884 14.5826 10.1138 14M12 15V16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                                    <path d="M16.998 7.00195L21.1739 2.82375M21.998 6.48019L21.8798 3.3887C21.8798 2.66006 21.4448 2.20607 20.6523 2.14881L17.5282 2.00195" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </div>
                                            Expenses
                                        </button>
                                    </li>
                                    <li>
                                        <button class="" id="income-tab" data-tabs-target="#income" type="button" role="tab" aria-controls="income" aria-selected="false">
                                            <div class="icon">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M14 2.20004C13.3538 2.06886 12.6849 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12C22 11.3151 21.9311 10.6462 21.8 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                                    <path d="M12 9C10.8954 9 10 9.67157 10 10.5C10 11.3284 10.8954 12 12 12C13.1046 12 14 12.6716 14 13.5C14 14.3284 13.1046 15 12 15M12 9C12.8708 9 13.6116 9.4174 13.8862 10M12 9V8M12 15C11.1292 15 10.3884 14.5826 10.1138 14M12 15V16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                                    <path d="M21.9961 1.97803L17.8203 6.15623M16.9961 2.49979L17.1143 5.59128C17.1143 6.31992 17.5494 6.77391 18.3419 6.83117L21.4659 6.97803" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </div>
                                            Income
                                        </button>
                                    </li>
                                    <li>
                                        <button class="" id="assets-tab" data-tabs-target="#assets" type="button" role="tab" aria-controls="assets" aria-selected="false">
                                            <div class="icon">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M8.5 6.5C8.5 5.09554 8.5 4.39331 8.83706 3.88886C8.98298 3.67048 9.17048 3.48298 9.38886 3.33706C9.89331 3 10.5955 3 12 3C13.4045 3 14.1067 3 14.6111 3.33706C14.8295 3.48298 15.017 3.67048 15.1629 3.88886C15.5 4.39331 15.5 5.09554 15.5 6.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M19.9993 6.50016L4.0002 6.5C2.89574 6.50007 2.0001 7.39568 2 8.50013C2.0001 10.7091 3.79139 12.5004 6.00035 12.5006H17.9992C20.2081 12.5005 21.9993 10.7093 21.9994 8.5003C21.9994 7.39582 21.1038 6.50023 19.9993 6.50016Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M7.5 11V14M16.5 14V11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M2.00224 8.5L2.00009 13.997C1.9988 17.2979 1.99815 18.9484 3.02333 19.974C4.04851 20.9996 5.69899 20.9996 8.99993 20.9997L15.001 20.9998C18.3003 20.9999 19.95 21 20.9751 19.9751C22.0002 18.9502 22.0005 17.3005 22.0012 14.0012L22.0022 8.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </div>
                                            Assets
                                        </button>
                                    </li>
                                    <li>
                                        <button class="" id="liabilities-tab" data-tabs-target="#liabilities" type="button" role="tab" aria-controls="liabilities" aria-selected="false">
                                            <div class="icon">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M2 4.5H8.75736C9.55301 4.5 10.3161 4.81607 10.8787 5.37868L14 8.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M5 13.5H2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M8.5 7.5L10.5 9.5C11.0523 10.0523 11.0523 10.9477 10.5 11.5C9.94772 12.0523 9.05229 12.0523 8.5 11.5L7 10C6.13931 10.8607 4.77671 10.9575 3.80294 10.2272L3.5 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M5 11V15.5C5 17.3856 5 18.3284 5.58579 18.9142C6.17157 19.5 7.11438 19.5 9 19.5H18C19.8856 19.5 20.8284 19.5 21.4142 18.9142C22 18.3284 22 17.3856 22 15.5V12.5C22 10.6144 22 9.67157 21.4142 9.08579C20.8284 8.5 19.8856 8.5 18 8.5H9.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M15.25 14C15.25 14.9665 14.4665 15.75 13.5 15.75C12.5335 15.75 11.75 14.9665 11.75 14C11.75 13.0335 12.5335 12.25 13.5 12.25C14.4665 12.25 15.25 13.0335 15.25 14Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </div>
                                            Liabilities
                                        </button>
                                    </li>
                                    <li>
                                        <button class="" id="equity-tab" data-tabs-target="#equity" type="button" role="tab" aria-controls="equity" aria-selected="false">
                                            <div class="icon">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5"/>
                                                <path d="M12 2V22" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M12 12H22" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </div>
                                            Equity
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <form method="POST" class="right">
                            @csrf
                            <div id="account-tab-content">
                                <div class="hidden" id="expenses" role="tabpanel" aria-labelledby="expense-tab">
                                    <input type="hidden" name="category" value="expense">
                                    <div class="input-holder">
                                        <label for="expenseAccountType" class="">Account Type</label>
                                        <select name="expenseAccountType" id="expenseAccountType" class="input">
                                            <option value="">--Select--</option>
                                            @foreach($expensesTypes as $expensesType)
                                                <option value="{{ $expensesType->id }}">{{ $expensesType->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="input-holder">
                                        <label for="expenseAccountName" class="">Account Name</label>
                                        <input type="text" name="expenseAccountName" id="expenseAccountName" class="input">
                                    </div>

                                    <div class="input-holder mt-8">
                                        <label for="expenseDescription" class="">Description</label>
                                        <textarea name="expenseDescription" placeholder="Explain the purpose of this account.." id="expenseDescription" class=""></textarea>
                                    </div>
                                </div>
                                <div class="hidden" id="income" role="tabpanel" aria-labelledby="income-tab">
                                    <input type="hidden" name="category" value="income">
                                    <div class="input-holder">
                                        <label for="incomeAccountType" class="">Account Type</label>
                                        <select name="incomeAccountType" id="incomeAccountType" class="input">
                                            <option value="">--Select--</option>
                                            @foreach($incomeTypes as $incomeType)
                                                <option value="{{ $incomeType->id }}">{{ $incomeType->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="input-holder">
                                        <label for="incomeAccountName" class="">Account Name</label>
                                        <input type="text" name="incomeAccountName" id="incomeAccountName" class="input">
                                    </div>

                                    <div class="input-holder mt-8">
                                        <label for="incomeDescription" class="">Description</label>
                                        <textarea name="incomeDescription" placeholder="Explain the purpose of this account.." id="incomeDescription" class=""></textarea>
                                    </div>
                                </div>
                                <div class="hidden" id="assets" role="tabpanel" aria-labelledby="assets-tab">
                                    <input type="hidden" name="category" value="assets">
                                    <div class="input-holder">
                                        <label for="assetsAccountType" class="">Account Type</label>
                                        <select name="assetsAccountType" id="assetsAccountType" class="input">
                                            <option value="">--Select--</option>
                                            @foreach($assetsTypes as $assetsType)
                                                <option value="{{ $assetsType->id }}">{{ $assetsType->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="input-holder">
                                        <label for="assetsAccountName" class="">Account Name</label>
                                        <input type="text" name="assetsAccountName" id="assetsAccountName" class="input">
                                    </div>

                                    <div class="input-holder mt-8">
                                        <label for="assetsDescription" class="">Description</label>
                                        <textarea name="assetsDescription" placeholder="Explain the purpose of this account.." id="assetsDescription" class=""></textarea>
                                    </div>
                                </div>
                                <div class="hidden" id="liabilities" role="tabpanel" aria-labelledby="liabilities-tab">
                                    <input type="hidden" name="category" value="liabilities">
                                    <div class="input-holder">
                                        <label for="liabilitiesAccountType" class="">Account Type</label>
                                        <select name="liabilitiesAccountType" id="liabilitiesAccountType" class="input">
                                            <option value="">--Select--</option>
                                            @foreach($liabilitiesTypes as $liabilitiesType)
                                                <option value="{{ $liabilitiesType->id }}">{{ $liabilitiesType->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="input-holder">
                                        <label for="liabilitiesAccountName" class="">Account Name</label>
                                        <input type="text" name="liabilitiesAccountName" id="liabilitiesAccountName" class="input">
                                    </div>

                                    <div class="input-holder mt-8">
                                        <label for="liabilitiesDescription" class="">Description</label>
                                        <textarea name="liabilitiesDescription" placeholder="Explain the purpose of this account.." id="liabilitiesDescription" class=""></textarea>
                                    </div>
                                </div>
                                <div class="hidden" id="equity" role="tabpanel" aria-labelledby="equity-tab">
                                    <input type="hidden" name="category" value="equity">
                                    {{-- <div class="input-holder">
                                        <label for="equityAccountType" class="">Account Type</label>
                                        <select name="equityAccountType" id="equityAccountType" class="input">
                                            <option value="">--Select--</option>
                                            @foreach($equityTypes as $equityType)
                                                <option value="{{ $equityType->id }}">{{ $equityType->name }}</option>
                                            @endforeach
                                        </select>
                                    </div> --}}
                                    <div class="input-holder">
                                        <label for="equityAccountName" class="">Account Name</label>
                                        <input type="text" name="equityAccountName" id="equityAccountName" class="input">
                                    </div>

                                    <div class="input-holder mt-8">
                                        <label for="equityDescription" class="">Description</label>
                                        <textarea name="equityDescription" placeholder="Explain the purpose of this account.." id="equityDescription" class=""></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="btns-holder">
                                <button class="button-gray-outline closeAccountModal">
                                    Cancel
                                </button>
                                <button class="button-blue">
                                    Create
                                </button>
                            </div>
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

<script>
    document.addEventListener('DOMContentLoaded', () => {



    });

    $(function () {
        const accountModalEl = document.getElementById('accountModal');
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
        const accountModal = new Modal(accountModalEl, options, instanceOptions);

        $(document).on('click', '.closeAccountModal', function (e) {
            e.preventDefault();
            if (document.activeElement) {
                document.activeElement.blur();
            }
            accountModal.hide();
        });

        $(document).on('click', '.addNewAccountButton', function (e) {
            e.preventDefault();
            accountModal.show();
        });

        $(document).on('click', '.editAccount', function (e) {
            e.preventDefault();
            accountModal.show();
        });
    });
</script>
@endsection
