<div class="absolute md:relative md:left-0 top-16 z-10 h-[calc(100vh-4rem)] overflow-y-scroll w-72 md:w-58 lg:w-72 bg-sidebar border-r border-gray-200 flex-col md:flex p-3 transition-all duration-200" :class="sidebar_open ? 'left-0' : '-left-[500px]'">
    <div class="px-3 pb-1">
        <div class="flex flex-col items-start gap-3 justify-stretch w-full">

            @if(!auth()->user()->hasRole(\App\Models\User::ROLE_ADMIN) && !empty($sessions))
            <form action="{{ route('change-session') }}" method="POST" class="w-full">
                @csrf
                <select name="active_session" id="active_session" class="bg-transparent border-none text-xs text-gray-600 font-bold p-0" style="padding-right:10px;">
                    @foreach($sessions as $session)
                    <option value="{{ $session->id }}" @selected(session('current_session_id')==$session->id)>
                        {{ $session->name }}
                    </option>
                    @endforeach
                </select>
            </form>
            @endif
        </div>
        {{--
        <button @click="sidebar_open = false" class="block md:hidden">
                <i data-lucide="X" class="h-5 w-5 text-gray-500"></i>
        </button> --}}
    </div>
    <nav class="p-2 bg-background rounded-lg border border-sidebarborder">
        <ul class="space-y-1">
            @php
            $is_accountant_dashboard = (!auth()->user()?->hasRole(\App\Models\User::ROLE_ADMIN) && Request::route()->getName() == 'schools.details') ? true : false;
            @endphp
            <li>
                <a href="{{route('dashboard')}}" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg transition-colors text-left  {{Request::route()->getName() == 'dashboard' || $is_accountant_dashboard ? 'bg-sidebaractive text-baseblue' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="house" class="w-5 h-5 text-baseblue"></i>
                    <span class="text-black font-semibold text-sm">Home</span>
                </a>
            </li>
            @role(\App\Models\User::ROLE_ADMIN)
            <li>
                <a href="{{route('transactions.index')}}" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg transition-colors text-left {{Request::route()->getName() == 'transactions.index' ? 'bg-sidebaractive text-baseblue' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="receipt" class="w-5 h-5"></i>
                    <span class="text-black font-semibold text-sm">Transactions</span>
                </a>
            </li>
            <li>
                <a href="{{route('schools.index')}}" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg transition-colors text-left {{Request::route()->getName() == 'schools.index' || Request::route()->getName() == 'schools.details' || Request::route()->getName() == 'staff.members' || Request::route()->getName() == 'staff.add' || Request::route()->getName() == 'staff.edit' ? 'bg-sidebaractive text-baseblue' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="graduation-cap" class="w-5 h-5"></i>
                    <span class="text-black font-semibold text-sm">Schools</span>
                </a>
            </li>
            <li>
                <a href="{{route('categories.index')}}" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg transition-colors text-left {{Request::route()->getName() == 'categories.index' ? 'bg-sidebaractive text-baseblue' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="folder-open" class="w-5 h-5"></i>
                    <span class="text-black font-semibold text-sm">Categories</span>
                </a>
            </li>
            <li>
                <a href="{{route('roles.index')}}" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg transition-colors text-left {{Request::route()->getName() == 'roles.index' || Request::route()->getName() == 'roles.add' || Request::route()->getName() == 'roles.edit' ? 'bg-sidebaractive text-baseblue' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="shield" class="w-5 h-5"></i>
                    <span class="text-black font-semibold text-sm">Roles</span>
                </a>
            </li>
            @else
            @directcanany(['student_profiles.make_payments', 'student_profiles.edit_payments'])
            <li>
                <a href="{{route('students.index')}}" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg transition-colors text-left {{Request::route()->getName() == 'students.index' || Request::route()->getName() == 'students.details' ? 'bg-sidebaractive text-baseblue' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="graduation-cap" class="w-5 h-5 text-baseblue"></i>
                    <span class="text-black font-semibold text-sm">Students</span>
                </a>
            </li>
            @enddirectcanany
            @directcanany(['invoice.create', 'invoice.edit', 'invoice.delete', 'invoice.assign_students', 'invoice.email_parents'])
            <li x-data="{ open: {{Request::route()->getName() == 'invoices.index' || Request::route()->getName() == 'invoices.details' ? 'true' : 'false'}} }" class="py-2 border-y border-sidebaritemborder so-dropdown-holder">
                <button @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-sidebardropdownheading">
                    <div class="flex items-center gap-3">
                        <i data-lucide="chevron-up" :class="open ? 'rotate-180' : ''" class="w-4 h-4"></i>
                        <span class="text-sm">Invoices</span>
                    </div>
                </button>
                <!-- Dropdown items -->
                <ul x-show="open" x-transition x-cloak class="mt-1 space-y-1">
                    <li>
                        <a href="{{route('invoices.index')}}" class="{{Request::route()->getName() == 'invoices.index' || Request::route()->getName() == 'invoices.details' ? 'active' : '' }}">
                            Master Invoice
                            <div class="icon">
                                <i data-lucide="plus" class="w-6 h-6"></i>
                            </div>
                        </a>
                    </li>

                    <li>
                        <a href="#" class="">
                            Standard Invoice
                        </a>
                    </li>

                    <li>
                        <a href="#" class="">
                            Customers
                        </a>
                    </li>
                </ul>
            </li>
            {{-- <li>
                <a href="{{route('invoices.index')}}" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg transition-colors text-left {{Request::route()->getName() == 'invoices.index' || Request::route()->getName() == 'invoices.details' ? 'bg-sidebaractive text-baseblue' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="file-text" class="w-5 h-5"></i>
                    <span class="text-black font-semibold text-sm">Invoices</span>
                </a>
            </li> --}}
            @enddirectcanany

            @directcanany(['income.add', 'income.allocate', 'income.edit', 'income.delete'])
            <li>
                <a href="{{route('income.index')}}" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg transition-colors text-left {{Request::route()->getName() == 'income.index' ? 'bg-sidebaractive text-baseblue' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="trending-up" class="w-5 h-5 text-green-800"></i>
                    <span class="text-black font-semibold text-sm">Income</span>
                </a>
            </li>
            @enddirectcanany
            @directcanany(['expense.add', 'expense.allocate', 'expense.edit', 'expense.delete'])
            <li>
                <a href="{{route('expense.index')}}" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg transition-colors text-left {{Request::route()->getName() == 'expense.index' ? 'bg-sidebaractive text-baseblue' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="trending-down" class="w-5 h-5 text-red-800"></i>
                    <span class="text-black font-semibold text-sm">Expense</span>
                </a>
            </li>
            @enddirectcanany
            @directcanany(['vendors.add', 'vendors.edit', 'vendors.delete'])
            {{-- <li>
                <a href="{{route('vendors.index')}}" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg transition-colors text-left {{Request::route()->getName() == 'vendors.index' ? 'bg-sidebaractive text-baseblue' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="container" class="w-5 h-5"></i>
                    <span class="text-black font-semibold text-sm">Vendors</span>
                </a>
            </li> --}}
            <li x-data="{ open: {{Request::route()->getName() == 'vendors.index' ? 'true' : 'false'}} }" class="py-2 border-y border-sidebaritemborder so-dropdown-holder">
                <button @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-sidebardropdownheading">
                    <div class="flex items-center gap-3">
                        <i data-lucide="chevron-up" :class="open ? 'rotate-180' : ''" class="w-4 h-4"></i>
                        <span class="text-sm">Bills</span>
                    </div>
                </button>
                <!-- Dropdown items -->
                <ul x-show="open" x-transition x-cloak class="mt-1 space-y-1">
                    <li>
                        <a href="#" class="">
                            Bills
                        </a>
                    </li>

                    <li>
                        <a href="{{route('vendors.index')}}" class="{{Request::route()->getName() == 'vendors.index' ? 'active' : '' }}">
                            Vendors
                        </a>
                    </li>
                </ul>
            </li>
            @enddirectcanany
            @if(!auth()->user()?->hasRole(\App\Models\User::ROLE_ADMIN))
            <li x-data="{ open: {{Request::route()->getName() == 'chartofaccounts.index' ? 'true' : 'false'}} }" class="py-2 border-b border-sidebaritemborder so-dropdown-holder">
                <button @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-sidebardropdownheading">
                    <div class="flex items-center gap-3">
                        <i data-lucide="chevron-up" :class="open ? 'rotate-180' : ''" class="w-4 h-4"></i>
                        <span class="text-sm">Accounting</span>
                    </div>
                </button>
                <!-- Dropdown items -->
                <ul x-show="open" x-transition x-cloak class="mt-1 space-y-1">
                    <li>
                        <a href="{{route('chartofaccounts.index')}}" class="{{Request::route()->getName() == 'chartofaccounts.index' ? 'active' : '' }}">
                            Chart Of Accounts
                        </a>
                    </li>

                    <li>
                        <a href="#" class="">
                            Budget
                        </a>
                    </li>

                    <li>
                        <a href="#" class="">
                            Journal Entries
                        </a>
                    </li>
                </ul>
            </li>
            @endif
            @directcanany(['categories.add', 'categories.edit', 'categories.delete'])
            <li>
                <a href="{{route('categories.index')}}" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg transition-colors text-left {{Request::route()->getName() == 'categories.index' ? 'bg-sidebaractive text-baseblue' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="folder-open" class="w-5 h-5"></i>
                    <span class="text-black font-semibold text-sm">Categories</span>
                </a>
            </li>
            @enddirectcanany

            @endrole
            {{-- @if(auth()->user()?->hasRole(\App\Models\User::ROLE_SCHOOL_ADMIN)) --}}


            {{-- @endif --}}
            <li>
                <a href="{{route('settings.general')}}" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg transition-colors text-left {{Request::route()->getName() == 'settings.general' || Request::route()->getName() == 'settings.currencies' ? 'bg-sidebaractive text-baseblue' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="cog" class="w-5 h-5"></i>
                    <span class="text-black font-semibold text-sm">Settings</span>
                </a>
            </li>
        </ul>
    </nav>
</div>

