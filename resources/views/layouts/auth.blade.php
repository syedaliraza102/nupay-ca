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

        <title>{{ config('app.name', 'NuPay') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/scss/style.scss'])
        @yield('CSS')
    </head>
    <body class="font-sans antialiased">
        @yield('content')

        <!-- JS Scripts -->
        @vite(['resources/js/app.js'])
        @yield('JS')
    </body>
</html>
