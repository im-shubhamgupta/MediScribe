<?php

namespace Modules\MediRx\Providers;

use App\Core\Modules\ModuleServiceProvider;

class MediRxServiceProvider extends ModuleServiceProvider
{
    public function moduleName(): string
    {
        return 'MediRx';
    }

    public function moduleAlias(): string
    {
        return 'medirx';
    }
}
