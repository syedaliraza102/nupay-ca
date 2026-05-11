<div class="absolute left-0 w-full z-10 h-16 bg-background border-b border-gray-200 flex md:flex-row items-center justify-between gap-4 py-4 lg:py-0  px-4 lg:px-6">
    <div class="flex items-center gap-4">
        <button @click="sidebar_open = !sidebar_open" >
        <i data-lucide="menu" class="h-5 w-5 text-gray-500 block md:hidden"
        ></i>
        </button>
        <div class="flex items-center gap-8">
            <div class="items-center gap-3 hidden md:flex">
                <div class="w-8 h-8 flex items-center justify-center"><img src="{{asset('static/images/nupay-logo.png')}}" alt="Nupay"></div>
                <span class="font-semibold text-gray-900">NuPay</span>
            </div>
            <h1 class="font-semibold min-w-max text-sm text-gray-600">@yield('page_heading')</h1>
        </div>
    </div>
    <div class="flex items-center gap-2 justify-end w-full md:w-auto">
        @role(\App\Models\User::ROLE_ADMIN)
            <div class="relative">
                <i data-lucide="search" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4"></i>
                <input type="search" id="main-search-input" class="search-input" placeholder="Search all transactions...">
            </div>
        @endrole
        <button data-slot="button" class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive hover:bg-accent hover:text-accent-foreground dark:hover:bg-accent/50 h-8 rounded-md gap-1.5 px-3 relative">
            <i data-lucide="bell" class="w-4 h-4"></i>
            <span class="absolute -top-1 -right-1 w-2 h-2 bg-red-500 rounded-full"></span>
        </button>
        <div class="flex items-center gap-2 pl-4 cursor-pointer" data-dropdown-toggle="dropdown">
            <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center">
                <i data-lucide="user" class="w-4 h-4 text-gray-600"></i>
            </div>

            <!-- Dropdown menu -->
            <div id="dropdown" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow-sm w-44">
                <ul class="py-2 text-sm text-gray-700" aria-labelledby="dropdownDefaultButton">
                <li>
                    <div class="flex items-center gap-2 px-4 py-2">
                        <span class="text-sm text-gray-700">{{auth()->user()->name}}</span>
                    {{-- <i data-lucide="chevron-down" class="w-4 h-4 text-gray-400"></i> --}}
                    </div>
                </li>
                <li>
                    <form action="{{route('logout')}}" method="POST" class="w-full">
                        @csrf
                        <button type="submit" class="block w-full text-left px-4 py-2 hover:bg-gray-100">Sign out</button>
                    </form>
                </li>
                </ul>
            </div>
        </div>
    </div>
</div>
