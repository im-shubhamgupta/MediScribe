<?php

use App\Core\Modules\ModuleManager;

if (! function_exists('module_path')) {
    function module_path(string $module, string $path = ''): string
    {
        $base = config('modules.path').DIRECTORY_SEPARATOR.$module;

        return $path === '' ? $base : $base.DIRECTORY_SEPARATOR.ltrim($path, DIRECTORY_SEPARATOR);
    }
}

if (! function_exists('module_enabled')) {
    function module_enabled(string $module): bool
    {
        $instance = app(ModuleManager::class)->find($module);

        return $instance !== null && $instance->isEnabled();
    }
}
