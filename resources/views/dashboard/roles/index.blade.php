@extends('dashboard.layouts.default')
@section('title', 'Roles')
@section('page_heading', 'Roles')
@section('content')
<div class="flex items-start md:items-center justify-between">
    <div>
        <h1 class="font-semibold text-gray-900">Roles</h1>
        <p class="text-sm text-gray-500 mt-1">Add or Manage roles here</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('roles.add') }}" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-9 px-4 py-2">
            <i data-lucide="plus" class="w-4 h-4 mr-2"></i>
            Add Role
        </a>
        <button id="exportCSV" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] bg-primary text-white hover:bg-primary/90 h-9 px-4 py-2" @disabled(count($roles) <= 0)>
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
                    <input id="searchRolesTable" type="search" class="placeholder:text-muted-foreground border-0 flex h-9 w-full min-w-[200px] rounded-md px-3 py-1 text-base bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 pl-10" placeholder="Search by name..." value="" @disabled(count($roles) <= 0)>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl shadow-sm border-0 shadow-black/5 ">
    <div class="p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <p class="text-sm text-gray-500"><span id="rolesTableInfo">Showing - of - roles</span></p>
            </div>
        </div>
        <div class="table-holder">
            <div class="overflow-x-auto">
                <div class="relative w-full overflow-x-auto">
                    <table id="rolesTable">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th class="no-sort">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($roles as $role)
                                <tr>
                                    <td>{{ucfirst($role->name)}}</td>
                                    <td>
                                        <div class="action-btns">
                                            @if($role->name !== \App\Models\User::ROLE_SCHOOL_ADMIN)
                                                <a href="{{route('roles.edit', $role->id)}}" class="view-link">
                                                    <i data-lucide="square-pen" class="w-4 h-4"></i>
                                                </a>

                                                <a data-role="{{ $role->id }}" class="view-link delete-link">
                                                    <i data-lucide="trash" class="w-4 h-4"></i>
                                                </a>
                                            @else
                                                <span class="simple-badge success">default</span>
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
        <div id="rolesTablePagination" class="pagination mt-10"></div>
    </div>
</div>


<div id="deleteRoleModal" tabindex="-1" aria-hidden="true" class="so-modal hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-lg shadow-sm">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    Delete
                    <div class="text-muted-foreground text-sm font-normal">Are you sure you want to delete this role?</div>
                </h3>
                <button type="button" class="closeDeleteRoleModal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                    <i data-lucide="X" class="w-5 h-5"></i>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <form class="p-4 md:p-5" method="POST" action="{{route('roles.delete')}}">
                <p class="border border-orange-600 rounded-md bg-orange-100 text-orange-600 text-sm p-4 mb-3">
                    A role cannot be deleted unless all users currently assigned to it are reassigned to a different role. Once reassigned, the users will inherit the permissions of their new role.
                </p>
                @method('delete')
                @csrf
                <input type="hidden" name="old_role" value="">
                <div class="grid gap-4 mb-4 grid-cols-2">
                    <div class="col-span-2">
                        <label for="new_role" class="block mb-2 text-sm font-medium text-gray-900">New Role <span class="text-red-500">*</span></label>
                        <select id="new_role" name="new_role" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:border-blue-600 block w-full p-2.5" required>
                            <option value="">--Select an option--</option>
                        </select>
                    </div>


                    <hr class="col-span-2">


                </div>
                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" class="closeDeleteRoleModal block items-center border bg-background text-foreground hover:bg-accent hover:text-accent-foreground focus:ring-4 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Cancel
                    </button>

                    <button type="submit" class="text-white block items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Reassign & Delete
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
    $(function () {
        let rolesTable = $('#rolesTable').DataTable({
            buttons: [
                {
                    extend: 'csvHtml5',
                    title: 'roles_export',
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
                $('#rolesTable_paginate')
                    .detach()
                    .appendTo('#rolesTablePagination');

                // Hide pagination container if no records to show
                if (pageInfo.recordsDisplay === 0) {
                    $('#rolesTablePagination').hide();
                } else {
                    $('#rolesTablePagination').show();
                }
                $('#rolesTableInfo').text(
                    `Showing ${pageInfo.end} of ${pageInfo.recordsDisplay} roles`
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
        };
        $('#exportCSV').on('click', function (e) {
            e.preventDefault();
            rolesTable.button('.buttons-csv').trigger();
        });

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
        $(document).on('input', '#searchRolesTable', function (e) {
            e.preventDefault();
            clearTimeout(searchTimeout);

            const query = this.value.trim();

            updateFilterCount('search', query !== '');
            searchTimeout = setTimeout(() => {
                rolesTable.search(query).draw();
            }, 250);
        });


        $(document).on('click', '.clear-filter', function (e) {
            e.preventDefault();

            // reset inputs
            $('#searchRolesTable').val('');

            // reset DataTable
            rolesTable.search('').columns().search('').draw();
            // redraw
            rolesTable.draw();
            $('.count-filter').text(0);
            $('.count-filter').addClass('hidden').removeClass('inline-flex');
            $('.clear-filter').addClass('hidden').removeClass('inline-flex');
            Object.keys(activeFilters).forEach(key => {
                activeFilters[key] = false;
            });
        });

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

        const deleteRoleModalEl = document.getElementById('deleteRoleModal');
        const deleteRoleModal = new Modal(deleteRoleModalEl, options, instanceOptions);

        $(document).on('click', '#rolesTable .delete-link', function (e) {
            e.preventDefault();;
            let roleId = $(this).data('role');
            $(deleteRoleModalEl).find('form').find('input[name="old_role"]').val(roleId);

            $.ajax({
                type: "POST",
                url: "{{route('roles.other')}}",
                data: {
                    _token: '{{ csrf_token() }}',
                    roleId: roleId,
                },
                dataType: "JSON",
                success: function (response) {
                    if(response.status === 'success') {
                        const select = $(deleteRoleModalEl).find('form').find('#new_role');
                        let options = '<option value="">--Select an option--</option>';
                        response.roles?.forEach((val)=>{
                            options += `
                                <option value="${val.id}">${val.name.toLowerCase().replace(/\b\w/g, c => c.toUpperCase())}</option>
                            `;
                        });
                        select.html(options);
                        deleteRoleModal.show();
                    }
                    else {
                        showToast('error', response.message);
                    }

                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error: ' + status + error);
                    showToast('error', xhr.responseJSON.message);
                }
            });
            // alert('hi');
        });
        $(document).on('click', '.closeDeleteRoleModal', function (e) {
            e.preventDefault();
            $(deleteRoleModalEl).find('form')[0].reset();
            if (document.activeElement) {
                document.activeElement.blur();
            }

            deleteRoleModal.hide();
        });

});

</script>
@endsection
