<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\FestivalRepositoryInterface;
use App\Repositories\FestivalRepository;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            FestivalRepositoryInterface::class,
            FestivalRepository::class
        );
    }

    public function boot(): void
    {
        //
    }
}
