<?php

namespace App\Providers;

use App\Core\Modules\ModuleManager;
use Illuminate\Support\ServiceProvider;

class ModulesBootstrapProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ModuleManager::class);

        $this->app->booting(function (): void {
            $this->app->make(ModuleManager::class)->registerEnabledProviders();
        });
    }
}
