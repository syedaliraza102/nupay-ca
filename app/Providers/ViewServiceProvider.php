<?php

namespace App\Providers;

use App\Models\SchoolSession;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
        View::composer('dashboard.components.sidebar', function ($view) {
            $user = Auth::user();

            // If no user, nothing to show
            if (!$user) {
                return $view->with('sessions', []);
            }

            // Users who SHOULD see session dropdown
            if (!$user->hasRole(User::ROLE_ADMIN)) {
                $sessions = SchoolSession::where('school_id', $user->school_id)->orderBy('id')->get();
            } else {
                // Admin/superadmin get ZERO sessions
                $sessions = [];
            }

            $view->with('sessions', $sessions);
        });
    }
}
