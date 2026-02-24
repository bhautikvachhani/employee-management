<?php

namespace App\Providers;

use App\Services\EmployeeService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(EmployeeService::class, function ($app) {
            return new EmployeeService();
        });
    }

    public function boot(): void
    {
        //
    }
}
