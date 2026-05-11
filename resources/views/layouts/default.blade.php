<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Standard favicon -->
    <link rel="icon" href="{{ asset('static/images/nupay-favicon.ico') }}" type="image/x-icon">

    <!-- PNG favicon -->
    <link rel="icon" href="{{ asset('static/images/nupay-logo.png') }}" type="image/png">

    <!-- Apple Touch Icon (for iOS devices) -->
    <link rel="apple-touch-icon" href="{{ asset('static/images/nupay-logo.png') }}">

    <title>{{ config('app.name', 'NuPay')  }} - @yield('title')</title>

    <!-- Scripts -->
    @yield('beforeCSS')
    @vite(['resources/css/app.css', 'resources/scss/style.scss', 'resources/css/flowbite.css'])
    @yield('CSS')
</head>
<body class="font-nunito">
    <main class="min-h-screen w-full bg-gray-50">
        @yield('content')
        @include('dashboard.components.toast')
    </main>

    <!-- JS Scripts -->
    @vite(['resources/js/app.js'])
    @yield('componentJS')
    @yield('JS')
</body>
</html>

