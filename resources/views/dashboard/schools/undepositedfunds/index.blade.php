@extends('dashboard.layouts.default')
@section('title', 'Manage Generated Codes')
@section('page_heading', 'Manage Generated Codes')
@section('content')

<div class="flex items-start md:items-center justify-between">
    <div>
        <h1 class="font-semibold text-gray-900">Generated Codes</h1>
        <p class="text-sm text-gray-500 mt-1">Previously generated codes management and monitoring</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <button class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-9 px-4 py-2">
            <i data-lucide="refresh-cw" class="w-4 h-4 mr-2"></i>
            Refresh
        </button>
        <button id="exportCSV" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] bg-primary text-white hover:bg-primary/90 h-9 px-4 py-2" @disabled(count($codes) <= 0)>
            <i data-lucide="download" class="w-4 h-4 mr-2"></i>
            Export
        </button>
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
                    <input id="searchCodesTable" type="search" class="placeholder:text-muted-foreground border-0 flex h-9 w-full min-w-[200px] rounded-md px-3 py-1 text-base bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 pl-10" placeholder="Search by code, totals..." value="" @disabled(count($codes) <= 0)>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border-0 shadow-black/5 ">
    <div class="p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <p class="text-sm text-gray-500"><span id="codesTableInfo">Showing - of - codes</span></p>
            </div>
        </div>
        <div class="table-holder">
            <div class="overflow-x-auto">
                <div class="relative w-full overflow-x-auto">
                    <table id="codesTable">
                        <thead>
                            <tr>
                                <th>Date/Time</th>
                                <th>Code</th>
                                <th>Pending Deposits</th>
                                <th>Total Amount</th>
                                <th>Paid</th>
                                <th>Balance</th>
                                <th>Reference</th>
                                <th>Status</th>
                                <th class="no-sort">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($codes as $code)
                                @php
                                    $pendingItems = (int) ($code->pending_items_count ?? $code->total_items ?? 0);
                                @endphp
                                <tr data-id="{{ $code->id }}">
                                    <td>
                                        <div class="font-mono text-sm">
                                            <div class="font-medium">{{ optional($code->created_at)->format('Y-m-d') }}</div>
                                            <div class="text-gray-500">{{ optional($code->created_at)->format('H:i:s') }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="font-bold text-blue-700">
                                            {{ $code->reference_code }}
                                        </div>
                                    </td>
                                    <td>
                                        {{ $pendingItems }}
                                    </td>
                                    <td>
                                        {{ strtoupper((string) $code->currency) }} {{ number_format((float) $code->total_amount, 2) }}
                                    </td>
                                    <td>
                                        <span class="text-green-600">
                                            {{ strtoupper((string) $code->currency) }} {{ number_format((float) $code->total_paid, 2) }}
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $balance = (float) ($code->overpaid_amount ?? 0) - (float) ($code->remaining_amount ?? 0);
                                            $balClass = $balance > 0 ? 'text-green-600' : ($balance < 0 ? 'text-red-600' : 'text-gray-500');
                                        @endphp
                                        <span class="{{ $balClass }}">
                                            {{ $balance > 0 ? '+' : ($balance < 0 ? '-' : '') }}
                                            {{ strtoupper((string) $code->currency) }} {{ number_format(abs($balance), 2) }}
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $depEnc = encrypt($code->id);
                                            $incomeUrl = route('income.index') . '?deposit_id=' . $depEnc;
                                        @endphp
                                        <a class="text-blue-600 hover:underline" href="{{ $incomeUrl }}">View incomes</a>
                                    </td>
                                    <td>
                                        @php
                                            $status = (string) ($code->status ?? \App\Models\SchoolUndepositedDeposit::STATUS_UNPAID);
                                            $statusClass = match ($status) {
                                                \App\Models\SchoolUndepositedDeposit::STATUS_PAID => 'success',
                                                \App\Models\SchoolUndepositedDeposit::STATUS_PARTIAL => 'warning',
                                                default => 'info',
                                            };
                                        @endphp
                                        <span class="status-badge {{ $statusClass }}">{{ ucwords($status) }}</span>
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            <a href="#" class="view-link">
                                                <i data-lucide="eye" class="w-4 h-4"></i>
                                            </a>
                                            @if($status === \App\Models\SchoolUndepositedDeposit::STATUS_UNPAID)
                                            <a href="#" class="action-btn delete-link" type="button">
                                                <i data-lucide="trash" class="w-4 h-4"></i>
                                            </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div id="codesTablePagination" class="pagination mt-10"></div>
    </div>
</div>


<div id="viewDetailsModal" tabindex="-1" aria-hidden="true" class="so-modal hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-lg shadow-sm">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    View Details
                    <div class="text-muted-foreground text-sm font-normal">Funds that were included while generating this code.</div>
                </h3>
                <button type="button" class="closeViewDetailsModal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                    <i data-lucide="X" class="w-5 h-5"></i>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <div class="p-4 md:p-5">

                <div id="codeItemsContainer" class="grid md:grid-cols-2 gap-2 max-h-[320px] overflow-y-scroll">
                    <div class="text-sm text-gray-500">Loading...</div>
                </div>

                <hr class="my-4" />

                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" class="closeViewDetailsModal block items-center border bg-background text-foreground hover:bg-accent hover:text-accent-foreground focus:ring-4 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Close
                    </button>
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
<!-- DataTables Buttons -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

<script>
    $(function () {
        let codesTable = $('#codesTable').DataTable({
            buttons: [
                {
                    extend: 'csvHtml5',
                    title: 'generatedcodes_export',
                    exportOptions: {
                        columns: ':visible:not(:last-child)',
                    }
                }
            ],
            order: [],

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
                $('#codesTable_paginate')
                    .detach()
                    .appendTo('#codesTablePagination');

                // Hide pagination container if no records to show
                if (pageInfo.recordsDisplay === 0) {
                    $('#codesTablePagination').hide();
                } else {
                    $('#codesTablePagination').show();
                }
                $('#codesTableInfo').text(
                    `Showing ${pageInfo.end} of ${pageInfo.recordsDisplay} codes`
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

        $('#exportCSV').on('click', function (e) {
            e.preventDefault();
            codesTable.button('.buttons-csv').trigger();
        });

        const activeFilters = {
            search: false,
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
        $(document).on('input', '#searchCodesTable', function (e) {
            e.preventDefault();
            clearTimeout(searchTimeout);

            const query = this.value.trim();

            updateFilterCount('search', query !== '');
            searchTimeout = setTimeout(() => {
                codesTable.search(query).draw();
            }, 250);
        });

        $(document).on('click', '.clear-filter', function (e) {
            e.preventDefault();

            // reset inputs
            $('#searchCodesTable').val('');

            // reset DataTable
            codesTable.search('').columns().search('').draw();
            // redraw
            codesTable.draw();
            $('.count-filter').text(0);
            $('.count-filter').addClass('hidden').removeClass('inline-flex');
            $('.clear-filter').addClass('hidden').removeClass('inline-flex');
            Object.keys(activeFilters).forEach(key => {
                activeFilters[key] = false;
            });
        });


        const detailsModalEl = document.getElementById('viewDetailsModal');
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
        const detailsModal = new Modal(detailsModalEl, options, instanceOptions);


        $(document).on('click', '#codesTable .view-link', function (e) {
            e.preventDefault();
            let id = $(this).closest('tr').data('id');
            const $container = $('#codeItemsContainer');
            const itemsUrlTemplate = "{{ route('schools.undeposited.codes.items', ['school' => $school->id, 'deposit' => '__ID__']) }}";
            $container.html('<div class="text-sm text-gray-500">Loading...</div>');
            const url = itemsUrlTemplate.replace('__ID__', id);
            $.getJSON(url)
                .done(function (resp) {
                    const items = resp.items || [];
                    if (!items.length) {
                        $container.html('<div class="text-sm text-gray-500">No pending items found.</div>');
                        return;
                    }
                    const cards = items.map(function (item) {
                        return `
                            <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                                <h4 class="text-sm font-semibold mb-3 text-blue-900">Fund Information</h4>
                                <div class="space-y-2">
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600">Student:</span>
                                        <span class="font-medium text-blue-600">${item.student} (${item.adm})</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600">Invoice:</span>
                                        <span class="font-medium">${item.invoice}</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600">Date:</span>
                                        <span class="font-medium">${item.date} ${item.time}</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600">Bank Account:</span>
                                        <span class="status-badge warning">${item.account}</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600">Amount:</span>
                                        <span class="font-bold">${item.currency} ${item.amount}</span>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                    $container.html(cards.join(''));
                })
                .fail(function () {
                    $container.html('<div class="text-sm text-red-600">Failed to load items.</div>');
                });
            detailsModal.show();
        });

        $(document).on('click', '#codesTable .delete-link', function (e) {
            e.preventDefault();
            const $row = $(this).closest('tr');
            const id = $row.data('id');
            if (!id) return;
            if (!confirm('Delete this generated code? This will reset its items back to Undeposited.')) return;

            const deleteUrlTemplate = "{{ route('schools.undeposited.codes.delete', ['school' => $school->id, 'deposit' => '__ID__']) }}";
            const url = deleteUrlTemplate.replace('__ID__', id);
            $.ajax({
                url,
                type: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function () {
                    const dt = $('#codesTable').DataTable();
                    dt.row($row).remove().draw(false);
                },
                error: function (xhr) {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to delete code.';
                    alert(msg);
                }
            });
        });

        $(document).on('click', '.closeViewDetailsModal', function (e) {
            e.preventDefault();
            if (document.activeElement) {
                document.activeElement.blur();
            }
            detailsModal.hide();
        });


    });
</script>


@endsection
