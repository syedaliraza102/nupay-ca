<?php

namespace App\Providers;


use App\Models\SchoolClass;
use App\Models\SchoolSection;
use App\Models\SchoolSession;
use App\Observers\SchoolClassObserver;
use App\Observers\SchoolSectionObserver;
use App\Observers\SchoolSessionObserver;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\ServiceProvider;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        SchoolSession::observe(SchoolSessionObserver::class);
        SchoolClass::observe(SchoolClassObserver::class);
        SchoolSection::observe(SchoolSectionObserver::class);
        if (app()->environment('local')) {
            Http::globalOptions([
                'verify' => false,
            ]);
        }
    }
}
