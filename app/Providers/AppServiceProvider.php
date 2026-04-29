<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(\App\Repositories\Interfaces\UserRepositoryInterface::class, \App\Repositories\Eloquent\UserRepository::class);
        $this->app->bind(\App\Repositories\Interfaces\BirdRepositoryInterface::class, \App\Repositories\Eloquent\BirdRepository::class);
        $this->app->bind(\App\Repositories\Interfaces\BirdTypeRepositoryInterface::class, \App\Repositories\Eloquent\BirdTypeRepository::class);
        $this->app->bind(\App\Repositories\Interfaces\CageRepositoryInterface::class, \App\Repositories\Eloquent\CageRepository::class);
        $this->app->bind(\App\Repositories\Interfaces\ScheduleRepositoryInterface::class, \App\Repositories\Eloquent\ScheduleRepository::class);
        $this->app->bind(\App\Repositories\Interfaces\TaskRepositoryInterface::class, \App\Repositories\Eloquent\TaskRepository::class);
        $this->app->bind(\App\Repositories\Interfaces\HealthReportRepositoryInterface::class, \App\Repositories\Eloquent\HealthReportRepository::class);
        $this->app->bind(\App\Repositories\Interfaces\NotificationRepositoryInterface::class, \App\Repositories\Eloquent\NotificationRepository::class);
        $this->app->bind(\App\Repositories\Interfaces\VaccineRecordRepositoryInterface::class, \App\Repositories\Eloquent\VaccineRecordRepository::class);
        $this->app->bind(\App\Repositories\Interfaces\ProductionRecordRepositoryInterface::class, \App\Repositories\Eloquent\ProductionRecordRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
