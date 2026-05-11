@extends('dashboard.layouts.default')
@section('title', $title)
@section('page_heading', 'General Settings')
@section('content')
<section class="flex flex-wrap gap-6 md:h-[calc(100vh-100px)]">

    @include('dashboard.components.settings.sidebar')

    <div class="flex-1 overflow-auto">
        <div class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl border">
            <div class="grid auto-rows-min grid-rows-[auto_auto] items-start gap-1.5 px-6 pt-6">
                <h4 class="leading-none">General Settings</h4>
                <p class="text-muted-foreground">Manage general settings</p>
            </div>
            <div class="px-6 space-y-6"></div>
        </div>
    </div>
</section>
@endsection

