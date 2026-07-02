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
        $this->app->bind(
            \App\Repositories\Interfaces\UserRepositoryInterface::class,
            \App\Repositories\Eloquent\UserRepository::class
        );
        $this->app->bind(
            \App\Repositories\Interfaces\StudentRepositoryInterface::class,
            \App\Repositories\Eloquent\StudentRepository::class
        );
        $this->app->bind(
            \App\Repositories\Interfaces\GroupRepositoryInterface::class,
            \App\Repositories\Eloquent\GroupRepository::class
        );
        $this->app->bind(
            \App\Repositories\Interfaces\FaceDataRepositoryInterface::class,
            \App\Repositories\Eloquent\FaceDataRepository::class
        );
        $this->app->bind(
            \App\Repositories\Interfaces\AttendanceRepositoryInterface::class,
            \App\Repositories\Eloquent\AttendanceRepository::class
        );
        $this->app->bind(
            \App\Repositories\Interfaces\ActivityLogRepositoryInterface::class,
            \App\Repositories\Eloquent\ActivityLogRepository::class
        );
        $this->app->bind(
            \App\Repositories\Interfaces\SettingRepositoryInterface::class,
            \App\Repositories\Eloquent\SettingRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
