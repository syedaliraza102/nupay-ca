@extends('dashboard.layouts.default')
@section('title', 'Staff Members')
@section('page_heading', 'Staff Members')
@section('content')

<div class="flex flex-wrap gap-4 items-center justify-end md:justify-between">
    <div class="flex items-center gap-4">
        <a href="{{route('schools.details', encrypt($school->id))}}" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] hover:bg-accent hover:text-accent-foreground h-9 px-4 py-3">
            <i data-lucide="arrow-left" class="w-4 h-4 mr-2"></i>
            Back to School Details
        </a>
        <div>
            <h1 class="font-semibold text-gray-900 flex items-center gap-2">
                <i data-lucide="user-check" class="w-5 h-5"></i>
                Staff Members - {{ $school->name ?? '—' }}</h1>
            <p class="text-sm text-gray-500 mt-1">Manage staff members and their permissions</p>
        </div>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('roles.index') }}" class="inline-flex flex-1 items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-9 px-4 py-3">
            <i data-lucide="shield" class="w-4 h-4 mr-2"></i>
            Roles
        </a>
        <a href="{{ route('staff.add', $school->id) }}" class="flex-1 inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] bg-primary text-primary-foreground hover:bg-primary/90 h-9 px-4 py-3">
            <i data-lucide="plus" class="w-4 h-4 mr-2"></i>
            Add Staff Member
        </a>
    </div>
</div>

<div class="flex items-center flex-wrap justify-between gap-4">
    <div class="bg-card flex-1 min-w-[150px] text-card-foreground flex flex-col gap-6 rounded-xl border">
        <div class="px-6 py-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Total Staff</p>
                    <p class="mt-1">{{$staff->count()}}</p>
                </div>
                <i data-lucide="user-check" class="w-8 h-8 text-blue-600"></i>
            </div>
        </div>
    </div>
    <div class="bg-card flex-1 text-card-foreground flex flex-col gap-6 rounded-xl border">
        <div class="px-6 py-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Active</p>
                    <p class="mt-1">{{ $staff->where('active', \App\Models\User::ACTIVE)->count() }}</p>
                </div>
                <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center">
                    <div class="w-3 h-3 rounded-full bg-green-600"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-card flex-1 text-card-foreground flex flex-col gap-6 rounded-xl border">
        <div class="px-6 py-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Inactive</p>
                    <p class="mt-1">{{ $staff->where('active', \App\Models\User::INACTIVE)->count() }}</p>
                </div>
                <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center">
                    <div class="w-3 h-3 rounded-full bg-gray-600"></div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl border">
    <div class="px-6 pt-6">
        <div class="flex flex-wrap items-center justify-between">
            <h4 class="leading-none mb-4 flex-1">Staff Directory</h4>
            <div class="flex flex-wrap items-center gap-3">
                <div class="flex-1 relative">
                    <i data-lucide="search" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4"></i>
                    <input id="searchstaffsTable" type="search" class="placeholder:text-muted-foreground border-0 flex h-9 w-full md:min-w-[280px] rounded-md px-3 py-1 text-base bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 pl-10" placeholder="Search by name, role, email..." value="" @disabled(count($staff) <=0)>
                </div>
                <select name="status" id="statusSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[140px]" @disabled(count($staff) <=0)>
                    <option value="">All Status</option>
                    @foreach(($statuses ?? collect()) as $status)
                    <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <select name="departments" id="departmentSelect" class="border-0 rounded-md bg-input-background transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:ring-[1px] focus:ring-blue-600 min-w-[140px]" @disabled(count($staff) <=0)>
                    <option value="">All Departments</option>
                    @foreach(($departments ?? collect()) as $dept)
                    <option value="{{ $dept }}">{{ ucfirst($dept) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div class="px-6 pb-6">
        <div class="table-holder">
            <div class="overflow-x-auto">
                <div class="relative w-full overflow-x-auto">
                    <table id="staffsTable">
                        <thead>
                            <tr>
                                <th>Staff Member</th>
                                <th>Role</th>
                                <th>Department</th>
                                <th class="no-sort">Contact</th>
                                <th>Permissions</th>
                                <th>Status</th>
                                <th>Joining Date</th>
                                <th class="no-sort">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($staff as $item)
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <span data-slot="avatar" class="relative flex size-10 shrink-0 overflow-hidden rounded-full w-10 h-10">
                                                <span data-slot="avatar-fallback" class="flex size-full items-center justify-center rounded-full bg-blue-100 text-blue-700 font-semibold">
                                                    {{ collect(explode(' ', $item->name))
                                                        ->filter(fn($word) => preg_match('/[A-Za-z]/', $word))  {{-- only letters --}}
                                                        ->map(fn($word) => strtoupper(substr($word, 0, 1)))
                                                        ->take(2)
                                                        ->implode('')
                                                    }}
                                                </span>
                                            </span>
                                            <div>
                                                <div class="font-medium text-gray-900">{{$item->name}}</div>
                                                <div class="text-sm text-gray-500">{{$item->email}}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        {{ ucfirst($item->roles->first()->name ?? '-') }}
                                    </td>
                                    <td>
                                        {{$item->department ?? '-'}}
                                    </td>
                                    <td>
                                        <div class="space-y-1">
                                            <div class="flex items-center gap-2 text-sm text-gray-600">
                                                <i data-lucide="mail" class="w-3.5 h-3.5"></i>
                                                <span class="text-xs">{{$item->email}}</span>
                                            </div>
                                            <div class="flex items-center gap-2 text-sm text-gray-600">
                                                <i data-lucide="phone" class="w-3.5 h-3.5"></i>
                                                <span class="text-xs">{{$item->phone ?? '-'}}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                        $userPermissions = $item->getAllPermissions()->pluck('name')->toArray();
                                        @endphp
                                        @if (empty(array_diff($allPermissions, $userPermissions)))
                                            <div class="flex items-center gap-1.5 text-sm text-gray-600">
                                                <i data-lucide="shield" class="w-4 h-4"></i>
                                                <span>Full Access</span>
                                            </div>
                                        @else
                                            <div class="flex items-center gap-1.5 text-sm text-gray-600">
                                                <i data-lucide="shield" class="w-4 h-4"></i>
                                                <span>Partial Access</span>
                                            </div>
                                        @endif

                                    </td>
                                    <td>
                                        @php
                                        $statusClass = $item->active ? 'success' : '';
                                        $statusText = $item->active ? 'active' : 'inactive';
                                        @endphp
                                        <div class="status-badge {{$statusClass}}">{{$statusText}}</div>
                                    </td>
                                    <td>
                                        <div class="font-medium">{{ $item->created_at->format('M d, Y') }}</div>
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            <a href="{{route('staff.edit', [$school->id, $item->id])}}" class="view-link">
                                                <i data-lucide="square-pen" class="w-4 h-4"></i>
                                            </a>
                                            <button id="actionDropdown{{$item->id}}" data-dropdown-toggle="dropdownAction{{$item->id}}" class="action-btn" type="button">
                                                <i data-lucide="ellipsis" class="w-4 h-4"></i>
                                            </button>
                                            <div id="dropdownAction{{$item->id}}" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow-sm w-44 ">
                                                <ul class="py-2 text-sm text-gray-700" aria-labelledby="actionDropdown1">
                                                    <li>
                                                        @php
                                                            $actionText = $item->active ? 'deactivate' : 'activate'
                                                        @endphp
                                                        <a href="{{ route('staff.toggle.status', $item->id) }}" class="add_accounts flex items-center gap-2 px-4 py-2 hover:bg-gray-100 w-full">
                                                            @if($item->active)
                                                                <i data-lucide="circle-stop" class="w-4 h-4"></i>
                                                            @else
                                                                <i data-lucide="circle-play" class="w-4 h-4"></i>
                                                            @endif
                                                            {{ ucfirst($actionText) }}
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div id="staffsTablePagination" class="pagination mt-10"></div>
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
        let staffsTable = $('#staffsTable').DataTable({
            order: [[0, 'asc']],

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
                $('#staffsTable_paginate')
                    .detach()
                    .appendTo('#staffsTablePagination');

                // Hide pagination container if no records to show
                if (pageInfo.recordsDisplay === 0) {
                    $('#staffsTablePagination').hide();
                } else {
                    $('#staffsTablePagination').show();
                }
                // $('#staffsTableInfo').text(
                //     `Showing ${pageInfo.end} of ${pageInfo.recordsDisplay} transactions`
                // );
            },
            language: {
                paginate: {
                    previous: `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left-icon lucide-chevron-left"><path d="m15 18-6-6 6-6"/></svg>`,
                    next: `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right-icon lucide-chevron-right"><path d="m9 18 6-6-6-6"/></svg>`
                },
            },
            pageLength: 100,
        });

        let searchTimeout;
        $(document).on('input', '#searchstaffsTable', function (e) {
            e.preventDefault();

            clearTimeout(searchTimeout);
            const query = this.value.trim();
            searchTimeout = setTimeout(() => {
                staffsTable.search(query).draw();
            }, 250);
        });

        $('#statusSelect').on('change', function () {
            let val = this.value.trim();
            staffsTable.column(5).search(val ? `^${val}$` : '', true, false).draw();
        });

        $('#departmentSelect').on('change', function () {
            let val = staffsTable.column(2).search(this.value).draw();
        });

    });
</script>
@endsection

