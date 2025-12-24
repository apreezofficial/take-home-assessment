<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\S3StorageService;

class StorageServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton(S3StorageService::class, function ($app) {
            return new S3StorageService();
        });
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}