<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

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
        // Register simple Blade conditionals for roles/permissions (works if Spatie is installed)
        Blade::if('role', function ($role) {
            return auth()->check() && method_exists(auth()->user(), 'hasRole') && auth()->user()->hasRole($role);
        });

        Blade::if('canDo', function ($permission) {
            return auth()->check() && method_exists(auth()->user(), 'can') && auth()->user()->can($permission);
        });
    }
}
