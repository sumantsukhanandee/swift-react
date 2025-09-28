<?php

namespace App\Providers;

use App\Repositories\Eloquent\VacancyRepository;
use App\Repositories\Interfaces\ShiftsRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ShiftsRepositoryInterface::class, VacancyRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
