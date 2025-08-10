<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(\App\Services\HotelSearchService::class);
        $this->app->singleton(\App\Services\HotelNormalizationService::class);
        $this->app->singleton(\App\Services\HotelDeduplicationService::class);
        $this->app->singleton(\App\Services\HotelFilterService::class);
        $this->app->singleton(\App\Services\HotelSortingService::class);
        
        $this->app->singleton(\App\Services\Suppliers\SupplierA::class);
        $this->app->singleton(\App\Services\Suppliers\SupplierB::class);
        $this->app->singleton(\App\Services\Suppliers\SupplierC::class);
        $this->app->singleton(\App\Services\Suppliers\SupplierD::class);
    }

    public function boot(): void
    {
        //
    }
}
