<div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl border w-full md:w-52 lg:w-64 overflow-hidden">
        <div class="px-6 pt-6 pb-3">
            <h4 class="text-sm font-bold">Settings</h4>
        </div>
        <div class="p-0">
            <nav class="space-y-2 px-3 pb-3">
                <a href="{{route('settings.general')}}" class="w-full flex items-center gap-2 px-3 py-2 text-sm rounded-md transition-color {{Request::route()->getName() == 'settings.general' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="settings" class="h-4 w-4 shrink-0"></i>
                    <span>General</span>
                </a>
                @if(auth()->user()?->hasRole(\App\Models\User::ROLE_SCHOOL_ADMIN) || auth()->user()?->hasRole(\App\Models\User::ROLE_ADMIN))
                <a href="{{route('settings.currencies')}}" class="w-full flex items-center gap-2 px-3 py-2 text-sm rounded-md transition-color {{Request::route()->getName() == 'settings.currencies' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="dollar-sign" class="h-4 w-4 shrink-0"></i>
                    <span>Currencies</span>
                </a>
                @endif
            </nav>
        </div>
</div>
