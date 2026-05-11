@extends('dashboard.layouts.default')
@section('title', 'Dashboard')
@section('page_heading', 'Dashboard Overview')
@section('content')
    @role(\App\Models\User::ROLE_ADMIN)
        Dashboard
    @else
        @include('dashboard.components.accountant')
    @endrole
@endsection
