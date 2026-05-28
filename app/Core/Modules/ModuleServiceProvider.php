<?php

namespace App\Core\Modules;

use Illuminate\Support\ServiceProvider;

abstract class ModuleServiceProvider extends ServiceProvider
{
    abstract public function moduleName(): string;

    abstract public function moduleAlias(): string;

    public function register(): void
    {
        $configPath = $this->modulePath('Config/config.php');

        if (file_exists($configPath)) {
            $this->mergeConfigFrom($configPath, $this->moduleAlias());
        }
    }

    public function boot(): void
    {
        $this->loadRoutes();
        $this->loadViews();
        $this->loadMigrations();
        $this->loadTranslations();
    }

    protected function modulePath(string $path = ''): string
    {
        return module_path($this->moduleName(), $path);
    }

    protected function loadRoutes(): void
    {
        $webRoutes = $this->modulePath('Routes/web.php');

        if (file_exists($webRoutes)) {
            $this->loadWebRoutes($webRoutes);
        }

        $apiRoutes = $this->modulePath('Routes/api.php');

        if (file_exists($apiRoutes)) {
            $this->loadApiRoutes($apiRoutes);
        }
    }

    protected function loadWebRoutes(string $path): void
    {
        $this->app['router']
            ->middleware(['web', 'module.enabled:'.$this->moduleName()])
            ->prefix($this->moduleAlias())
            ->name($this->moduleAlias().'.')
            ->group($path);
    }

    protected function loadApiRoutes(string $path): void
    {
        $this->app['router']
            ->middleware(['api', 'module.enabled:'.$this->moduleName()])
            ->prefix('api/'.$this->moduleAlias())
            ->name('api.'.$this->moduleAlias().'.')
            ->group($path);
    }

    protected function loadViews(): void
    {
        $viewsPath = $this->modulePath('Resources/views');

        if (is_dir($viewsPath)) {
            $this->loadViewsFrom($viewsPath, $this->moduleAlias());
        }
    }

    protected function loadMigrations(): void
    {
        $migrationsPath = $this->modulePath('Database/Migrations');

        if (is_dir($migrationsPath)) {
            $this->loadMigrationsFrom($migrationsPath);
        }
    }

    protected function loadTranslations(): void
    {
        $langPath = $this->modulePath('Resources/lang');

        if (is_dir($langPath)) {
            $this->loadTranslationsFrom($langPath, $this->moduleAlias());
        }
    }
}
