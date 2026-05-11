@extends('dashboard.layouts.default')
@section('title', 'Transactions')
@section('page_heading', 'School Details')
@section('content')
<div class="flex flex-col md:flex-row flex-1 gap-6">
    <div class="w-full md:w-64 lg:w-80 space-y-4">
        <div class="bg-card text-card-foreground flex flex-col gap-6 p-4 rounded-xl shadow-sm border-0 shadow-black/5">
            <h3 class="font-semibold text-gray-900 mb-4">Search &amp; Filters</h3>
            <div class="space-y-4">
                <div>
                    <label class="flex items-center gap-2 text-sm leading-none font-medium select-none" for="search">Search Schools</label>
                    <div class="relative mt-1">
                        <i data-lucide="search" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4"></i>
                        <input type="search" id="searchSchoolsTable" class="flex h-9 w-full min-w-0 rounded-md border-0 px-3 py-1 text-base bg-input-background transition-[color,box-shadow] outline-none file:inline-flex disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm placeholder:text-muted-foreground pl-10" placeholder="School name...">
                    </div>
                </div>
                {{-- <div>
                    <label class="flex items-center gap-2 text-sm leading-none font-medium select-none" for="city">City</label>
                    <select name="city" id="citySelect" class="mt-1 border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 w-full">
                        <option value="">All cities</option>
                        <option value="Bulawayo">Bulawayo</option>
                        <option value="Harare">Harare</option>
                        <option value="Mutare">Mutare</option>
                    </select>
                </div> --}}
                <div>
                    <label class="flex items-center gap-2 text-sm leading-none font-medium select-none" for="currency">Primary Currency</label>
                    <select name="currency" id="currencySelect" class="mt-1 border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 w-full">
                        <option value="">All currencies</option>
                        <option value="usd">USD</option>
                        <option value="zwl">ZWL</option>
                    </select>
                </div>
                <div>
                    <label class="flex items-center gap-2 text-sm leading-none font-medium select-none" for="bank">Primary Bank</label>
                    <select name="bank" id="bankSelect" class="mt-1 border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 w-full">
                        <option value="">All banks</option>
                        @foreach(($primaryBanks ?? collect()) as $bank)
                            <option value="{{ $bank }}">{{ ucfirst($bank) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="flex items-center gap-2 text-sm leading-none font-medium select-none" for="status">Integration Status</label>
                    <select name="status" id="statusSelect" class="mt-1 border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 w-full">
                        <option value="">All statuses</option>
                        @foreach(\App\Models\School::statuses() as $s)
                            <option value="{{ $s }}">{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="pt-2 border-t border-gray-200">
                    <button class="clear-filter inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-9 px-4 py-2 w-full">Clear All Filters
                    </button>
                </div>
            </div>
        </div>
        <div class="bg-card text-card-foreground flex flex-col gap-6 p-4 rounded-xl shadow-sm border-0 shadow-black/5">
            <h3 class="font-semibold text-gray-900 mb-4">Quick Stats</h3>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Total Schools</span>
                    <span class="font-medium">{{ $totalSchools ?? 0 }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Active Integrations</span>
                    <span class="font-medium text-green-600">{{ $activeCount ?? 0 }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Pending Setup</span>
                    <span class="font-medium text-orange-600">{{ $pendingCount ?? 0 }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Inactive</span>
                    <span class="font-medium text-red-600">{{ $inactiveCount ?? 0 }}</span>
                </div>
            </div>
        </div>
        {{-- <div class="bg-card text-card-foreground flex flex-col gap-6 p-4 rounded-xl shadow-sm border-0 shadow-black/5">
            <h3 class="font-semibold text-gray-900 mb-4">Regional Distribution</h3>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i data-lucide="map-pin" class="w-3 h-3 text-gray-400"></i>
                        <span class="text-sm text-gray-600">Harare</span>
                    </div>
                    <span class="font-medium">324</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i data-lucide="map-pin" class="w-3 h-3 text-gray-400"></i>
                        <span class="text-sm text-gray-600">Bulawayo</span>
                    </div>
                    <span class="font-medium">198</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i data-lucide="map-pin" class="w-3 h-3 text-gray-400"></i>
                        <span class="text-sm text-gray-600">Other Cities</span>
                    </div>
                    <span class="font-medium">325</span>
                </div>
            </div>
        </div> --}}
    </div>
    <div class="w-full md:w-[70%] xl:w-full  space-y-6">
        <div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border-0 shadow-black/5">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-semibold text-gray-900">Schools Directory</h2>
                    <div class="flex items-center gap-2">
                        <span id="schoolsTableInfo" class="inline-flex items-center justify-center rounded-md border px-2 py-0.5 text-xs font-medium w-fit whitespace-nowrap shrink-0 focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] transition-[color,box-shadow] overflow-hidden bg-blue-50 text-blue-700 border-blue-200">- schools</span>
                        <button id="exportCSV" class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-8 rounded-md gap-1.5 px-3">Export List</button>
                    </div>
                </div>
                <div class="table-holder-half">
                    <div class="overflow-x-auto">
                        <div class="w-full overflow-x-auto">
                            <table id="schoolsTable">
                                <thead>
                                    <tr>
                                        <th>School</th>
                                        <th>Address</th>
                                        <th>Bank Accounts</th>
                                        <th>Currency</th>
                                        {{-- <th>Auto-match %</th> --}}
                                        {{-- <th>Open Exceptions</th> --}}
                                        <th>Last Feed</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(($schools ?? collect()) as $school)
                                        <tr data-id="{{ encrypt($school->id) }}" data-url="{{ route('schools.details', ['id' => encrypt($school->id)]) }}">
                                            <td data-order="{{ $school->name ?? '—' }}" data-filter="{{ $school->name ?? '—' }}">
                                            <div>
                                                    <div class="font-medium">{{ $school->name ?? '—' }}</div>
                                                <div class="text-gray-500 flex items-center gap-1 mt-1">
                                                        <span>{{ $school->total_students ?? 0 }} students</span>
                                                    <span>•</span>
                                                        <span>{{ $school->sch_address ?? '—' }}</span>
                                                    </div>
                                            </div>
                                        </td>
                                            <td data-order="{{ $school->sch_address ?? '—' }}" data-filter="{{ $school->sch_address ?? '—' }}">
                                            <div class="flex items-center gap-2">
                                                <i data-lucide="map-pin" class="w-4 text-gray-400"></i>
                                                    <span>{{ $school->sch_address ?? '—' }}</span>
                                            </div>
                                        </td>
                                            @php
                                                $primary = $school->accounts->firstWhere('type', \App\Models\SchoolAccount::TYPE_PRIMARY);
                                                $primaryBank = $primary?->bank_name ?? '—';
                                            @endphp
                                            <td data-order="{{ $primaryBank }}" data-filter="{{ $primaryBank }}">
                                            <div class="flex items-center gap-2">
                                                <i data-lucide="building" class="w-4 h-4 text-gray-400"></i>
                                                    <span class="font-medium">{{ $school->accounts_count }}</span>
                                                <span class="text-sm text-gray-500">accounts</span>
                                            </div>
                                        </td>
                                        <td>
                                                <span class="simple-badge {{ 'USD' ? 'success' : 'info' }}">{{ 'USD' }}</span>
                                        </td>
                                        {{-- <td>
                                            <div class="flex items-center gap-2">
                                                <i data-lucide="trending-up" class="w-4 h-4 text-blue-600"></i>
                                                <span class="font-medium text-blue-600">94.2%</span>
                                            </div>
                                        </td> --}}
                                        {{-- <td>
                                            <div class="flex items-center gap-2">
                                                <i data-lucide="triangle-alert" class="w-4 h-4 text-orange-500"></i>
                                                <span class="font-medium">3</span>
                                            </div>
                                        </td> --}}
                                        <td>
                                            <div class="text-sm">
                                                    <div>{{ $school->updated_at?->format('m/d/Y') }}</div>
                                                    <div class="text-gray-500">{{ $school->updated_at?->format('H:i:s') }}</div>
                                            </div>
                                        </td>
                                        <td>
                                                @php
                                                    $badgeClass = 'success';
                                                    if ($school->status === \App\Models\School::STATUS_PENDING) {
                                                        $badgeClass = 'warning';
                                                    } elseif (in_array($school->status, [\App\Models\School::STATUS_INACTIVE, \App\Models\School::STATUS_SUSPENDED])) {
                                                        $badgeClass = 'danger';
                                                    }
                                                @endphp
                                                <span class="status-badge {{ $badgeClass }}">{{ ucfirst($school->status) }}</span>
                                        </td>
                                        <td>
                                            <div class="action-btns">
                                                <a href="{{ route('schools.details', ['id' => encrypt($school->id)]) }}" class="view-link">
                                                    <i data-lucide="external-link" class="w-4 h-4"></i>
                                                </a>
                                                {{-- <button id="actionDropdown{{ $school->id }}" data-dropdown-toggle="dropdownAction{{ $school->id }}" class="action-btn" type="button">
                                                    <i data-lucide="ellipsis" class="w-4 h-4"></i>
                                                </button>
                                                    <div id="dropdownAction{{ $school->id }}" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow-sm w-44 ">
                                                        <ul class="py-2 text-sm text-gray-700" aria-labelledby="actionDropdown{{ $school->id }}">
                                                        <li>
                                                            <button class="add_accounts flex items-center gap-2 px-4 py-2 hover:bg-gray-100 w-full">
                                                                <i data-lucide="landmark" class="w-4 h-4"></i> Add Accounts
                                                            </button>
                                                        </li>
                                                    </ul>
                                                </div> --}}
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div id="schoolsTablePagination" class="pagination mt-10"></div>
            </div>
        </div>
    </div>
</div>

{{-- <div id="add-account-modal" tabindex="-1" aria-hidden="true" class="so-modal hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-md max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-lg shadow-sm">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                <h3 class="text-md font-semibold text-gray-900">
                    Add Accounts for (<span id="school_name"></span>)
                </h3>
                <button type="button" class="close_modal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" data-modal-toggle="add-account-modal">
                    <i data-lucide="X" class="w-5 h-5"></i>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <form class="p-4 md:p-5" method="POST" action="{{ route('schools.accounts.store') }}">
                @csrf
                <input type="hidden" id="school_id" name="school_id" value="">
                <div class="grid gap-4 mb-4 grid-cols-2">
                    <div class="col-span-2">
                        <label for="primary_account" class="block mb-2 text-sm font-medium text-gray-900">Primary Bank Account</label>
                        <div class="grid items-center gap-1 grid-cols-12">
                            <input type="text" name="primary_bank" id="primary_bank" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400 disabled:pointer-events-none disabled:opacity-50 col-span-4" placeholder="Enter Bank Name">
                            <input type="text" name="primary_account" id="primary_account" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400 disabled:pointer-events-none disabled:opacity-50 col-span-8" placeholder="Enter Account No.">

                        </div>
                    </div>
                    <hr class="col-span-2">
                    <div class="col-span-2">
                        <label for="local_account" class="block mb-2 text-sm font-medium text-gray-900">Local Bank Account</label>
                        <div class="grid items-center gap-1 grid-cols-12">
                            <input type="text" name="local_bank" id="local_bank" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400 disabled:pointer-events-none disabled:opacity-50 col-span-4" placeholder="Enter Bank Name">
                            <input type="text" name="local_account" id="local_account" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400 disabled:pointer-events-none disabled:opacity-50 col-span-8"placeholder="Enter Account No.">
                        </div>
                    </div>
                    <hr class="col-span-2">
                    <div class="col-span-2">
                        <label for="savings_account" class="block mb-2 text-sm font-medium text-gray-900">Savings Account</label>
                        <div class="grid items-center gap-1 grid-cols-12">
                            <input type="text" name="savings_bank" id="savings_bank" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400 disabled:pointer-events-none disabled:opacity-50 col-span-4" placeholder="Enter Bank Name">
                            <input type="text" name="savings_account" id="savings_account" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400 disabled:pointer-events-none disabled:opacity-50 col-span-8" placeholder="Enter Account No.">
                        </div>
                    </div>
                    <hr class="col-span-2">
                    <!-- <div class="col-span-2">
                        <label for="cash_hand_account" class="block mb-2 text-sm font-medium text-gray-900">Cash on Hand Account</label>
                        <div class="grid items-center gap-1 grid-cols-12">
                            <input type="text" name="cash_hand_bank" id="cash_hand_bank" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400 disabled:pointer-events-none disabled:opacity-50 col-span-4" placeholder="Enter Bank Name">
                            <input type="text" name="cash_hand_account" id="cash_hand_account" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400 disabled:pointer-events-none disabled:opacity-50 col-span-8" placeholder="Enter Account No.">
                        </div>
                    </div>
                    <hr class="col-span-2"> -->
                </div>
                <button type="submit" class="text-white block items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center ml-auto">
                    Save
                </button>
            </form>
        </div>
    </div>
</div> --}}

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
    $(function() {
        $('#main-search-input').attr('placeholder', 'Search schools...');
        let schoolsTable = $('#schoolsTable').DataTable({
            order: [[0, 'asc']],
            buttons: [
                {
                    extend: 'csvHtml5',
                    title: 'schools_export',
                    exportOptions: {
                        columns: ':visible', // only export visible columns
                        format: {
                            body: function (data, row, column, node) {
                                // Create a temporary element to strip tags
                                const temp = document.createElement('div');
                                temp.innerHTML = data;

                                // Get clean text, remove newlines & multiple spaces
                                return temp.textContent
                                    .replace(/\s+/g, ' ')   // collapse whitespace
                                    .trim();
                            }
                        }
                    }
                }
            ],
            columnDefs: [
                {
                    targets: 'no-sort',
                    orderable: false
                },

            ],
            dom: 'Btp',
            drawCallback: function () {
                // Re-initialize Flowbite dropdowns after pagination / search / ordering
                initFlowbite();

                const api = this.api();
                const pageInfo = api.page.info();

                // Move pagination controls to custom container
                $('#schoolsTable_paginate')
                    .detach()
                    .appendTo('#schoolsTablePagination');

                // Hide pagination container if no records to show
                if (pageInfo.recordsDisplay === 0) {
                    $('#schoolsTablePagination').hide();
                } else {
                    $('#schoolsTablePagination').show();
                }
                $('#schoolsTableInfo').text(
                    `${pageInfo.recordsDisplay} schools`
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

        //export CSV
        $('#exportCSV').on('click', function (e) {
            e.preventDefault();
            schoolsTable.button('.buttons-csv').trigger();
        });

        let searchTimeout;
        $(document).on('input', '#searchSchoolsTable', function (e) {
            e.preventDefault();
            clearTimeout(searchTimeout);

            const query = this.value.trim();
            searchTimeout = setTimeout(() => {
                schoolsTable.column(0).search(query).draw();
                // schoolsTable.column(0).search(query);
                // schoolsTable.column(1).search(query);
                // schoolsTable.draw();
            }, 250);
        });

        $(document).on('input', '#main-search-input', function (e) {
            e.preventDefault();
            clearTimeout(searchTimeout);

            const query = this.value.trim();
            searchTimeout = setTimeout(() => {
                schoolsTable.column(0).search(query).draw();
            }, 250);
        });

        // 🎯 Cities filter
        $('#citySelect').on('change', function () {
            let val = schoolsTable.column(1).search(this.value).draw();
        });

        // 🎯 Currency filter
        $('#currencySelect').on('change', function () {
            let val = schoolsTable.column(3).search(this.value).draw();
        });

        // 🎯 Bank filter
        $('#bankSelect').on('change', function () {
            let val = schoolsTable.column(2).search(this.value).draw();
        });

        // 🎯 Status filter
        $('#statusSelect').on('change', function () {
            let val = schoolsTable.column(5).search(this.value).draw();
        });

        $(document).on('click', '.clear-filter', function (e) {
            e.preventDefault();
            // reset inputs
            $('#main-search-input').val('');
            $('#searchSchoolsTable').val('');
            $('#citySelect').val('');
            $('#currencySelect').val('');
            $('#statusSelect').val('');
            $('#bankSelect').val('');

            // reset DataTable
            schoolsTable.search('').columns().search('').draw();
        });

        // const addAccountsModalEl = document.getElementById('add-account-modal');
        // const options = {
        //         placement: 'center',
        //         backdrop: 'dynamic',
        //         closable: false,
        //     };
        //     // instance options object
        //     const instanceOptions = {
        //         id: 'modalEl',
        //         override: true
        //     };
        // const addAccountsModal = new Modal(addAccountsModalEl, options, instanceOptions);

        // $(document).on('click', '.add_accounts', function (e) {
        //     e.preventDefault();
        //     let school_id = $(this).closest('tr').data('id');
        //     let school_name = ($(this).closest('tr').find('td:first-child').data('order') || '');
        //     school_name = school_name.length > 20 ? `${school_name.slice(0, 20)}...` : school_name;

        //     $(addAccountsModalEl).find('#school_id').val(school_id);
        //     $(addAccountsModalEl).find('#school_name').html(school_name);
        //     addAccountsModal.show();


        // });
        // $(document).on('click', '#add-account-modal .close_modal', function (e) {
        //     e.preventDefault();
        //     if (document.activeElement) {
        //         document.activeElement.blur(); // removes focus from button or input inside modal
        //     }
        //     addAccountsModal.hide();
        // });

        $(document).on('click', '#schoolsTable tbody tr' , function (e) {
            if ($(e.target).closest('.actions, a, button').length > 0) {
                return; // let the button/link do its normal thing
            }
            let url = $(this).data('url');
            window.location.href=url;
        });
    });

</script>
@endsection

