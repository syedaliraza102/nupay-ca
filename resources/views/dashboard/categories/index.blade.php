@extends('dashboard.layouts.default')
@section('title', 'Categories')
@section('page_heading', 'Categories')
@section('content')
<div class="flex items-start md:items-center justify-between">
    <div>
        <h1 class="font-semibold text-gray-900">Categories</h1>
        <p class="text-sm text-gray-500 mt-1">Manage Income and Expense categories here</p>
    </div>
    @if(!auth()->user()->hasRole(\App\Models\User::ROLE_ADMIN))
        @directcan('categories.add')
        <div class="flex flex-wrap gap-2">
            <button data-modal-target="add-category-modal" data-modal-toggle="add-category-modal" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-9 px-4 py-2">
                <i data-lucide="plus" class="w-4 h-4 mr-2"></i>
                Add Category
            </button>
        </div>
        @enddirectcan
    @endif
</div>

<div id="add-category-modal" tabindex="-1" aria-hidden="true" class="so-modal hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-md max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-lg shadow-sm">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    Create New Category
                </h3>
                <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" data-modal-toggle="add-category-modal">
                    <i data-lucide="X" class="w-5 h-5"></i>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <form class="p-4 md:p-5" method="POST" action="{{ route('categories.store') }}">
                @csrf
                <div class="grid gap-4 mb-4 grid-cols-2">
                    <div class="col-span-2 sm:col-span-1">
                        <label for="name" class="block mb-2 text-sm font-medium text-gray-900">Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" required>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label for="type" class="block mb-2 text-sm font-medium text-gray-900">Type <span class="text-red-500">*</span></label>
                        <select id="type" name="type" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5" required>
                            @foreach(['income','expense'] as $t)
                                <option value="{{ $t }}">{{ ucfirst($t) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <hr class="col-span-2">
                    <div class="col-span-2">
                        <label for="description" class="block mb-2 text-sm font-medium text-gray-900">Decription</label>
                        <textarea rows="5" name="description" id="description" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400"></textarea>
                    </div>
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
                    <input id="searchCategoriesTable" type="search" class="placeholder:text-muted-foreground border-0 flex h-9 w-full min-w-[200px] rounded-md px-3 py-1 text-base bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 pl-10" placeholder="Search by categories name, description..." value="" @disabled($categories->count() <= 0)>
                </div>
                <select name="type" id="typeSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[180px]" @disabled($categories->count() <= 0)>
                    <option value="">All Types</option>
                    @foreach(\App\Models\Category::types() as $t)
                        <option value="{{ $t }}">{{ ucfirst($t) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</div>


<div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border-0 shadow-black/5 ">
    <div class="p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <p class="text-sm text-gray-500"><span id="categoriesTableInfo">Showing - of - categories</span></p>
            </div>
        </div>
        <div class="table-holder">
            <div class="overflow-x-auto">
                <div class="relative w-full overflow-x-auto">
                    <table id="categoriesTable">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Description</th>
                                <th>Created By</th>
                                <th>Date Created</th>
                                <th class="no-sort">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $cat)
                                <tr data-id="{{ encrypt($cat->id) }}">
                                    <td><div class="font-medium">{{ $cat->name }}</div></td>
                                    <td>
                                        @php $isIncome = strtolower($cat->type) === \App\Models\Category::TYPE_INCOME; @endphp
                                        <span class="status-badge {{ $isIncome ? 'success' : 'danger' }}">{{ ucfirst($cat->type) }}</span>
                                    </td>
                                    <td>{{ $cat->description }}</td>
                                    <td>
                                        @if($cat->is_default)
                                            <span class="text-blue-600">Admin</span>
                                        @else
                                            <span class="text-blue-600">{{ optional($cat->creator)->name ?? '—' }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="font-mono text-medium">
                                            {{ optional($cat->created_at)->format('Y-m-d') }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            @directcan('categories.edit')
                                                <a href="#" class="action-btn edit" type="button"
                                                    data-id="{{ encrypt($cat->id) }}"
                                                    data-name="{{ $cat->name }}"
                                                    data-type="{{ $cat->type }}"
                                                    data-description="{{ $cat->description }}"
                                                    data-update-url="{{ route('categories.update', $cat) }}"
                                                >
                                                    <i data-lucide="square-pen" class="w-4 h-4"></i>
                                                </a>
                                            @enddirectcan
                                            @if(!$cat->is_admin_default && !$cat->is_default)
                                                @directcan('categories.delete')
                                                    <form method="POST" action="{{ route('categories.destroy', $cat) }}" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="view-link" title="Delete">
                                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                        </button>
                                                    </form>
                                                @enddirectcan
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
        <div id="categoriesTablePagination" class="pagination mt-10"></div>
    </div>
</div>

<div id="edit-category-modal" tabindex="-1" aria-hidden="true" class="so-modal hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-md max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-lg shadow-sm">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    Edit/Change Category
                </h3>
                <button type="button" class="close-edit-category-modal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                    <i data-lucide="X" class="w-5 h-5"></i>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <form class="p-4 md:p-5" method="Post" action="#">
                @csrf
                <input type="hidden" id="categoryId" name="category_id">
                <div class="grid gap-4 mb-4 grid-cols-2">
                    <div class="col-span-2 sm:col-span-1">
                        <label for="editName" class="block mb-2 text-sm font-medium text-gray-900">Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="editName" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" required>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label for="editType" class="block mb-2 text-sm font-medium text-gray-900">Type <span class="text-red-500">*</span></label>
                        <select id="type" name="type" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5" required>
                            @foreach(\App\Models\Category::types() as $t)
                                <option value="{{ $t }}">{{ ucfirst($t) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <hr class="col-span-2">
                    <div class="col-span-2">
                        <label for="editDescription" class="block mb-2 text-sm font-medium text-gray-900">Decription</label>
                        <textarea rows="5" name="description" id="editDescription" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400"></textarea>
                    </div>
                    <hr class="col-span-2">
                </div>
                <button type="submit" class="text-white block items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center ml-auto">
                    Save
                </button>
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

<script>
    $(function () {
        let categoriesTable = $('#categoriesTable').DataTable({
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
                $('#categoriesTable_paginate')
                    .detach()
                    .appendTo('#categoriesTablePagination');

                // Hide pagination container if no records to show
                if (pageInfo.recordsDisplay === 0) {
                    $('#categoriesTablePagination').hide();
                } else {
                    $('#categoriesTablePagination').show();
                }
                $('#categoriesTableInfo').text(
                    `Showing ${pageInfo.end} of ${pageInfo.recordsDisplay} categories`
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

        const activeFilters = {
            search: false,
            type: false,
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
        $(document).on('input', '#searchCategoriesTable', function (e) {
            e.preventDefault();
            clearTimeout(searchTimeout);

            const query = this.value.trim();

            updateFilterCount('search', query !== '');
            searchTimeout = setTimeout(() => {
                categoriesTable.search(query).draw();
            }, 250);
        });


        $(document).on('click', '.clear-filter', function (e) {
            e.preventDefault();

            // reset inputs
            $('#searchCategoriesTable').val('');
            $('#typeSelect').val('');

            // reset DataTable
            categoriesTable.search('').columns().search('').draw();
            // redraw
            categoriesTable.draw();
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
    $('#typeSelect').on('change', function () {
        let val = categoriesTable.column(1).search(this.value).draw();
        updateFilterCount('type', val !== '');
        toggleClearBtn();
    });

    const editCategoryModalEl = document.getElementById('edit-category-modal');
    const options = {
        placement: 'center',
        backdrop: 'dynamic',
        closable: false,
    };
    const editCategoryModal = new Modal(editCategoryModalEl, options);

    $(document).on('click', '.action-btns .edit', function (e) {
        e.preventDefault();
        const $btn = $(this);
        const id = $btn.data('id');
        const name = $btn.data('name');
        const type = $btn.data('type');
        const description = $btn.data('description') || '';
        const updateUrl = $btn.data('update-url');

        $(editCategoryModalEl).find('#categoryId').val(id);
        $(editCategoryModalEl).find('#editName').val(name);
        $(editCategoryModalEl).find('#type').val(type);
        $(editCategoryModalEl).find('#editDescription').val(description);
        $(editCategoryModalEl).find('form').attr('action', updateUrl);
        $(editCategoryModalEl).find('form').find('input[name=_method]').remove();
        $(editCategoryModalEl).find('form').append('<input type="hidden" name="_method" value="PUT">');

        editCategoryModal.show();
    });

    $(document).on('click', '.close-edit-category-modal', function (e) {
        e.preventDefault();

        if (document.activeElement) {
            document.activeElement.blur();
        }
        $(editCategoryModalEl).find('form')[0].reset();
        editCategoryModal.hide();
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
});

</script>
@endsection
