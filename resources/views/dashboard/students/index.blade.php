@extends('dashboard.layouts.default')
@section('title', 'Students')
@section('page_heading', 'Students')
@section('content')
<div class="flex items-start md:items-center justify-between">
    <div>
        <h1 class="font-semibold text-gray-900">Students</h1>
        <p class="text-sm text-gray-500 mt-1">Find Students details here</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <button id="exportCSV" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] bg-primary text-white hover:bg-primary/90 h-9 px-4 py-2" @disabled(count($students) <= 0)>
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
                    {{-- <span class="count-filter hidden items-center justify-center rounded-md border px-2 py-0.5 text-xs font-medium w-fit whitespace-nowrap shrink-0 focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] transition-[color,box-shadow] overflow-hidden border-transparent bg-blue-100 text-blue-700">0</span> --}}
                </div>
                <button class="clear-filter hidden items-center justify-center whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 outline-none hover:bg-accent h-8 rounded-md gap-1.5 px-3 text-gray-500 hover:text-gray-700">
                    <i data-lucide="x" class="w-4 h-4 mr-1"></i>
                    Clear All
                </button>
            </div>
            <form method="GET" action="{{ route('students.index') }}" class="flex flex-wrap items-center gap-4">

                <div class="flex-1 relative">
                    <i data-lucide="search" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4"></i>
                    <input id="searchstudentsTable" name="q" type="search" class="placeholder:text-muted-foreground border-0 flex h-9 w-full min-w-[200px] rounded-md px-3 py-1 text-base bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 pl-10" placeholder="Search by student name, admission number..." value="{{ $search ?? '' }}">
                </div>
                <select name="class_id" id="classesSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[180px]">
                    <option value="">All Classes</option>
                    @foreach(($classes ?? collect()) as $cls)
                        <option value="{{ $cls->id }}" {{ isset($classId) && (string)$classId === (string)$cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                    @endforeach
                </select>
                <select name="section" id="sectionsSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[180px]">
                    <option value="">--Select Section--</option>
                </select>
                <button type="submit" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] bg-primary text-white hover:bg-primary/90 h-9 px-4 py-2">
                    <i data-lucide="filter" class="w-4 h-4 mr-2"></i>
                    Apply Filters
                </button>
            </form>

        </div>
    </div>
</div>


<div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border-0 shadow-black/5 ">
    <div class="p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <p class="text-sm text-gray-500"><span id="studentsTableInfo">Showing - of - students</span></p>
            </div>

        </div>
        <div class="table-holder">
            <div class="overflow-x-auto">
                <div class="relative w-full overflow-x-auto">
                    <table id="studentsTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Admission No</th>
                                <th>Student Name</th>
                                <th>Gender</th>
                                <th>Class</th>
                                <th>Section</th>
                                <th>Session</th>
                                <th>Date of Birth</th>
                                <th class="no-sort">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($students as $idx => $stu)
                            @php
                                $sessions = $stu->studentSession;
                            @endphp
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td>
                                    {{ $stu->admission_no ?? 'N/A' }}
                                </td>
                                <td>
                                    <a href="{{ route('students.details', encrypt($stu->id)) }}" class="text-blue-600 font-medium">
                                        {{ trim(($stu->first_name ?? '').' '.($stu->last_name ?? '')) ?: 'N/A' }}
                                    </a>
                                </td>
                                <td>{{ ucfirst($stu->gender ?? 'N/A') }}</td>
                                <td>
                                    <div class="flex gap-1 items-stretch flex-col">
                                        @foreach(($sessions ?? collect()) as $ss)
                                            <div class="">{{ optional($ss->schoolClass)->name ?? 'N/A' }}</div>
                                        @endforeach
                                    </div>
                                </td>
                                <td>
                                    <div class="flex gap-1 items-stretch flex-col">
                                        @foreach(($sessions ?? collect()) as $ss)
                                            <div class="">{{ optional($ss->schoolSection)->name ?? 'N/A' }}</div>
                                        @endforeach
                                    </div>
                                </td>
                                <td>
                                    <div class="flex gap-1 items-stretch flex-col">
                                        @foreach(($sessions ?? collect()) as $ss)
                                            <div class="simple-badge info">{{ optional($ss->schoolSession)->name ?? 'N/A' }}</div>
                                        @endforeach
                                    </div>
                                </td>
                                <td>
                                    <span class="font-mono text-medium">
                                        {{ optional($stu->dob)->format('Y-m-d') ?? ($stu->dob ?? 'N/A') }}
                                    </span>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <a href="{{ route('students.details', encrypt($stu->id)) }}" class="view-link">
                                            <i data-lucide="eye" class="w-4 h-4"></i>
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
        <div id="studentsTablePagination" class="pagination mt-10"></div>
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
        let studentsTable = $('#studentsTable').DataTable({
            order: [[0, 'asc']],
            buttons: [
                {
                    extend: 'csvHtml5',
                    title: 'students_export',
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
                $('#studentsTable_paginate')
                    .detach()
                    .appendTo('#studentsTablePagination');

                // Hide pagination container if no records to show
                if (pageInfo.recordsDisplay === 0) {
                    $('#studentsTablePagination').hide();
                } else {
                    $('#studentsTablePagination').show();
                }
                $('#studentsTableInfo').text(
                    `Showing ${pageInfo.end} of ${pageInfo.recordsDisplay} students`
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
            classes: false,
            sections: false,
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
        $(document).on('input', '#searchstudentsTable', function (e) {
            e.preventDefault();
            clearTimeout(searchTimeout);

            const query = this.value.trim();

            updateFilterCount('search', query !== '');
            // searchTimeout = setTimeout(() => {
            //     studentsTable.search(query).draw();
            // }, 250);
        });


        $(document).on('click', '.clear-filter', function (e) {
            e.preventDefault();
            window.location.href = "{{ route('students.index') }}";

            // // reset inputs
            // $('#searchstudentsTable').val('');
            // $('#classesSelect').val('');
            // $('#sectionsSelect').val('');
            //
            // // reset DataTable
            // studentsTable.search('').columns().search('').draw();
            //
            // // redraw
            // studentsTable.draw();
            // $('.count-filter').text(0);
            // $('.count-filter').addClass('hidden').removeClass('inline-flex');
            // $('.clear-filter').addClass('hidden').removeClass('inline-flex');
            // Object.keys(activeFilters).forEach(key => {
            //     activeFilters[key] = false;
            // });
        });

    function toggleClearBtn() {
        $('.clear-filter').removeClass('hidden').addClass('inline-flex');
    }

    // 🎯 Classes filter
    $('#classesSelect').on('change', function () {
        // let val = studentsTable.column(4).search(this.value).draw();
        let val = this.value;
        updateFilterCount('classes', val !== '');
        toggleClearBtn();
    });

    // 🎯 Sections filter
    $('#sectionsSelect').on('change', function () {
        // let val = studentsTable.column(5).search(this.value).draw();
        let val = this.value;
        updateFilterCount('sections', val !== '');
        toggleClearBtn();
    });

    //export CSV
    $('#exportCSV').on('click', function (e) {
        e.preventDefault();
        studentsTable.button('.buttons-csv').trigger();
    });


    // const tagsModalEl = document.getElementById('transaction-modal');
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
    // const tagsModal = new Modal(tagsModalEl, options, instanceOptions);
    // tagsModal.show();


        // Filter sections by selected class in modal
        $(document).on('change', '#classesSelect', function () {
            const classId = $(this).val();
            const $sectionSelect = $('#sectionsSelect');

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
                        // Preselect section from server if exists
                        @if(!empty($section ?? ''))
                            $sectionSelect.val("{{ $section }}");
                        @endif
                    },
                    error: function (xhr, status, error) {
                        showToast('error', 'Error loading sections: updated');
                    }
                });
            }
        });

        // Trigger change to populate sections when returning with filters
        @if(!empty($classId ?? ''))
            $('#classesSelect').trigger('change');
        @endif


    });

</script>
@endsection
