<?php

namespace App\Providers;

use App\Repositories\Contracts\InventoryRepositoryInterface;
use App\Repositories\EloquentInventoryRepository;
use App\Services\InventoryService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(InventoryRepositoryInterface::class, EloquentInventoryRepository::class);
        $this->app->singleton(InventoryService::class);
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
    }
}
