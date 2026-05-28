<?php

namespace App\Core\Modules;

use App\Core\Modules\Contracts\ModuleInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use InvalidArgumentException;

class ModuleManager
{
    /** @var Collection<int, Module>|null */
    protected ?Collection $modules = null;

    /**
     * @return Collection<int, Module>
     */
    public function all(): Collection
    {
        if ($this->modules !== null) {
            return $this->modules;
        }

        $path = config('modules.path');

        if (! is_dir($path)) {
            return $this->modules = collect();
        }

        $this->modules = collect(File::directories($path))
            ->map(fn (string $directory): ?Module => $this->makeModule($directory))
            ->filter()
            ->values();

        return $this->modules;
    }

    /**
     * @return Collection<int, Module>
     */
    public function enabled(): Collection
    {
        return $this->all()->filter(fn (ModuleInterface $module): bool => $module->isEnabled());
    }

    public function find(string $name): ?Module
    {
        return $this->all()->first(fn (ModuleInterface $module): bool => $module->name() === $name);
    }

    public function registerEnabledProviders(): void
    {
        foreach ($this->enabled() as $module) {
            foreach ($module->providers() as $provider) {
                if (! class_exists($provider)) {
                    throw new InvalidArgumentException("Module [{$module->name()}] provider [{$provider}] does not exist.");
                }

                app()->register($provider);
            }
        }
    }

    protected function makeModule(string $directory): ?Module
    {
        $manifestPath = $directory.DIRECTORY_SEPARATOR.'module.json';

        if (! file_exists($manifestPath)) {
            return null;
        }

        $manifest = json_decode(file_get_contents($manifestPath), true);

        if (! is_array($manifest) || empty($manifest['name'])) {
            return null;
        }

        $name = $manifest['name'];
        $alias = $manifest['alias'] ?? strtolower($name);

        return new Module(
            name: $name,
            alias: $alias,
            path: $directory,
            manifest: $manifest,
        );
    }
}
