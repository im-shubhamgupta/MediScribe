<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ModuleMakeCommand extends Command
{
    protected $signature = 'module:make {name : The module name (e.g. Billing)}';

    protected $description = 'Create a new application module scaffold';

    public function handle(): int
    {
        $name = Str::studly($this->argument('name'));
        $alias = Str::kebab($name);
        $path = module_path($name);

        if (is_dir($path)) {
            $this->error("Module [{$name}] already exists at {$path}");

            return self::FAILURE;
        }

        $this->createStructure($name, $alias, $path);
        $this->info("Module [{$name}] created successfully.");
        $this->line("Add \"{$name}\" to MODULES_ENABLED in .env to enable it.");

        return self::SUCCESS;
    }

    protected function createStructure(string $name, string $alias, string $path): void
    {
        $directories = [
            'Config',
            'Database/Migrations',
            'Http/Controllers',
            'Http/Middleware',
            'Http/Requests',
            'Providers',
            'Resources/views',
            'Routes',
            'Services',
        ];

        foreach ($directories as $directory) {
            File::makeDirectory($path.'/'.$directory, 0755, true);
        }

        File::put($path.'/module.json', $this->manifestStub($name, $alias));
        File::put($path.'/Config/config.php', $this->configStub($alias));
        File::put($path.'/Providers/'.$name.'ServiceProvider.php', $this->providerStub($name, $alias));
        File::put($path.'/Http/Controllers/'.$name.'Controller.php', $this->controllerStub($name));
        File::put($path.'/Routes/web.php', $this->webRoutesStub($name));
        File::put($path.'/Routes/api.php', $this->apiRoutesStub($name));
        File::put($path.'/Resources/views/index.blade.php', $this->viewStub($name, $alias));
    }

    protected function manifestStub(string $name, string $alias): string
    {
        $provider = "Modules\\\\{$name}\\\\Providers\\\\{$name}ServiceProvider";

        return <<<JSON
{
    "name": "{$name}",
    "alias": "{$alias}",
    "description": "{$name} module",
    "priority": 10,
    "providers": [
        "{$provider}"
    ]
}
JSON;
    }

    protected function configStub(string $alias): string
    {
        return <<<PHP
<?php

return [
    'name' => '{$alias}',
];
PHP;
    }

    protected function providerStub(string $name, string $alias): string
    {
        return <<<PHP
<?php

namespace Modules\\{$name}\\Providers;

use App\\Core\\Modules\\ModuleServiceProvider;

class {$name}ServiceProvider extends ModuleServiceProvider
{
    public function moduleName(): string
    {
        return '{$name}';
    }

    public function moduleAlias(): string
    {
        return '{$alias}';
    }
}
PHP;
    }

    protected function controllerStub(string $name): string
    {
        return <<<PHP
<?php

namespace Modules\\{$name}\\Http\\Controllers;

use App\\Http\\Controllers\\Controller;
use Illuminate\\View\\View;

class {$name}Controller extends Controller
{
    public function index(): View
    {
        return view('{$this->kebabFromStudly($name)}::index');
    }
}
PHP;
    }

    protected function webRoutesStub(string $name): string
    {
        $controller = "Modules\\{$name}\\Http\\Controllers\\{$name}Controller";

        return <<<PHP
<?php

use Illuminate\\Support\\Facades\\Route;
use {$controller};

Route::get('/', [{$name}Controller::class, 'index'])->name('index');
PHP;
    }

    protected function apiRoutesStub(string $name): string
    {
        return <<<PHP
<?php

use Illuminate\\Http\\JsonResponse;
use Illuminate\\Support\\Facades\\Route;

Route::get('/health', fn (): JsonResponse => response()->json([
    'module' => '{$name}',
    'status' => 'ok',
]));
PHP;
    }

    protected function viewStub(string $name, string $alias): string
    {
        return <<<BLADE
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$name} Module</title>
</head>
<body>
    <h1>{$name} module is active</h1>
</body>
</html>
BLADE;
    }

    protected function kebabFromStudly(string $name): string
    {
        return Str::kebab($name);
    }
}
