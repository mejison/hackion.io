<?php

namespace App\Providers;

use App\Services\ApiEnvService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\ServiceProvider;

class ApiEnvProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        (new ApiEnvService())->processApiEnv();
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
    }
}
