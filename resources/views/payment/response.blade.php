@extends('layouts.default')
@section('title', 'Payment Status')
@section('content')
    <div class="min-h-screen bg-gray-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 w-full max-w-md p-6 text-center">
            <div class="flex items-center justify-center mb-4">
                <div class="w-12 h-12 rounded-full flex items-center justify-center {{
                    in_array($status, ['failed','cancel','cancelled']) ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600'
                }}">
                    <i data-lucide="{{ in_array($status, ['failed','cancel','cancelled']) ? 'x-circle' : 'check-circle' }}" class="w-6 h-6"></i>
                </div>
            </div>
            <h1 class="text-lg font-semibold text-gray-900">Payment Status</h1>
            <p class="text-sm text-gray-600 mt-2">{{ $message }}</p>
            @if($transaction)
                @if($transaction->order_reference)
                    <p class="text-xs text-gray-400 mt-4">Order Number: {{ $transaction->order_reference }}</p>
                @endif
                @if($transaction->transaction_reference)
                    <p class="text-xs text-gray-400 mt-1">Transaction Reference: {{ $transaction->transaction_reference }}</p>
                @endif
                <p class="text-xs text-gray-400 mt-4">Note: please make sure to save these details for future reference if payment is missing.</p>
            @else
                <p class="text-xs text-gray-400 mt-4">Note: please make sure to save your payment details for future reference if payment is missing.</p>
            @endif
            <p class="text-xs text-gray-400 mt-4">You can close this page.</p>
        </div>
    </div>
@endsection
