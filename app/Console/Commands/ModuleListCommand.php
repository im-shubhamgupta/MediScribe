<?php

namespace App\Console\Commands;

use App\Core\Modules\ModuleManager;
use Illuminate\Console\Command;

class ModuleListCommand extends Command
{
    protected $signature = 'module:list';

    protected $description = 'List all registered modules and their status';

    public function handle(ModuleManager $modules): int
    {
        $rows = $modules->all()->map(fn ($module): array => [
            $module->name(),
            $module->alias(),
            $module->isEnabled() ? '<fg=green>enabled</>' : '<fg=red>disabled</>',
            $module->path(),
        ]);

        if ($rows->isEmpty()) {
            $this->warn('No modules found in '.config('modules.path'));

            return self::SUCCESS;
        }

        $this->table(['Name', 'Alias', 'Status', 'Path'], $rows->toArray());

        return self::SUCCESS;
    }
}
// php artisan module:list — list modules and enabled/disabled status
// php artisan module:make {Name} — scaffold a new module