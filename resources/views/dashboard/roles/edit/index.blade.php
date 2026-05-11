@extends('dashboard.layouts.default')
@section('title', 'Edit Role')
@section('page_heading', 'Role')
@section('content')
<div class="flex flex-wrap gap-4 items-center justify-end md:justify-between">
    <div class="flex items-center gap-4">
        <a href="{{route('roles.index') }}" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] hover:bg-accent hover:text-accent-foreground h-9 px-4 py-3">
            <i data-lucide="arrow-left" class="w-4 h-4 mr-2"></i>
            Back to Roles
        </a>
        <div>
            <h1 class="font-semibold text-gray-900 flex items-center gap-2">
                <i data-lucide="shield" class="w-5 h-5"></i>
                Edit Role</h1>
            <p class="text-sm text-gray-500 mt-1">Edit role and their permissions</p>
        </div>
    </div>
</div>

<div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl border">
    <form action="{{route('roles.update', $role->id)}}" method="POST" class="p-6">
        <p class="border border-orange-600 rounded-md bg-orange-100 text-orange-600 text-sm p-4 mb-6">
            Changing role permissions won't affected current staff members permissions that are using this role.
        </p>
        @csrf
        <div class="grid grid-cols-2 gap-x-4 gap-y-6">
            <div class="col-span-2">
                <label for="role" class="block mb-2 text-sm font-medium text-gray-900">Role Name<span class="text-red-500">*</span></label>
                <input type="text" value="{{ $role->name }}" name="name" id="name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5 placeholder:text-gray-400" required>
            </div>
            <hr class="col-span-2">
            <div class="col-span-2">
                <h3 class="font-bold text-xl mb-4">Permissions</h3>
                <div class="table-holder">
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
                                                    <input name="permissions[]" type="checkbox" value="dashboard.view_bank_balances" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 ocus:ring-offset-0" {{ in_array('dashboard.view_bank_balances', $rolePermissions) ? 'checked' : '' }}>
                                                    <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                        <span class="text-sm text-gray-900">View Bank Balances</span>
                                                    </div>
                                                </label>
                                                <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                    <input name="permissions[]" type="checkbox" value="dashboard.access_transactions" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 ocus:ring-offset-0" {{ in_array('dashboard.access_transactions', $rolePermissions) ? 'checked' : '' }}>
                                                    <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                        <span class="text-sm text-gray-900">Access Transactions Tab</span>
                                                    </div>
                                                </label>
                                                <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                    <input name="permissions[]" type="checkbox" value="dashboard.access_income" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 ocus:ring-offset-0" {{ in_array('dashboard.access_income', $rolePermissions) ? 'checked' : '' }}>
                                                    <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                        <span class="text-sm text-gray-900">Access Income Tab</span>
                                                    </div>
                                                </label>
                                                <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                    <input name="permissions[]" type="checkbox" value="dashboard.access_expenses" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 ocus:ring-offset-0" {{ in_array('dashboard.access_expenses', $rolePermissions) ? 'checked' : '' }}>
                                                    <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                        <span class="text-sm text-gray-900">Access Expenses Tab</span>
                                                    </div>
                                                </label>
                                                <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                    <input name="permissions[]" type="checkbox" value="dashboard.access_undeposited_funds" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 ocus:ring-offset-0" {{ in_array('dashboard.access_undeposited_funds', $rolePermissions) ? 'checked' : '' }}>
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
                                                    <input name="permissions[]" type="checkbox" value="invoice.create" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 ocus:ring-offset-0" {{ in_array('invoice.create', $rolePermissions) ? 'checked' : '' }}>
                                                    <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                        <span class="text-sm text-gray-900">Create</span>
                                                    </div>
                                                </label>
                                                <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                    <input name="permissions[]" type="checkbox" value="invoice.edit" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 ocus:ring-offset-0" {{ in_array('invoice.edit', $rolePermissions) ? 'checked' : '' }}>
                                                    <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                        <span class="text-sm text-gray-900">Edit</span>
                                                    </div>
                                                </label>
                                                <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                    <input name="permissions[]" type="checkbox" value="invoice.delete" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 ocus:ring-offset-0" {{ in_array('invoice.delete', $rolePermissions) ? 'checked' : '' }}>
                                                    <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                        <span class="text-sm text-gray-900">Delete</span>
                                                    </div>
                                                </label>
                                                <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                    <input name="permissions[]" type="checkbox" value="invoice.assign_students" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0" {{ in_array('invoice.assign_students', $rolePermissions) ? 'checked' : '' }}>
                                                    <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                        <span class="text-sm text-gray-900">Assign Students</span>
                                                    </div>
                                                </label>
                                                <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                    <input name="permissions[]" type="checkbox" value="invoice.email_parents" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 ocus:ring-offset-0" {{ in_array('invoice.email_parents', $rolePermissions) ? 'checked' : '' }}>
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
                                                    <input name="permissions[]" type="checkbox" value="student_profiles.make_payments" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 ocus:ring-offset-0" {{ in_array('student_profiles.make_payments', $rolePermissions) ? 'checked' : '' }}>
                                                    <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                        <span class="text-sm text-gray-900">Make payments</span>
                                                    </div>
                                                </label>
                                                <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                    <input name="permissions[]" type="checkbox" value="student_profiles.edit_payments" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 ocus:ring-offset-0" {{ in_array('student_profiles.edit_payments', $rolePermissions) ? 'checked' : '' }}>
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
                                                    <input name="permissions[]" type="checkbox" value="income.add" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 ocus:ring-offset-0" {{ in_array('income.add', $rolePermissions) ? 'checked' : '' }}>
                                                    <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                        <span class="text-sm text-gray-900">Add</span>
                                                    </div>
                                                </label>
                                                <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                    <input name="permissions[]" type="checkbox" value="income.allocate" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 ocus:ring-offset-0" {{ in_array('income.allocate', $rolePermissions) ? 'checked' : '' }}>
                                                    <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                        <span class="text-sm text-gray-900">Allocate</span>
                                                    </div>
                                                </label>
                                                <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                    <input name="permissions[]" type="checkbox" value="income.edit" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 ocus:ring-offset-0" {{ in_array('income.edit', $rolePermissions) ? 'checked' : '' }}>
                                                    <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                        <span class="text-sm text-gray-900">Edit</span>
                                                    </div>
                                                </label>
                                                <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                    <input name="permissions[]" type="checkbox" value="income.delete" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 ocus:ring-offset-0" {{ in_array('income.delete', $rolePermissions) ? 'checked' : '' }}>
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
                                                    <input name="permissions[]" type="checkbox" value="expense.add" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 ocus:ring-offset-0" {{ in_array('expense.add', $rolePermissions) ? 'checked' : '' }}>
                                                    <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                        <span class="text-sm text-gray-900">Add</span>
                                                    </div>
                                                </label>
                                                <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                    <input name="permissions[]" type="checkbox" value="expense.allocate" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 ocus:ring-offset-0" {{ in_array('expense.allocate', $rolePermissions) ? 'checked' : '' }}>
                                                    <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                        <span class="text-sm text-gray-900">Allocate</span>
                                                    </div>
                                                </label>
                                                <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                    <input name="permissions[]" type="checkbox" value="expense.edit" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 ocus:ring-offset-0" {{ in_array('expense.edit', $rolePermissions) ? 'checked' : '' }}>
                                                    <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                        <span class="text-sm text-gray-900">Edit</span>
                                                    </div>
                                                </label>
                                                <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                    <input name="permissions[]" type="checkbox" value="expense.delete" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 ocus:ring-offset-0" {{ in_array('expense.delete', $rolePermissions) ? 'checked' : '' }}>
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
                                                    <input name="permissions[]" type="checkbox" value="vendors.add" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 ocus:ring-offset-0" {{ in_array('vendors.add', $rolePermissions) ? 'checked' : '' }}>
                                                    <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                        <span class="text-sm text-gray-900">Add</span>
                                                    </div>
                                                </label>
                                                <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                    <input name="permissions[]" type="checkbox" value="vendors.edit" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 ocus:ring-offset-0" {{ in_array('vendors.edit', $rolePermissions) ? 'checked' : '' }}>
                                                    <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                        <span class="text-sm text-gray-900">Edit</span>
                                                    </div>
                                                </label>
                                                <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                    <input name="permissions[]" type="checkbox" value="vendors.delete" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 ocus:ring-offset-0" {{ in_array('vendors.delete', $rolePermissions) ? 'checked' : '' }}>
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
                                                    <input name="permissions[]" type="checkbox" value="categories.add" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 ocus:ring-offset-0" {{ in_array('categories.add', $rolePermissions) ? 'checked' : '' }}>
                                                    <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                        <span class="text-sm text-gray-900">Add</span>
                                                    </div>
                                                </label>
                                                <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                    <input name="permissions[]" type="checkbox" value="categories.edit" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 ocus:ring-offset-0" {{ in_array('categories.edit', $rolePermissions) ? 'checked' : '' }}>
                                                    <div class="flex-1 flex items-center justify-between cursor-pointer">
                                                        <span class="text-sm text-gray-900">Edit</span>
                                                    </div>
                                                </label>
                                                <label class="w-full flex items-center space-x-3 p-2.5 bg-white border rounded-lg hover:bg-gray-50 transition-colors">
                                                    <input name="permissions[]" type="checkbox" value="categories.delete" class="appearance-none rounded w-4 h-4 bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 ocus:ring-offset-0" {{ in_array('categories.delete', $rolePermissions) ? 'checked' : '' }}>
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
        <div class="flex items-center justify-end mt-5">
            <button id="submit" type="submit" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] bg-blue-600 text-primary-foreground hover:bg-blue-600/90 h-9 px-4 py-3">
                Save Changes
            </button>
        </div>
    </form>
</div>
@endsection
