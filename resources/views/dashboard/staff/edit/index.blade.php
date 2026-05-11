@extends('dashboard.layouts.default')
@section('title', 'Edit Staff Member')
@section('page_heading', 'Edit Staff Members')
@section('content')

<div class="flex flex-wrap gap-4 items-center justify-end md:justify-between">
    <div class="flex items-center gap-4">
        <a href="{{route('staff.members', ($school->id)) }}" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] hover:bg-accent hover:text-accent-foreground h-9 px-4 py-3">
            <i data-lucide="arrow-left" class="w-4 h-4 mr-2"></i>
            Back to Staff Members
        </a>
        <div>
            <h1 class="font-semibold text-gray-900 flex items-center gap-2">
                <i data-lucide="user-check" class="w-5 h-5"></i>
                Staff Members - {{ $school->name ?? '—' }}</h1>
            <p class="text-sm text-gray-500 mt-1">Edit member and manage their permissions</p>
        </div>
    </div>
    <div class="flex flex-wrap gap-2">
        {{-- <button class="inline-flex flex-1 items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-9 px-4 py-3">
            <i data-lucide="shield" class="w-4 h-4 mr-2"></i>
            Roles
        </button>
        <button class="flex-1 inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] bg-primary text-primary-foreground hover:bg-primary/90 h-9 px-4 py-3">
            <i data-lucide="plus" class="w-4 h-4 mr-2"></i>
            Add Staff Member
        </button> --}}
    </div>
</div>

<div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl border lg:w-4/5">
    <form action="{{route('staff.update')}}" method="POST" class="p-6">
        @csrf
        <input type="hidden" name="userId" value="{{ $member->id }}">
        <div class="accordion-holder">
            <ul class="grid-cols-2" id="default-tab" role="tablist">
                <li class="accordion-li" role="presentation">
                    <button class="accordion-btn" id="profile-tab" type="button" role="tab" aria-controls="profile" aria-selected="false">Profile</button>
                </li>
                <li class="accordion-li" role="presentation">
                    <button class="accordion-btn" id="permissions-tab" type="button" role="tab" aria-controls="permissions" aria-selected="false">Role & Permissions</button>
                </li>
            </ul>
        </div>
        <div id="default-tab-content">
            <div class="hidden p-4 rounded-base bg-neutral-secondary-soft" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                <div class="grid grid-cols-2 gap-x-4 gap-y-6">
                    <div class="col-span-2 md:col-span-1">
                        <label for="name" class="block mb-2 text-sm font-medium text-gray-900">Full Name<span class="text-red-500">*</span></label>
                        <input type="text" value="{{ $member->name }}" name="name" id="name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" required>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label for="gender" class="block mb-2 text-sm font-medium text-gray-900">Gender<span class="text-red-500">*</span></label>
                        <select id="gender" name="gender" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5" required>
                            <option value="">--Select an option--</option>
                            @foreach(collect(\App\Models\User::GENDERS) as $t)
                            <option value="{{ $t }}" {{ $member->gender == $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <hr class="col-span-2">
                    <div class="col-span-2 md:col-span-1">
                        <label for="email" class="block mb-2 text-sm font-medium text-gray-900">Email<span class="text-red-500">*</span></label>
                        <input type="email" value="{{ $member->email }}" name="email" id="email" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" required>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label for="phone" class="block mb-2 text-sm font-medium text-gray-900">Phone no.</label>
                        <input type="tel" value="{{ $member->phone }}" name="phone" id="phone" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400">
                    </div>
                    <hr class="col-span-2">
                    <div class="col-span-2">
                        <label for="department" class="block mb-2 text-sm font-medium text-gray-900">Department</label>
                        <input type="text" value="{{ $member->department }}" name="department" id="department" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400">
                    </div>
                    <hr class="col-span-2">
                    <div class="col-span-2 bank-accounts">
                        <div class="text-card-foreground flex flex-col gap-6 rounded-xl border border-blue-200 bg-blue-50/50">
                            <div class="grid auto-rows-min grid-rows-[auto_auto] items-start gap-1.5 px-6 pt-6 pb-3">
                                <h4 data-slot="card-title" class="flex items-center gap-2 text-base">
                                    <i data-lucide="building" class="w-4 h-4 text-blue-600"></i>
                                    Allocate Bank Accounts
                                </h4>
                                <p class="text-sm text-gray-600">Select which bank accounts this member can access</p>
                            </div>
                            <div data-slot="card-content" class="px-6 pb-6">
                                <div class="space-y-2">
                                    @php $selectedAccountIds = ($member->accounts ?? collect())->pluck('id')->all(); @endphp
                                    @forelse(($school->accounts ?? collect()) as $acc)
                                        @php
                                            $label = $acc->account_show_name;
                                            $typeBadge = strtoupper((string) ($acc->type ?? 'account'));
                                            $checked = in_array($acc->id, $selectedAccountIds) ? 'checked' : '';
                                        @endphp
                                        <label class="flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                            <input name="account_ids[]" type="checkbox" value="{{ $acc->id }}" {{ $checked }} class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0">
                                            <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                <span class="text-sm text-gray-900">{{ $label }}</span>
                                                <span class="text-xs text-gray-500 px-2 py-0.5 bg-gray-100 rounded">{{ $typeBadge }}</span>
                                            </div>
                                        </label>
                                    @empty
                                        <div class="text-sm text-gray-500">No school accounts found. Add accounts under School details.</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end mt-5">
                    <button id="nextButton" type="button" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] bg-blue-600 text-primary-foreground hover:bg-blue-600/90 h-9 px-4 py-3">
                        Next: Set Role & Permissions
                    </button>
                </div>



            </div>
            <div class="hidden p-4 rounded-base bg-neutral-secondary-soft" id="permissions" role="tabpanel" aria-labelledby="permissions-tab">
                <div class="grid grid-cols-2 gap-x-4 gap-y-6">
                    <div class="col-span-2">
                        <label for="role" class="block mb-2 text-sm font-medium text-gray-900">Role<span class="text-red-500">*</span></label>
                        <select id="role" name="role" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5" required>
                            <option value="">--Select an option--</option>
                            @foreach($roles as $r)
                            <option value="{{ $r->id }}">{{ ucfirst($r->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <hr class="col-span-2">
                    <div class="col-span-2">
                        <h3 class="font-bold text-xl mb-4">Permissions</h3>
                        <div class="table-holder relative">
                            <div role="status" class="text-blue-600 absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 flex-col items-center justify-center gap-2 z-10 bg-white/75 w-full h-full cursor-progress hidden" id="loadingSpinner">
                                <svg aria-hidden="true" class="w-20 h-20 text-neutral-tertiary animate-spin fill-brand -mt-40" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="currentColor"/>
                                    <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="#ccc"/>
                                </svg>
                                <span class="sr-only">Loading...</span>
                            </div>
                            <div class="overflow-x-auto">
                                <div class="relative w-full overflow-x-auto">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Feautres</th>
                                                <th>Capabilities</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <h4 class="text-1xl font-medium">
                                                        Dashboard
                                                    </h4>
                                                </td>
                                                <td>
                                                    <div class="flex flex-col items-start justify-start gap-y-3">
                                                        <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                            <input name="permissions[]" type="checkbox" value="dashboard.view_bank_balances" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0">
                                                            <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                                <span class="text-sm text-gray-900">View Bank Balances</span>
                                                            </div>
                                                        </label>
                                                        <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                            <input name="permissions[]" type="checkbox" value="dashboard.access_transactions" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0">
                                                            <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                                <span class="text-sm text-gray-900">Access Transactions Tab</span>
                                                            </div>
                                                        </label>
                                                        <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                            <input name="permissions[]" type="checkbox" value="dashboard.access_income" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0">
                                                            <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                                <span class="text-sm text-gray-900">Access Income Tab</span>
                                                            </div>
                                                        </label>
                                                        <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                            <input name="permissions[]" type="checkbox" value="dashboard.access_expenses" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0">
                                                            <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                                <span class="text-sm text-gray-900">Access Expenses Tab</span>
                                                            </div>
                                                        </label>
                                                        <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                            <input name="permissions[]" type="checkbox" value="dashboard.access_undeposited_funds" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0">
                                                            <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                                <span class="text-sm text-gray-900">Access Undeposited Funds Tab</span>
                                                            </div>
                                                        </label>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <h4 class="text-1xl font-medium">
                                                        Invoice
                                                    </h4>
                                                </td>
                                                <td>
                                                    <div class="flex flex-col items-start justify-start gap-y-3">
                                                        <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                            <input name="permissions[]" type="checkbox" value="invoice.create" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0">
                                                            <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                                <span class="text-sm text-gray-900">Create</span>
                                                            </div>
                                                        </label>
                                                        <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                            <input name="permissions[]" type="checkbox" value="invoice.edit" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0">
                                                            <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                                <span class="text-sm text-gray-900">Edit</span>
                                                            </div>
                                                        </label>
                                                        <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                            <input name="permissions[]" type="checkbox" value="invoice.delete" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0">
                                                            <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                                <span class="text-sm text-gray-900">Delete</span>
                                                            </div>
                                                        </label>
                                                        <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                            <input name="permissions[]" type="checkbox" value="invoice.assign_students" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0">
                                                            <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                                <span class="text-sm text-gray-900">Assign Students</span>
                                                            </div>
                                                        </label>
                                                        <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                            <input name="permissions[]" type="checkbox" value="invoice.email_parents" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0">
                                                            <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                                <span class="text-sm text-gray-900">Email Parents</span>
                                                            </div>
                                                        </label>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <h4 class="text-1xl font-medium">
                                                        Student Profiles
                                                    </h4>
                                                </td>
                                                <td>
                                                    <div class="flex flex-col items-start justify-start gap-y-3">
                                                        <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                            <input name="permissions[]" type="checkbox" value="student_profiles.make_payments" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0">
                                                            <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                                <span class="text-sm text-gray-900">Make payments</span>
                                                            </div>
                                                        </label>
                                                        <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                            <input name="permissions[]" type="checkbox" value="student_profiles.edit_payments" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0">
                                                            <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                                <span class="text-sm text-gray-900">Edit payments</span>
                                                            </div>
                                                        </label>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <h4 class="text-1xl font-medium">
                                                        Income
                                                    </h4>
                                                </td>
                                                <td>
                                                    <div class="flex flex-col items-start justify-start gap-y-3">
                                                        <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                            <input name="permissions[]" type="checkbox" value="income.add" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0">
                                                            <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                                <span class="text-sm text-gray-900">Add</span>
                                                            </div>
                                                        </label>
                                                        <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                            <input name="permissions[]" type="checkbox" value="income.allocate" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0">
                                                            <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                                <span class="text-sm text-gray-900">Allocate</span>
                                                            </div>
                                                        </label>
                                                        <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                            <input name="permissions[]" type="checkbox" value="income.edit" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0">
                                                            <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                                <span class="text-sm text-gray-900">Edit</span>
                                                            </div>
                                                        </label>
                                                        <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                            <input name="permissions[]" type="checkbox" value="income.delete" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0">
                                                            <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                                <span class="text-sm text-gray-900">Delete (Only added Income)</span>
                                                            </div>
                                                        </label>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <h4 class="text-1xl font-medium">
                                                        Expense
                                                    </h4>
                                                </td>
                                                <td>
                                                    <div class="flex flex-col items-start justify-start gap-y-3">
                                                        <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                            <input name="permissions[]" type="checkbox" value="expense.add" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0">
                                                            <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                                <span class="text-sm text-gray-900">Add</span>
                                                            </div>
                                                        </label>
                                                        <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                            <input name="permissions[]" type="checkbox" value="expense.allocate" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0">
                                                            <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                                <span class="text-sm text-gray-900">Allocate</span>
                                                            </div>
                                                        </label>
                                                        <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                            <input name="permissions[]" type="checkbox" value="expense.edit" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0">
                                                            <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                                <span class="text-sm text-gray-900">Edit</span>
                                                            </div>
                                                        </label>
                                                        <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                            <input name="permissions[]" type="checkbox" value="expense.delete" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0">
                                                            <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                                <span class="text-sm text-gray-900">Delete (Only added Expense)</span>
                                                            </div>
                                                        </label>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <h4 class="text-1xl font-medium">
                                                        Vendors
                                                    </h4>
                                                </td>
                                                <td>
                                                    <div class="flex flex-col items-start justify-start gap-y-3">
                                                        <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                            <input name="permissions[]" type="checkbox" value="vendors.add" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0">
                                                            <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                                <span class="text-sm text-gray-900">Add</span>
                                                            </div>
                                                        </label>
                                                        <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                            <input name="permissions[]" type="checkbox" value="vendors.edit" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0">
                                                            <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                                <span class="text-sm text-gray-900">Edit</span>
                                                            </div>
                                                        </label>
                                                        <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                            <input name="permissions[]" type="checkbox" value="vendors.delete" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0">
                                                            <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                                <span class="text-sm text-gray-900">Delete</span>
                                                            </div>
                                                        </label>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <h4 class="text-1xl font-medium">
                                                        Categories
                                                    </h4>
                                                </td>
                                                <td>
                                                    <div class="flex flex-col items-start justify-start gap-y-3">
                                                        <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                            <input name="permissions[]" type="checkbox" value="categories.add" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0">
                                                            <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                                <span class="text-sm text-gray-900">Add</span>
                                                            </div>
                                                        </label>
                                                        <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                            <input name="permissions[]" type="checkbox" value="categories.edit" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0">
                                                            <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                                <span class="text-sm text-gray-900">Edit</span>
                                                            </div>
                                                        </label>
                                                        <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                            <input name="permissions[]" type="checkbox" value="categories.delete" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0">
                                                            <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                                <span class="text-sm text-gray-900">Delete</span>
                                                            </div>
                                                        </label>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between mt-5">
                    <button id="prevButton" type="button" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground h-9 px-4 py-3">
                        Back to Profile
                    </button>
                    <button id="submit" type="submit" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] bg-blue-600 text-primary-foreground hover:bg-blue-600/90 h-9 px-4 py-3">
                        Save
                    </button>
                </div>
            </div>
        </div>

    </form>
</div>

@endsection

@section('JS')
<!-- Jquery CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    $(function() {
        // console.log('hi');

    });

</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabsElement = document.getElementById('default-tab');

    if (!tabsElement) {
        console.error('Tabs container not found');
        return;
    }

    // create an array of objects with the id, trigger element (eg. button), and the content element
    const tabElements = [
        {
            id: 'profile',
            triggerEl: document.querySelector('#profile-tab'),
            targetEl: document.querySelector('#profile'),
        },
        {
            id: 'permissions',
            triggerEl: document.querySelector('#permissions-tab'),
            targetEl: document.querySelector('#permissions'),
        },
    ];

    // options with default values
    const options = {
        defaultTabId: 'profile',
        activeClasses: 'active',
        inactiveClasses: 'inactive',
        onShow: () => {
            console.log('tab is shown');
        },
    };

    // instance options with default values
    const instanceOptions = {
        id: 'default-tab',
        override: true
    };

    if (typeof window.Tabs === 'undefined') {
        console.error('Flowbite Tabs not available');
        return;
    }

    const tabs = new window.Tabs(tabsElement, tabElements, options, instanceOptions);
    const permissionsTab = document.querySelector('#permissions-tab');
    const nextButton = document.querySelector('#nextButton');

    if (!permissionsTab || !nextButton) {
        console.error('Required elements not found');
        return;
    }

    function validateProfileTab() {
        const name = document.getElementById('name').value.trim();
        const gender = document.getElementById('gender').value;
        const email = document.getElementById('email').value.trim();

        return name !== '' && gender !== '' && email !== '';
    }

    // Function to update permissions tab state
    function updatePermissionsTabState() {
        if (validateProfileTab()) {
            permissionsTab.disabled = false;
            nextButton.disabled = false;
            permissionsTab.classList.remove('opacity-50', 'cursor-not-allowed');
            nextButton.classList.remove('opacity-50', 'cursor-not-allowed');
        } else {
            permissionsTab.disabled = true;
            nextButton.disabled = true;
            permissionsTab.classList.add('opacity-50', 'cursor-not-allowed');
            nextButton.classList.add('opacity-50', 'cursor-not-allowed');
        }
    }

    // Initial state - disable permissions tab
    updatePermissionsTabState();

    // Add event listeners to required fields
    ['name', 'gender', 'email', 'phone'].forEach(fieldId => {
        const field = document.getElementById(fieldId);
        if (field) {
            field.addEventListener('input', updatePermissionsTabState);
            field.addEventListener('change', updatePermissionsTabState);
        }
    });

    const userId = {{ $member->id }};
    const roleId = {{ $member->roles->first()->id }};

    // Prevent clicking on permissions tab if validation fails
    permissionsTab.addEventListener('click', function(e) {
        if (!validateProfileTab()) {
            e.preventDefault();
            e.stopPropagation();
            showToast('error', 'Please fill in all required fields in the Profile tab before proceeding.');
            return false;
        }

        $('#role').val({{ $member->roles->first()->id }});
        getUserPermissions(userId, roleId)
    });

    // Add click handler to next button
    nextButton.addEventListener('click', function(e) {
        if (validateProfileTab()) {
            tabs.show('permissions');
            $('#role').val({{ $member->roles->first()->id }});
            getUserPermissions(userId, roleId)
        } else {
            e.preventDefault();
            showToast('error', 'Please fill in all required fields before proceeding.');
        }
    });

    const prevButton = document.querySelector('#prevButton');

    prevButton.addEventListener('click', function(e) {
        e.preventDefault();
        tabs.show('profile');
    });


    $(document).on('change', '#role', function (e) {
        let roleId = $(this).val();
        $('#loadingSpinner').removeClass('hidden').addClass('flex');
        $('input[name="permissions[]"]').prop('checked', false);
        if(roleId === '') {
            $('#loadingSpinner').removeClass('flex').addClass('hidden');
            return;
        }
        $.ajax({
            type: "POST",
            url: "{{route('roles.get.role.permissions')}}",
            data: {
                _token: '{{ csrf_token() }}',
                roleId: roleId,
            },
            dataType: "JSON",
            success: function (response) {
                $('#loadingSpinner').removeClass('flex').addClass('hidden');
                if(response.status === 'success') {
                    // Check role permissions
                    response.role_permissions.forEach(function(p) {
                        $('input[name="permissions[]"][value="'+ p +'"]').prop('checked', true);
                    });

                    // Check user extra permissions
                    response.user_permissions.forEach(function(p) {
                        $('input[name="permissions[]"][value="'+ p +'"]').prop('checked', true);
                    });
                } else {
                    showToast('error', response.message);
                }

            },
            error: function(xhr, status, error) {
                $('#loadingSpinner').removeClass('flex').addClass('hidden');
                console.error('AJAX Error: ' + status + error);
                showToast('error', xhr.responseJSON.message);
            }
        });

    });

    function getUserPermissions(userId, roleId) {
        $('input[name="permissions[]"]').prop('checked', false);
        $.ajax({
            type: "POST",
            url: "{{route('roles.get.role.permissions')}}",
            data: {
                _token: '{{ csrf_token() }}',
                roleId: roleId,
                userId: userId,
            },
            dataType: "JSON",
            success: function (response) {
                $('#loadingSpinner').removeClass('flex').addClass('hidden');
                if(response.status === 'success') {
                    // Check user extra permissions
                    response.user_permissions.forEach(function(p) {
                        $('input[name="permissions[]"][value="'+ p +'"]').prop('checked', true);
                    });
                } else {
                    showToast('error', response.message);
                }

            },
            error: function(xhr, status, error) {
                $('#loadingSpinner').removeClass('flex').addClass('hidden');
                console.error('AJAX Error: ' + status + error);
                showToast('error', xhr.responseJSON.message);
            }
        });
    }
});
</script>
@endsection
