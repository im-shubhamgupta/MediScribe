<?php

namespace App\Core\Modules\Contracts;

interface ModuleInterface
{
    public function name(): string;

    public function alias(): string;

    public function path(): string;

    public function isEnabled(): bool;
}
