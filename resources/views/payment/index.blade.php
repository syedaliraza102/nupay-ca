@extends('layouts.default')
@section('title', 'Online Payment')
@section('content')
    <div class="min-h-screen bg-gray-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 w-full max-w-md">

            <!-- Header: Invoice / Amount -->
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase tracking-widest mb-1">Amount Due</p>
                        <h1 class="text-4xl font-bold text-gray-900">{{ strtoupper($payCurrency ?? (optional($invoiceStudent->invoice)->currency ?? 'USD')) . ' ' . number_format((float) ($displayPayAmount ?? abs((float) ($invoiceStudent->overpaid_amount ?? 0) - (float) ($invoiceStudent->remaining_amount ?? 0))), 2) }}</h1>
                        @if(!empty($fxNote))
                            <div class="text-xs text-red-600 mt-2">{{ $fxNote }}</div>
                        @endif
                    </div>
                    <span class="status-badge {{$map[$invoiceStudent->payment_status][1] ?? 'warning'}} capitalize">
                        {{$map[$invoiceStudent->payment_status][0] ?? 'Unknown'}}
                    </span>
                </div>

                <!-- Invoice Meta -->
                <div class="mt-4 flex flex-col gap-1">
                    <div class="flex items-center gap-2 text-sm text-gray-500">
                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 4H7a2 2 0 01-2-2V6a2 2 0 012-2h5l5 5v11a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Invoice <span class="font-semibold text-gray-700">{{ $invoiceStudent->invoice?->code }}</span></span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-500">
                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span>{{ $invoiceStudent->student?->first_name }} {{ $invoiceStudent->student?->last_name }} &mdash; <span class="text-gray-600">{{ $invoiceStudent->student?->email }}</span></span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-500">
                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>Due <span class="font-semibold text-gray-700">{{ \Carbon\Carbon::parse($invoiceStudent->invoice?->due_date)->format('M j, Y') }}</span></span>
                    </div>
                </div>
            </div>

            @if($invoiceStudent->payment_status !== \App\Models\InvoiceStudent::STATUS_PAID)

            <!-- Payment Form -->
            <form method="POST" action="{{ route('invoice.payment.online.initiate') }}" class="p-6 flex flex-col gap-4">
                @csrf
                <input type="hidden" name="invoice_id" value="{{ encrypt($invoiceStudent->id) }}" />
                <p class="text-sm font-semibold text-gray-700">Payment Details</p>

                <!-- Name Row -->
                <div class="flex gap-3">
                    <div class="flex-1 flex flex-col gap-1">
                        <label class="text-xs font-medium text-gray-500">First Name</label>
                        <input
                            type="text"
                            name="first_name"
                            value="{{ $invoiceStudent->student?->first_name }}"
                            placeholder="John"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        />
                    </div>
                    <div class="flex-1 flex flex-col gap-1">
                        <label class="text-xs font-medium text-gray-500">Last Name</label>
                        <input
                            type="text"
                            name="last_name"
                            value="{{ $invoiceStudent->student?->last_name }}"
                            placeholder="Doe"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        />
                    </div>
                </div>

                <!-- Phone -->
                <div class="flex flex-col gap-1">
                    <label class="text-xs font-medium text-gray-500">Mobile Phone Number</label>
                    <input
                        type="tel"
                        name="mobile_phone_number"
                        placeholder="+263 77 123 4567"
                        class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                    />
                </div>

                <!-- Email -->
                <div class="flex flex-col gap-1">
                    <label class="text-xs font-medium text-gray-500">Email Address<span class="text-red-600">*</span></label>
                    <input
                        type="email"
                        name="email"
                        value="{{ $invoiceStudent->student?->email }}"
                        placeholder="john@example.com"
                        class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" required
                    />
                </div>

                <!-- Payment Method -->
                {{-- <div class="flex flex-col gap-1">
                    <label class="text-xs font-medium text-gray-500">Payment Method<span class="text-red-600">*</span></label>
                    <div class="relative">
                        <select name="payment_method" class="w-full appearance-none rounded-lg border border-gray-200 px-3 py-2.5 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition pr-9 cursor-pointer" required>
                            <option value="" disabled selected>Select a method</option>
                            <option value="WALLETPLUS">Wallet Plus</option>
                            <option value="ECOCASH">EcoCash</option>
                            <option value="INNBUCKS">Inn Bucks</option>
                            <option value="CARD">Card</option>
                            <option value="OMARI">Omari</option>
                            <option value="ONEMONEY">One Money</option>
                        </select>
                    </div>
                </div> --}}

                <!-- Divider + Amount Summary -->
                <div class="rounded-xl bg-gray-50 border border-gray-100 px-4 py-3 flex flex-col gap-1.5 text-sm">
                    <div class="flex justify-between text-gray-500">
                        <span>Invoice Total</span>
                        <span class="font-medium text-gray-700">{{strtoupper(optional($invoiceStudent->invoice)->currency ?? 'USD').' '.number_format((float)$invoiceStudent->total_amount, 2)}}</span>
                    </div>
                    <div class="flex justify-between text-gray-500">
                        <span>Already Paid</span>
                        <span class="font-medium text-green-600">{{strtoupper(optional($invoiceStudent->invoice)->currency ?? 'USD').' '.number_format((float)$invoiceStudent->total_paid, 2)}}</span>
                    </div>
                    <div class="border-t border-gray-200 my-1"></div>
                    <div class="flex justify-between font-semibold text-gray-800">
                        <span>Balance Due</span>
                        <span class="text-red-500">{{strtoupper(optional($invoiceStudent->invoice)->currency ?? 'USD').' '.number_format(abs((float) ($invoiceStudent->overpaid_amount ?? 0) - (float) ($invoiceStudent->remaining_amount ?? 0)), 2)}}</span>
                    </div>
                </div>

                <!-- Submit Button -->
                <button class="w-full bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-semibold text-sm py-3 rounded-xl transition flex items-center justify-center gap-2" type="submit">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    Pay {{ strtoupper($payCurrency ?? (optional($invoiceStudent->invoice)->currency ?? 'USD')) . ' ' . number_format((float) ($displayPayAmount ?? abs((float) ($invoiceStudent->overpaid_amount ?? 0) - (float) ($invoiceStudent->remaining_amount ?? 0))), 2) }}
                </button>

                <p class="text-center text-xs text-gray-400">
                    Your payment is encrypted and secure.
                </p>
            </form>

            @else

            <!-- Already Paid -->
            <div class="p-6 flex flex-col items-center justify-center gap-4">
                <div class="flex items-center justify-center bg-green-500 rounded-full w-16 h-16 mx-auto text-white p-5">
                    <i data-lucide="check-circle"></i>
                </div>
                <p class="text-center text-sm text-gray-500 font-medium">
                    You have already made payment for this invoice.
                </p>
            </div>

            @endif
        </div>
    </div>
@endsection

@section('JS')

@endsection
