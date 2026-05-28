<?php

namespace App\Core\Modules;

use App\Core\Modules\Contracts\ModuleInterface;
use Illuminate\Support\Arr;

class Module implements ModuleInterface
{
    public function __construct(
        protected string $name,
        protected string $alias,
        protected string $path,
        protected array $manifest = [],
    ) {}

    public function name(): string
    {
        return $this->name;
    }

    public function alias(): string
    {
        return $this->alias;
    }

    public function path(): string
    {
        return $this->path;
    }

    public function isEnabled(): bool
    {
        return in_array($this->name, config('modules.enabled', []), true);
    }

    /**
     * @return list<class-string>
     */
    public function providers(): array
    {
        return Arr::wrap($this->manifest['providers'] ?? []);
    }

    public function manifest(): array
    {
        return $this->manifest;
    }
}
