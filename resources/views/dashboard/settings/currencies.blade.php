@extends('dashboard.layouts.default')
@section('title', $title)
@section('page_heading', 'Currency Settings')
@section('content')
<section class="flex flex-wrap gap-6 md:h-[calc(100vh-100px)]">

    @include('dashboard.components.settings.sidebar')

    <div class="flex-1 overflow-auto">
        <div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl border">
            <div class="grid auto-rows-min grid-rows-[auto_auto] items-start gap-1.5 px-6 pt-6">
                <h4 class="leading-none">Currency Settings</h4>
                <p class="text-muted-foreground">Manage supported currencies and exchange rates</p>
            </div>
            <div class="px-6 pb-6 space-y-6">
                @if(auth()->check() && auth()->user()->hasRole(\App\Models\User::ROLE_SCHOOL_ADMIN))
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-sm mb-1">Default Currency</h3>
                                <p class="text-xs text-gray-500">The primary currency for your financial transactions</p>
                            </div>
                        </div>
                        <div class="space-y-2">
                            @if(!empty($school) && !empty($school->default_currency_id))
                                <label data-slot="label" class="flex items-center gap-2 font-medium select-none group-data-[disabled=true]:pointer-events-none group-data-[disabled=true]:opacity-50 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 text-xs" for="defaultCurrency">Selected Default Currency</label>
                                <select id="defaultCurrency" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5" disabled>
                                    @foreach($currencies as $c)
                                        <option value="{{ $c->id }}" @if($c->id === $school->default_currency_id) selected @endif>{{ $c->code }} - {{ $c->name }}</option>
                                    @endforeach
                                </select>
                                <p class="text-xs text-gray-500 mt-2">Default currency has been set and cannot be changed.</p>
                            @else
                                <form method="POST" action="{{ route('settings.currencies.set-default') }}" id="setDefaultCurrencyForm">
                                    @csrf
                                    <label data-slot="label" class="flex items-center gap-2 font-medium select-none group-data-[disabled=true]:pointer-events-none group-data-[disabled=true]:opacity-50 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 text-xs" for="defaultCurrency">Select Default Currency</label>
                                    <select id="defaultCurrency" name="currency_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-0 focus:border-blue-600 block w-full p-2.5" required>
                                        <option value="">Select currency</option>
                                        @foreach($currencies as $c)
                                            <option value="{{ $c->id }}" @if($c->is_default) selected @endif>{{ $c->code }} - {{ $c->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="mt-3">
                                        <button type="submit" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-xs font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-blue-600 text-white hover:bg-blue-700 px-4 py-2">Set Default</button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    </div>
                @endif
                <div class="bg-border shrink-0 w-full h-[1px]"></div>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-sm mb-1">Supported Currencies</h3>
                            <p class="text-xs text-gray-500">Currencies available for transactions</p>
                        </div>
                        @if(auth()->check() && auth()->user()->hasRole(\App\Models\User::ROLE_ADMIN))
                            <button id="addCurrency" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground px-4 py-2 text-xs">
                                Add Currency
                            </button>
                        @endif
                    </div>
                </div>
                <div class="table-holder">
                    <div class="overflow-x-auto">
                        <div class="relative w-full overflow-x-auto">
                            <table id="currenciesTable">
                                <thead>
                                    <tr>
                                        <th>Code</th>
                                        <th>Currency</th>
                                        <th>Symbol</th>
                                        @if(auth()->check() && auth()->user()->hasRole(\App\Models\User::ROLE_ADMIN))
                                        <th>Default</th>
                                        <th>Actions</th>
                                        @endif
                                    </tr>
                                <tbody>
                                    @foreach($currencies as $cur)
                                        <tr data-id="{{ $cur->id }}">
                                            <td>{{ $cur->code }}</td>
                                            <td>{{ $cur->name }}</td>
                                            <td>{{ $cur->symbol }}</td>
                                            @if(auth()->check() && auth()->user()->hasRole(\App\Models\User::ROLE_ADMIN))
                                            <td>
                                                @if($cur->is_default)
                                                    <div class="simple-badge success">Base Currency</div>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="action-btns">
                                                        <a href="#" class="view-link edit" data-id="{{ $cur->id }}" data-code="{{ $cur->code }}" data-name="{{ $cur->name }}" data-symbol="{{ $cur->symbol }}">
                                                            <i data-lucide="square-pen" class="w-4 h-4"></i>
                                                        </a>
                                                    <form method="POST" action="{{ route('settings.currencies.set-admin-default') }}" class="inline">
                                                        @csrf
                                                        <input type="hidden" name="currency_id" value="{{ $cur->id }}">
                                                        @if(!$cur->is_default)
                                                            <button type="submit" class="action-btn" title="Make Default">
                                                                <i data-lucide="star" class="w-4 h-4"></i>
                                                            </button>
                                                        @else
                                                            <button type="button" class="action-btn opacity-50 cursor-not-allowed" title="Already Default" disabled>
                                                                <i data-lucide="star" class="w-4 h-4"></i>
                                                            </button>
                                                        @endif
                                                    </form>
                                                        <form method="POST" action="{{ route('settings.currencies.destroy', $cur->id) }}" class="inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="action-btn">
                                                                <i data-lucide="trash" class="w-4 h-4"></i>
                                                            </button>
                                                        </form>
                                                </div>
                                            </td>
                                            @endif
                                        </tr>
                                        @endforeach
                                </tbody>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="bg-border shrink-0 w-full h-[1px]"></div>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-sm mb-1">Manual Exchange Rates</h3>
                            <p class="text-xs text-gray-500">Currencies available for transactions</p>
                        </div>
                        <button id="addExchangeRate" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md font-medium transition-all disabled:pointer-events-none disabled:opacity-50 shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] border bg-background text-foreground hover:bg-accent hover:text-accent-foreground px-4 py-2 text-xs">
                            Add Rate
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<div id="addCurrencyModal" tabindex="-1" aria-hidden="true" class="so-modal hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-lg shadow-sm">
            <!-- Modal header -->
            <div class="flex items-start justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    <div class="inline-flex gap-1 items-center">
                        Add New Currency
                    </div>
                    <div class="text-muted-foreground text-sm font-normal">Add a new currency to support in your transactions</div>
                </h3>
                <button type="button" class="closeAddCurrencyModal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                    <i data-lucide="X" class="w-5 h-5"></i>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <form class="p-4 md:p-5" method="POST" action="{{ route('settings.currencies.store') }}">
                @csrf

                <div class="grid gap-4 mb-4 grid-cols-1">
                    <div class="">
                        <label for="code" class="block mb-2 text-sm font-medium text-gray-900">Currency Code <span class="text-red-500">*</span></label>
                        <input type="text" id="code" name="code" placeholder="e.g. USD" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:border-blue-600 block w-full p-2.5 placeholder:text-muted-foreground" required />
                        <p class="text-xs text-gray-500 mt-2">3-letter ISO currency code</p>
                    </div>
                    <div class="">
                        <label for="name" class="block mb-2 text-sm font-medium text-gray-900">Currency Name <span class="text-red-500">*</span></label>
                        <input type="text" id="name" placeholder="e.g. US Dollar" name="name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:border-blue-600 block w-full p-2.5 placeholder:text-muted-foreground" required />
                    </div>
                    <div class="">
                        <label for="symbol" class="block mb-2 text-sm font-medium text-gray-900">Currency Symbol <span class="text-red-500">*</span></label>
                        <input type="text" id="symbol" name="symbol" placeholder="e.g. $" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:border-blue-600 block w-full p-2.5 placeholder:text-muted-foreground" required />
                    </div>

                    <input type="hidden" name="symbol_position" value="left" />
                    <input type="hidden" name="is_active" value="1" />
                    <input type="hidden" name="is_default" value="0" />


                    <hr />
                </div>

                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">

                    <button type="button" class="closeAddCurrencyModal block items-center border bg-background text-foreground hover:bg-accent hover:text-accent-foreground focus:ring-4 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Cancel
                    </button>
                    <button type="submit" class="text-white block items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Add Currency
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="exchangeRateModal" tabindex="-1" aria-hidden="true" class="so-modal hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-lg shadow-sm">
            <!-- Modal header -->
            <div class="flex items-start justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    <div class="inline-flex gap-1 items-center">
                        Add Exchange Rate
                    </div>

                    <div class="text-muted-foreground text-sm font-normal">Select a date and enter exchange rates for each currency.</div>
                </h3>
                <button type="button" class="closeExchangeRateModal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                    <i data-lucide="X" class="w-5 h-5"></i>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <form class="p-4 md:p-5" method="POST" action="{{ route('settings.currencies.rates.store') }}">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 py-4">
                    <div class="space-y-4">
                        <div>
                            <label class="items-center gap-2 font-medium select-none group-data-[disabled=true]:pointer-events-none group-data-[disabled=true]:opacity-50 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 text-sm mb-3 block">Select Date</label>
                            <div class="flex justify-center">
                                <div id="datepicker-custom"></div>

                                <input type="hidden" name="selected_date" id="selected_date">
                            </div>
                        </div>
                        <div class="bg-blue-50 border border-blue-200 rounded-md p-3 hidden selected-date-holder">
                            <p class="text-xs">
                                <span class="text-gray-600">Selected Date:</span>
                                <span class="ml-1 font-bold selected-date"></span>
                            </p>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <label data-slot="label" class="items-center gap-2 font-medium select-none group-data-[disabled=true]:pointer-events-none group-data-[disabled=true]:opacity-50 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 text-sm mb-3 block">Exchange Rates</label>
                            <div class="border rounded-md p-4 space-y-3 max-h-[450px] overflow-y-auto">
                                <div class="bg-green-50 border border-green-200 rounded-md p-3">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-xs">
                                                @if(isset($baseCurrency))
                                                    {{ $baseCurrency->code }} - {{ $baseCurrency->name }}
                                                @else
                                                    Base Currency
                                                @endif
                                            </p>
                                            <p class="text-xs text-gray-500 mt-0.5">Base Currency</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-xs">1.0000</p>
                                        </div>
                                    </div>
                                </div>
                                @if(isset($rateCurrencies) && $rateCurrencies->count() > 0)
                                    @foreach($rateCurrencies as $rc)
                                        <div class="space-y-2">
                                            <label class="flex items-center gap-2 font-medium text-xs" for="rate_{{ $rc->id }}">{{ $rc->code }} - {{ $rc->name }}</label>
                                            <div class="flex items-center gap-2">
                                                <span class="text-xs text-gray-500">1 {{ $baseCurrency?->code ?? 'BASE' }} =</span>
                                                <input type="number" step="0.00000001" id="rate_{{ $rc->id }}" name="rates[{{ $rc->id }}]" placeholder="0.00000000" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:border-blue-600 block w-full p-2.5 placeholder:text-muted-foreground" />
                                                <span class="text-xs text-gray-500 whitespace-nowrap">{{ $rc->code }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="text-xs text-gray-500">No other currencies to set rates for.</div>
                                @endif

                            </div>
                        </div>
                        <div class="bg-amber-50 border border-amber-200 rounded-md p-3">
                            <p class="text-xs text-amber-800">
                                <span>💡 </span>
                                Enter how many units of the other currency equal 1
                                {{ $baseCurrency?->code ?? 'BASE' }} on the selected date.
                            </p>
                        </div>
                    </div>
                </div>


                <hr class="mb-4" />

                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">

                    <button type="button" class="closeExchangeRateModal block items-center border bg-background text-foreground hover:bg-accent hover:text-accent-foreground focus:ring-4 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Cancel
                    </button>
                    <button type="submit" class="text-white block items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center disabled:opacity-50 submit" disabled="true">
                        Save Rate
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="editCurrencyModal" tabindex="-1" aria-hidden="true" class="so-modal hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-lg shadow-sm">
            <!-- Modal header -->
            <div class="flex items-start justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    <div class="inline-flex gap-1 items-center">
                        Edit Currency
                    </div>
                    <div class="text-muted-foreground text-sm font-normal">Add a new currency to support in your transactions</div>
                </h3>
                <button type="button" class="closeEditCurrencyModal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                    <i data-lucide="X" class="w-5 h-5"></i>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <form class="p-4 md:p-5" method="POST" action="" id="editCurrencyForm">
                @csrf
                @method('PUT')
                <input type="hidden" name="id">
                <div class="grid gap-4 mb-4 grid-cols-1">
                    <div class="">
                        <label for="edit_code" class="block mb-2 text-sm font-medium text-gray-900">Currency Code <span class="text-red-500">*</span></label>
                        <input type="text" id="edit_code" name="code" placeholder="e.g. USD" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:border-blue-600 block w-full p-2.5 placeholder:text-muted-foreground" required />
                        <p class="text-xs text-gray-500 mt-2">3-letter ISO currency code</p>
                    </div>
                    <div class="">
                        <label for="edit_name" class="block mb-2 text-sm font-medium text-gray-900">Currency Name <span class="text-red-500">*</span></label>
                        <input type="text" id="edit_name" placeholder="e.g. US Dollar" name="name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:border-blue-600 block w-full p-2.5 placeholder:text-muted-foreground" required />
                    </div>
                    <div class="">
                        <label for="edit_symbol" class="block mb-2 text-sm font-medium text-gray-900">Currency Symbol <span class="text-red-500">*</span></label>
                        <input type="text" id="edit_symbol" name="symbol" placeholder="e.g. $" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:border-blue-600 block w-full p-2.5 placeholder:text-muted-foreground" required />
                    </div>

                    <input type="hidden" name="symbol_position" value="left" />


                    <hr />
                </div>

                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">

                    <button type="button" class="closeEditCurrencyModal block items-center border bg-background text-foreground hover:bg-accent hover:text-accent-foreground focus:ring-4 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Cancel
                    </button>
                    <button type="submit" class="text-white block items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Edit Currency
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

<script>
    $(function() {

        const addCurrencyModalEl = document.getElementById('addCurrencyModal');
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
        const addCurrencyModal = new Modal(addCurrencyModalEl, options, instanceOptions);

        $(document).on('click', '#addCurrency', function(e) {
            e.preventDefault();
            addCurrencyModal.show();
        });
        $(document).on('click', '.closeAddCurrencyModal', function(e) {
            e.preventDefault();
            $(addCurrencyModalEl).find('form')[0].reset();
            if (document.activeElement) {
                document.activeElement.blur();
            }
            addCurrencyModal.hide();
        });
        const exchangeRateModalEl = document.getElementById('exchangeRateModal');
        const exchangeRateModal = new Modal(exchangeRateModalEl, options, instanceOptions);

        $(document).on('click', '#addExchangeRate', function(e) {
            e.preventDefault();
            exchangeRateModal.show();
        });
        $(document).on('click', '.closeExchangeRateModal', function(e) {
            e.preventDefault();
            $(exchangeRateModalEl).find('form')[0].reset();
            if (document.activeElement) {
                document.activeElement.blur();
            }
            if (datepicker) {
                datepicker.destroy();   // completely remove datepicker instance
                initDatePicker();        // rebind clean version
            }
            $(exchangeRateModalEl).find('.selected-date').text('').closest('.selected-date-holder').addClass('hidden');
            $(exchangeRateModalEl).find('#selected_date').val('');
            $(exchangeRateModalEl).find('form').find('.submit').attr('disabled', true);
            exchangeRateModal.hide();
        });

        const editCurrencyModalEl = document.getElementById('editCurrencyModal');
        const editCurrencyModal = new Modal(editCurrencyModalEl, options, instanceOptions);
        $(document).on('click', '#currenciesTable .edit', function(e) {
            e.preventDefault();
            let id = $(this).data('id');
            let code = $(this).data('code');
            let name = $(this).data('name');
            let symbol = $(this).data('symbol');
            $(editCurrencyModalEl).find('input[name=\"id\"]').val(id);
            $(editCurrencyModalEl).find('#edit_code').val(code);
            $(editCurrencyModalEl).find('#edit_name').val(name);
            $(editCurrencyModalEl).find('#edit_symbol').val(symbol);
            // set form action
            $('#editCurrencyForm').attr('action', '/settings/currencies/' + id);
            editCurrencyModal.show();
        });
        $(document).on('click', '.closeEditCurrencyModal', function(e) {
            e.preventDefault();
            $(addCurrencyModalEl).find('form')[0].reset();
            if (document.activeElement) {
                document.activeElement.blur();
            }
            editCurrencyModal.hide();
        });

        // Confirm before setting school default currency
        $(document).on('submit', '#setDefaultCurrencyForm', function(e){
            const $sel = $(this).find('#defaultCurrency');
            const selectedText = $sel.find('option:selected').text();
            if(!selectedText || $sel.val() === ''){
                return; // native required will handle empty case
            }
            const msg = `Are you sure you want to set default currency to ${selectedText}?\nAfter this update you will not be able to change it again.`;
            if(!confirm(msg)){
                e.preventDefault();
                return false;
            }
        });


        $('#datepicker-custom').on('changeDate', function (e) {
            const date = e.detail.date;
            if (!date) return;

            // Format → Month FullName DD, YYYY
            const formatted = date.toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: '2-digit',
            });

            $(exchangeRateModalEl).find('.selected-date').text(formatted).closest('.selected-date-holder').removeClass('hidden');
            // Set backend-friendly format (Y-m-d)
            const yyyy = date.getFullYear();
            const mm = String(date.getMonth() + 1).padStart(2, '0');
            const dd = String(date.getDate()).padStart(2, '0');

            const iso = `${yyyy}-${mm}-${dd}`;
            $(exchangeRateModalEl).find('#selected_date').val(iso);
            $(exchangeRateModalEl).find('form').find('.submit').attr('disabled', false);

            // Fetch saved rates for this date and populate inputs
            $.ajax({
                url: '{{ route('settings.currencies.rates.fetch') }}',
                method: 'GET',
                data: { date: iso },
                success: function(resp){
                    if(resp && resp.success){
                        // Clear all inputs first
                        $(exchangeRateModalEl).find('input[name^=\"rates[\"]').val('');
                        if(resp.rates){
                            Object.keys(resp.rates).forEach(function(curId){
                                const val = resp.rates[curId];
                                const $input = $(exchangeRateModalEl).find(`input[name=\"rates[${curId}]\"]`);
                                if($input.length){
                                    $input.val(val);
                                }
                            });
                        }
                    }
                }
            });
        });


        initDatePicker();
    });
    let datepicker;
    function initDatePicker(){
        const $datepickerEl = document.getElementById('datepicker-custom');
        const today = new Date();
        // optional options with default values and callback functions
        const datepickerOptions = {
            defaultDatepickerId: null,
            autohide: false,
            format: 'mm/dd/yyyy',
            maxDate: today,
            minDate: null,
            orientation: 'bottom',
            buttons: false,
            autoSelectToday: false,
            title: null,
            rangePicker: false,
            onShow: () => {},
            onHide: () => {},
        };

        const datepickerInstanceOptions = {
            override: true
        };
        datepicker = new Datepicker($datepickerEl, datepickerOptions, datepickerInstanceOptions);
    }
</script>

@endsection
