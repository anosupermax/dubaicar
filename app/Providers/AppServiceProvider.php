<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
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
        Gate::before(function ($user, $ability) {
            if ($user->role === 'owner') return true;
            return null;
        });

        Gate::define('manage-finance', fn ($user) => in_array($user->role, ['owner', 'accountant']));
        Gate::define('manage-workshop', fn ($user) => in_array($user->role, ['owner', 'workshop_manager']));
        Gate::define('manage-inventory', fn ($user) => in_array($user->role, ['owner', 'inventory_officer', 'workshop_manager']));
        Gate::define('manage-sales', fn ($user) => in_array($user->role, ['owner', 'sales_officer']));
        Gate::define('manage-customers', fn ($user) => in_array($user->role, ['owner', 'service_adviser', 'workshop_manager', 'accountant']));
        Gate::define('admin', fn ($user) => $user->role === 'owner');
    }
}
