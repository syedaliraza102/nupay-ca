@extends('dashboard.layouts.default')
@section('title', 'Master Invoices')
@section('page_heading', 'Master Invoices')
@section('beforeCSS')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endsection
@section('content')
    <div class="pr-9">
        <section class="main-header">
            <h2>Master Invoices</h2>
            <div class="btns-holder">
                <button class="button-gray-outline with-icons exportButton" type="button">
                    <i data-lucide="download"></i>
                    Export
                </button>
                <button class="button-blue with-icon addNewInvoiceButton" type="button">
                    <i data-lucide="plus" class=""></i>
                    New
                </button>
                <button class="border border-gray-500 px-2 py-1 rounded-sm text-gray-500 hover:bg-gray-500 hover:text-white" type="button">
                    <i data-lucide="filter" class="w-4 h-4"></i>
                </button>
            </div>
        </section>

        <section class="main-filter">
            <div class="status-filter">
                <select name="status" id="">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div class="divider"></div>
            <div
                x-data="{
                    open: false,
                    query: '',
                    search() {
                        console.log(this.query); // your live search logic here
                    }
                }"
                class="relative flex items-center"
            >
                <div
                    class="flex items-center overflow-hidden rounded-lg border border-slate-400 bg-white transition-all duration-300"
                    :class="open ? 'w-64 px-3 h-10' : 'w-14 h-10 justify-center cursor-pointer'"
                    @click="if(!open){ open = true; $nextTick(() => $refs.input.focus()) }"
                >

                    <i data-lucide="search" class="w-5 h-5 text-slate-500 shrink-0"></i>
                    <input
                        x-ref="input"
                        x-show="open"
                        x-model="query"
                        @keyup="search()"
                        @blur="if(!query) open = false"
                        type="text"
                        placeholder="Search..."
                        class="ml-2 w-full border-none bg-transparent outline-none text-slate-600 text-sm"
                    />
                </div>
            </div>
            <div class="time-filter">
                <select name="time" id="">
                    <option value="">All Time</option>
                    <option value="week">7 Days</option>
                    <option value="month">This Month</option>
                    <option value="lastmonth">Last Month</option>
                    <option value="year">This Year</option>
                </select>
            </div>
        </section>

        <section class="main-body">
            <div class="new-table-holder">
                <div class="overflow-x-auto max-h-[70vh] overflow-y-auto">
                    <div class="relative w-full">
                        <table id="invoicesTable">
                            <thead>
                                <tr>
                                    <th>
                                        <input type="checkbox" name="checkall">
                                    </th>
                                    <th>Name</th>
                                    <th>Session</th>
                                    <th>Amount</th>
                                    <th>Assigned</th>
                                    <th>Total Due</th>
                                    <th>Paid</th>
                                    <th>Balance Due</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="checkbox" name="item" value="1">
                                    </td>
                                    <td>
                                        <div class="title">School Fees Term 1 2026</div>
                                        <div class="subtitle">Inv-1-12-2026</div>
                                    </td>
                                    <td>
                                        <div class="session">2026</div>
                                        <div class="term">Term 1</div>
                                    </td>
                                    <td>
                                        <div class="amount">
                                            $150.00
                                        </div>
                                    </td>
                                    <td>
                                        <div class="assigned">
                                            <div class="icon"><i data-lucide="users"></i></div>
                                            2
                                        </div>
                                    </td>
                                    <td class="font-semibold">
                                        $300.00
                                    </td>
                                    <td class="font-semibold">
                                        $0.00
                                    </td>
                                    <td class="font-semibold">
                                        $300.00
                                    </td>
                                    <td>
                                        <span class="new-status-badge active">
                                            active
                                        </span>
                                    </td>
                                    <td>
                                        10/01/2026
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <input type="checkbox" name="item" value="1">
                                    </td>
                                    <td>
                                        <div class="title">School Fees Term 1 2026</div>
                                        <div class="subtitle">Inv-1-12-2026</div>
                                    </td>
                                    <td>
                                        <div class="session">2026</div>
                                        <div class="term">Term 1</div>
                                    </td>
                                    <td>
                                        <div class="amount">
                                            $150.00
                                        </div>
                                    </td>
                                    <td>
                                        <div class="assigned">
                                            <div class="icon"><i data-lucide="users"></i></div>
                                            2
                                        </div>
                                    </td>
                                    <td class="font-semibold">
                                        $300.00
                                    </td>
                                    <td class="font-semibold">
                                        $0.00
                                    </td>
                                    <td class="font-semibold">
                                        $300.00
                                    </td>
                                    <td>
                                        <span class="new-status-badge active">
                                            active
                                        </span>
                                    </td>
                                    <td>
                                        10/01/2026
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <input type="checkbox" name="item" value="1">
                                    </td>
                                    <td>
                                        <div class="title">School Fees Term 1 2026</div>
                                        <div class="subtitle">Inv-1-12-2026</div>
                                    </td>
                                    <td>
                                        <div class="session">2026</div>
                                        <div class="term">Term 1</div>
                                    </td>
                                    <td>
                                        <div class="amount">
                                            $150.00
                                        </div>
                                    </td>
                                    <td>
                                        <div class="assigned">
                                            <div class="icon"><i data-lucide="users"></i></div>
                                            2
                                        </div>
                                    </td>
                                    <td class="font-semibold">
                                        $300.00
                                    </td>
                                    <td class="font-semibold">
                                        $0.00
                                    </td>
                                    <td class="font-semibold">
                                        $300.00
                                    </td>
                                    <td>
                                        <span class="new-status-badge active">
                                            active
                                        </span>
                                    </td>
                                    <td>
                                        10/01/2026
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <input type="checkbox" name="item" value="1">
                                    </td>
                                    <td>
                                        <div class="title">School Fees Term 1 2026</div>
                                        <div class="subtitle">Inv-1-12-2026</div>
                                    </td>
                                    <td>
                                        <div class="session">2026</div>
                                        <div class="term">Term 1</div>
                                    </td>
                                    <td>
                                        <div class="amount">
                                            $150.00
                                        </div>
                                    </td>
                                    <td>
                                        <div class="assigned">
                                            <div class="icon"><i data-lucide="users"></i></div>
                                            2
                                        </div>
                                    </td>
                                    <td class="font-semibold">
                                        $300.00
                                    </td>
                                    <td class="font-semibold">
                                        $0.00
                                    </td>
                                    <td class="font-semibold">
                                        $300.00
                                    </td>
                                    <td>
                                        <span class="new-status-badge active">
                                            active
                                        </span>
                                    </td>
                                    <td>
                                        10/01/2026
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div id="invoicesTablePagination" class="pagination mt-10"></div>
        </section>
    </div>

@endsection

@section('JS')
<!-- Jquery CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<!-- Datatable JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.21/js/jquery.dataTables.min.js" integrity="sha512-BkpSL20WETFylMrcirBahHfSnY++H2O1W+UnEEO4yNIl+jI2+zowyoGJpbtk6bx97fBXf++WJHSSK2MV4ghPcg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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
        // Custom filters (term + session) for client-side table
        $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
            if (settings.nTable && settings.nTable.id !== 'invoicesTable') return true;
            const termVal = ($('#termFilter').val() || '').toString();
            const sessionVal = ($('#sessionFilter').val() || '').toString();
            const rowNode = settings.aoData[dataIndex].nTr;
            const rowTerm = ($(rowNode).data('term-id') || '').toString();
            const rowSession = ($(rowNode).data('session-id') || '').toString();
            if (termVal && rowTerm !== termVal) return false;
            if (sessionVal && rowSession !== sessionVal) return false;
            return true;
        });

        let invoicesTable = $('#invoicesTable').DataTable({
            order: [],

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
                $('#invoicesTable_paginate')
                    .detach()
                    .appendTo('#invoicesTablePagination');

                // Hide pagination container if no records to show
                if (pageInfo.recordsDisplay === 0) {
                    $('#invoicesTablePagination').hide();
                } else {
                    $('#invoicesTablePagination').show();
                }
                $('#invoicesTableInfo').text(
                    `Showing ${pageInfo.end} of ${pageInfo.recordsDisplay} master invoices`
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


        $('.select2').select2();

        // Filter handlers
        $('#termFilter, #sessionFilter').on('change', function () {
            invoicesTable.draw();
        });

        // Make whole row clickable (except interactive elements)
        $(document).on('click', '#invoicesTable tbody tr', function (e) {
            if ($(e.target).closest('.actions, a, button').length > 0) {
                return;
            }
            const href = $(this).data('href');
            if (href) {
                window.location.href = href;
            }
        });

        const item = `
            <div class="item">
                <div class="col-span-6">
                    <input name="item[title][]" class="input" placeholder="e.g., Tuition Fees">
                </div>
                <div class="col-span-4">
                    <input type="number" name="item[amount][]" class="input amount-input" placeholder="0.00" min="0" step="0.01">
                </div>
                <div class="col-span-2 flex justify-end">
                    <button class="remove-item" type="button" disabled="true">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        `;


        $(document).on('click', '#invoicesModal #addItem', function (e) {
            e.preventDefault();

            let itemsHolder = $('#itemsHolder');

            itemsHolder.append(item);
            lucide.createIcons({ icons: lucide.icons });
            if(itemsHolder.find('.item').length > 1){
                itemsHolder.find('.remove-item').prop('disabled', false);
            }

        });

        $(document).on('click', '#invoicesModal #itemsHolder .remove-item', function (e) {
            e.preventDefault();
            $(this).closest('.item').remove();
            let itemsHolder = $('#itemsHolder');
            if(itemsHolder.find('.item').length <= 1){
                itemsHolder.find('.remove-item').prop('disabled', true);
            }
            let total = 0;

            $('.amount-input').each(function () {
                let val = parseFloat($(this).val()) || 0;
                total += val;
            });
            let finalTotal = total.toFixed(2);
            // Display total in some element
            $('.total-amount').text(finalTotal);
            $('.total-amount-input').val(finalTotal);
        });


        $(document).on('input', '.amount-input', function () {
            let total = 0;

            $('.amount-input').each(function () {
                let val = parseFloat($(this).val()) || 0;
                total += val;
            });
            let finalTotal = total.toFixed(2);
            // Display total in some element
            $('.total-amount').text(finalTotal);
            $('.total-amount-input').val(finalTotal);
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

        $(document).on('click', '#openInvoicesModal', function (e) {
            e.preventDefault();
            setCurrentDate();
            invoicesModal.show();
        });

        $(document).on('click', '.closeInvoicesModal', function (e) {
            e.preventDefault();
            let itemsHolder = $('#itemsHolder');
            itemsHolder.html(item);
            lucide.createIcons({ icons: lucide.icons });
            $(invoicesModalEl).find('form')[0].reset();
            $('.total-amount').text('0.00');

            if (document.activeElement) {
                document.activeElement.blur();
            }

            invoicesModal.hide();
        });

        // Filter sections by selected class in modal
        $(document).on('change', '#invoicesModal #class', function () {
            const classId = $(this).val();
            const $sectionSelect = $('#invoicesModal #section');

            $sectionSelect.html('<option value="">--Select Section--</option>');

            if (classId) {
                $.ajax({
                    url: "{{ route('get.sections.by.class', ':id') }}".replace(':id', classId),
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


        $('#invoicesModal #accountants').on('select2:select', function (e) {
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
        $('#invoicesModal #accountants').on('select2:unselect', function (e) {
            let unselectedValue = e.params.data.id;

            // If user unselects ALL, allow normal options
            if (unselectedValue === 'all') {
                $(this).val([]).trigger('change');
            }
        });

    });
    setCurrentDate();
</script>
@endsection

