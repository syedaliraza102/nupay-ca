<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\SchoolExpense;
use App\Models\SchoolIncome;
use App\Models\SchoolVendor;
use App\Models\User;
use App\Policies\DashboardPolicy;
use App\Policies\StudentProfilePolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Blade;
// use Illuminate\Support\ServiceProvider;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\Student;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        'dashboard' => DashboardPolicy::class, // bind to string "dashboard"
        Student::class => StudentProfilePolicy::class,
        SchoolIncome::class => \App\Policies\IncomePolicy::class,
        SchoolExpense::class => \App\Policies\ExpensePolicy::class,
        SchoolVendor::class => \App\Policies\VendorPolicy::class,
        Category::class => \App\Policies\CategoryPolicy::class,
        Invoice::class => \App\Policies\InvoicePolicy::class,
    ];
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
        $this->registerPolicies();
        Gate::before(function (User $user, $ability) {
            return $user->hasRole(User::ROLE_ADMIN) ? true : null;
        });

        Blade::directive('directcan', function ($permission) {
            return "<?php if(auth()->user()->hasRole(\App\Models\User::ROLE_ADMIN) || in_array($permission, auth()->user()->getDirectPermissions()->pluck('name')->toArray())): ?>";
        });

        Blade::directive('enddirectcan', function () {
            return "<?php endif; ?>";
        });

        // Direct permission check (multiple permissions)
        Blade::directive('directcanany', function ($permissions) {
            return "<?php if(auth()->user()->hasRole(\App\Models\User::ROLE_ADMIN) || count(array_intersect(auth()->user()->getDirectPermissions()->pluck('name')->toArray(), (array) $permissions)) > 0): ?>";
        });

        Blade::directive('enddirectcanany', function () {
            return "<?php endif; ?>";
        });

    }
}
