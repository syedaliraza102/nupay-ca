@extends('dashboard.layouts.default')
@section('title', 'Master Invoices')
@section('page_heading', 'Master Invoices')
@section('beforeCSS')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endsection
@section('content')
<div class="flex items-start md:items-center justify-between">
    <div>
        <h1 class="font-semibold text-gray-900">Master Invoices</h1>
        <p class="text-sm text-gray-500 mt-1">Create invoice templates and assign to multiple students</p>
    </div>
    <div class="flex flex-wrap gap-2">
        @directcan('invoice.create')
        <button id="openInvoicesModal" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] bg-primary text-white hover:bg-primary/90 h-9 px-4 py-2">
            <i data-lucide="plus" class="w-4 h-4 mr-2"></i>
            Create Master Invoice
        </button>
        @enddirectcan
    </div>
</div>

<div id="invoicesModal" tabindex="-1" aria-hidden="true" class="so-modal hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-lg shadow-sm">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    Create Master Invoice
                    <div class="text-muted-foreground text-sm font-normal">Create a new invoice template to assign to multiple students</div>
                </h3>
                <button type="button" class="closeInvoicesModal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                    <i data-lucide="X" class="w-5 h-5"></i>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <form class="p-4 md:p-5" method="POST" action="{{ route('invoices.store') }}">
                @csrf
                <div class="grid gap-4 mb-4 grid-cols-2">
                    <div class="col-span-2 sm:col-span-1">
                        <label for="title" class="block mb-2 text-sm font-medium text-gray-900">Title <span class="text-red-500">*</span></label>
                        <input type="text" name="title" id="title" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" placeholder="e.g. Term 3 Fees" required>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label for="code" class="block mb-2 text-sm font-medium text-gray-900">Code <span class="text-red-500">*</span></label>
                        <input type="text" name="code" id="code" value="{{$codeParts['code']}}" class="bg-gray-200 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400 pointer-events-none" placeholder="e.g. T3-2025" required>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label for="accountants" class="block mb-2 text-sm font-medium text-gray-900">Accountants</label>
                        <select id="accountants" name="accountants[]" class="select2" multiple style="width:100% !important;">
                            <option value="all" selected>All</option>
                        @foreach(($accountants ?? collect()) as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>

                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label for="school_term_id" class="block mb-2 text-sm font-medium text-gray-900">Term <span class="text-red-500">*</span></label>
                        <select id="school_term_id" name="school_term_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5" required>
                            <option value="">--Select Term--</option>
                            @foreach(($terms ?? collect()) as $t)
                                <option value="{{ $t->id }}">{{ $t->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-2">
                        <label for="description" class="block mb-2 text-sm font-medium text-gray-900">Description</label>
                        <textarea name="description" id="description" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400"></textarea>
                    </div>
                    <hr class="col-span-2">
                    <div class="col-span-2">
                        <div class="flex items-center justify-between">
                            <label class="block text-sm font-medium text-gray-900">Invoice Items</label>
                            <button id="addItem" class="inline-flex items-center justify-center whitespace-nowrap font-medium transition-all disabled:pointer-events-none disabled:opacity-50 outline-none border bg-background text-foreground hover:bg-accent hover:text-accent-foreground rounded-md gap-1.5 px-2.5 py-4 text-sm h-7" type="button">
                                <i data-lucide="plus" class="w-4 h-4 mr-1"></i>
                                Add Item
                            </button>
                        </div>

                        <div class="border rounded-lg overflow-hidden mt-2">
                            <div class="bg-gray-50 border-b px-3 py-2 grid grid-cols-12 gap-2">
                                <div class="col-span-6 text-sm font-medium text-gray-700">Item</div>
                                <div class="col-span-4 text-sm font-medium text-gray-700">Amount</div>
                                <div class="col-span-2"></div>
                            </div>
                            <div id="itemsHolder" class="divide-y">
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
                            </div>
                            <div class="bg-gray-50 border-t px-3 py-2">
                                <div class="flex items-center justify-between"><span class="text-sm font-medium text-gray-700">Total Amount</span><span class="text-sm font-semibold text-gray-900">$<span class="total-amount">0.00</span> </span></div>
                            </div>
                        </div>
                    </div>
                    <hr class="col-span-2">
                    <div class="col-span-2">
                        <div class="grid gap-4 grid-cols-3">
                            <div class="col-span-1">
                                <label for="unit_amount" class="block mb-2 text-sm font-medium text-gray-900">Unit Amount <span class="text-red-500">*</span></label>
                                <input type="number" name="unit_amount" id="unit_amount" class="total-amount-input bg-gray-200 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400 pointer-events-none" placeholder="0.00">
                            </div>
                            <div class="col-span-1">
                                <label for="currency" class="block mb-2 text-sm font-medium text-gray-900">Currency</label>
                                <select id="currency" name="currency" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:border-blue-600 block w-full p-2.5" required>
                                    @if(!empty($defaultCardCurrency = $defaultCurrency?->code))
                                        <option value="{{ strtoupper($defaultCardCurrency) }}">{{ strtoupper($defaultCardCurrency) }} - {{ $defaultCurrency->name }}</option>
                                    @else
                                        <option value="" disabled selected>Please set a default school currency or ask your school admin.</option>
                                    @endif
                                </select>
                            </div>
                            <div class="col-span-1">
                                <label for="due_date" class="block mb-2 text-sm font-medium text-gray-900">Due Date <span class="text-red-500">*</span></label>
                                <input type="date" name="due_date" id="due_date" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" >
                            </div>
                        </div>

                    </div>
                    <hr class="col-span-2">
{{--                    <div class="col-span-2">--}}
{{--                        <div class="grid gap-4 grid-cols-3">--}}
{{--                            <div class="col-span-1">--}}
{{--                                <label for="session" class="block mb-2 text-sm font-medium text-gray-900">Session</label>--}}
{{--                                <select id="session" name="school_session_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:border-blue-600 block w-full p-2.5">--}}
{{--                                    <option value="">--Select Session--</option>--}}
{{--                                    @isset($sessions)--}}
{{--                                        @foreach($sessions as $s)--}}
{{--                                            <option value="{{ $s->id }}">{{ $s->name }}</option>--}}
{{--                                        @endforeach--}}
{{--                                    @endisset--}}
{{--                                </select>--}}
{{--                            </div>--}}
{{--                            <div class="col-span-1">--}}
{{--                                <label for="class" class="block mb-2 text-sm font-medium text-gray-900">Class</label>--}}
{{--                                <select id="class" name="school_class_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:border-blue-600 block w-full p-2.5">--}}
{{--                                    <option value="">--Select Class--</option>--}}
{{--                                    @isset($classes)--}}
{{--                                        @foreach($classes as $c)--}}
{{--                                            <option value="{{ $c->id }}" data-id="{{ $c->id }}">{{ $c->name }}</option>--}}
{{--                                        @endforeach--}}
{{--                                    @endisset--}}
{{--                                </select>--}}
{{--                            </div>--}}
{{--                            <div class="col-span-1">--}}
{{--                                <label for="section" class="block mb-2 text-sm font-medium text-gray-900">Section</label>--}}
{{--                                <select id="section" name="school_section_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:border-blue-600 block w-full p-2.5">--}}
{{--                                    <option value="">--Select Section--</option>--}}

{{--                                </select>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <hr class="col-span-2">--}}
                </div>
                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">

                    <button type="button" class="closeInvoicesModal block items-center border bg-background text-foreground hover:bg-accent hover:text-accent-foreground focus:ring-4 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Cancel
                    </button>

                    <button name="draft" type="submit" class="block items-center border bg-background text-foreground hover:bg-accent hover:text-accent-foreground focus:ring-4 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Save as Draft
                    </button>

                    <button type="submit" class="text-white block items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Create
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border-0 shadow-black/5 ">
    <div class="p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <p class="text-sm text-gray-500"><span id="invoicesTableInfo">Showing - of - master invoices</span></p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3 mb-4">
            <select id="termFilter" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[180px]">
                <option value="">All Terms</option>
                @foreach(($terms ?? collect()) as $t)
                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                @endforeach
            </select>

            <select id="sessionFilter" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[220px]">
                <option value="">All Sessions</option>
                @foreach(($sessions ?? collect()) as $s)
                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="table-holder">
            <div class="overflow-x-auto">
                <div class="relative w-full overflow-x-auto">
                    <table id="invoicesTable">
                        <thead>
                            <tr>
                                <th>Title/Code</th>
                                <th>Description</th>
                                <th>Unit Amount</th>
                                <th>Term/Session</th>
                                <th>Assigned</th>
                                <th>Total Due</th>
                                <th>Total Paid</th>
                                <th>Outstanding</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th class="no-sort">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(($invoices ?? collect()) as $inv)
                                <tr class="cursor-pointer hover:bg-gray-50"
                                    data-href="{{ route('invoices.details' , ['invoice' => $inv->id]) }}"
                                    data-term-id="{{ $inv->school_term_id ?? '' }}"
                                    data-session-id="{{ $inv->school_session_id ?? '' }}">
                                    <td>
                                        <div class="text-sm">
                                            <div class="font-medium">{{ $inv->title }}</div>
                                            <div class="text-gray-500">{{ $inv->code }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="max-w-xs truncate">{{ $inv->description }}</div>
                                    </td>
                                    <td>
                                        {{ strtoupper($inv->currency) }} {{ number_format($inv->total_amount, 2) }}
                                    </td>
                                    <td>
                                        <div class="text-sm">
                                            <div class="font-medium">{{ $inv->term?->name ?? '—' }}</div>
                                            <div class="text-gray-500">{{ $inv->schoolSession?->name ?? '—' }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-1">
                                            <i data-lucide="users" class="w-3 h-3"></i>
                                            <span>{{$inv->assigned_students_count}}</span>
                                        </div>
                                    </td>
                                    <td>
                                        {{ strtoupper($inv->currency) }} {{ number_format($inv->assigned_students_sum_total_amount, 2) }}
                                    </td>
                                    <td>
                                        {{ strtoupper($inv->currency) }} {{number_format($inv->assigned_students_sum_total_paid, 2)}}
                                    </td>
                                    @php
                                        $totalOutstanding = $inv->assigned_students_sum_remaining_amount;
                                    @endphp
                                    <td>
                                        <span class="{{$totalOutstanding > 0 ? 'text-red-600' : 'text-green-600'}}">{{ strtoupper($inv->currency) }} {{number_format($totalOutstanding, 2)}}</span>
                                    </td>
                                    <td>
                                        <span class="font-mono text-medium">
                                            {{ optional($inv->due_date)->format('Y-m-d') ?? $inv->due_date }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="status-badge {{ $inv->status === \App\Models\Invoice::STATUS_ACTIVE ? 'active' : 'draft' }}">
                                            {{ $inv->status }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            <a href="{{route('invoices.details' , ['invoice' => $inv->id])}}" class="view-link">
                                                <i data-lucide="eye" class="w-4 h-4"></i>
                                                View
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
        <div id="invoicesTablePagination" class="pagination mt-10"></div>
    </div>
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

