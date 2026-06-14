<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Services\PermissionService;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Intercept native Laravel authorization checks and pass them safely 
        // through your permission service
        Gate::before(function ($user, $ability) {
            if (PermissionService::can($ability)) {
                return true;
            }
        });
    }
}