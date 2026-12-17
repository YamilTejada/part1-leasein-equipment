<?php

namespace App\Providers;

use App\Modules\Equipment\Application\Contracts\EquipmentRepository;
use App\Modules\Equipment\Infrastructure\Persistence\EloquentEquipmentRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bind the Equipment repository contract to its Eloquent adapter.
     */
    public function register(): void
    {
        $this->app->bind(EquipmentRepository::class, EloquentEquipmentRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
