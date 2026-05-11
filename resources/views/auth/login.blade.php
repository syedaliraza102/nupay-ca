@extends('layouts.auth')
@section('title', 'Login')
@section('content')
<section class="min-h-screen flex items-center justify-center">
    <div class="w-[320px]">
        <div class="flex items-center justify-center mb-5">
            <div class="w-20 h-20"><img src="{{asset('static/images/nupay-logo.png')}}" alt="Nupay"></div>
        </div>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-holder p-4 bg-gray-100 border border-gray-300 rounded-lg">
                <div class="email mb-3">
                    <label for="email" class="block label">Username</label>
                    <input type="email" id="email" value="{{old('email')}}" name="email" required autofocus autocomplete="username" class="field">
                </div>
                <div class="password mb-3">
                    <label for="password" class="block label">Password</label>
                    <input type="password" id="password"  name="password" required autocomplete="current-password"
                    class="field">
                </div>
                <div class="remember-me mb-3">
                    <label for="remember_me" class="inline-flex items-center gap-2">
                        <input id="remember_me" type="checkbox" class="appearance-none rounded w-[16px] h-[16px] bg-white text-blue-600 border-accent-default focus:shadow-none focus:outline-none focus:ring-0 focus:ring-offset-0" name="remember">
                        <span class="">{{ __('Remember me') }}</span>
                    </label>
                </div>
                <button type="submit" class="auth-btn-primary">Sign In</button>
            </div>
            <div class="my-6 border border-gray-300 rounded-lg p-6">

                @if (Route::has('password.request'))
                <div class="forget-pass text-center text-blue-600 font-semibold">
                    <a class="" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                </div>
                @endif
            </div>

            @if ($errors->any())
                <div class="mt-4 text-red-800 text-center">
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </form>
    </div>
</section>

@endsection
