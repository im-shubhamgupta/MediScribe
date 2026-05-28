# MediRx — Module System Guide

> **Important:** This module system is **custom-built for this project**. It is **NOT** [nwidart/laravel-modules](https://github.com/nWidart/laravel-modules).  
> No third-party module package was installed. All core files live under `app/Core/Modules/` and modules live under `modules/`.

---

## Custom vs nwidart/laravel-modules


|                | **This project (custom)**                | **nwidart/laravel-modules**                |
| -------------- | ---------------------------------------- | ------------------------------------------ |
| Package        | None — built into the app                | `composer require nwidart/laravel-modules` |
| Module path    | `modules/{Name}/`                        | `Modules/{Name}/` (configurable)           |
| Manifest       | `module.json`                            | `module.json` (similar idea)               |
| Enable/disable | `MODULES_ENABLED` in `.env`              | `modules.enabled` in config                |
| Create module  | `php artisan module:make Name`           | `php artisan module:make Name`             |
| List modules   | `php artisan module:list`                | `php artisan module:list`                  |
| Base provider  | `App\Core\Modules\ModuleServiceProvider` | Package `ServiceProvider`                  |


Both follow the same **industry idea** (bounded contexts, isolated routes/config/views), but this repo uses **our own lightweight implementation** tailored for Laravel 13.

---

## Quick start

### 1. Enable modules in `.env`

```env
MODULES_ENABLED=MediRx
```

Multiple modules (comma-separated, no spaces required but trim is applied):

```env
MODULES_ENABLED=MediRx,Billing,Reports
```

### 2. Regenerate autoload (after adding new module classes)

```bash
composer dump-autoload
```

### 3. List modules

```bash
php artisan module:list
```

Example output:

```
+--------+--------+---------+-------------------------------------+
| Name   | Alias  | Status  | Path                                |
+--------+--------+---------+-------------------------------------+
| MediRx | medirx | enabled | /var/www/html/MediRx/modules/MediRx |
+--------+--------+---------+-------------------------------------+
```

### 4. Create a new module

```bash
php artisan module:make Billing
```

Then add the module name to `.env`:

```env
MODULES_ENABLED=MediRx,Billing
```

### 5. Run the application

```bash
php artisan serve
```

**MediRx URLs (default):**


| Type       | URL                                       | Route name          |
| ---------- | ----------------------------------------- | ------------------- |
| Web home   | `http://localhost:8000/medirx`            | `medirx.index`      |
| API health | `http://localhost:8000/api/medirx/health` | `api.medirx.health` |


### 6. Inspect routes for a module

```bash
php artisan route:list --path=medirx
```

---

## Artisan command reference

### `php artisan module:list`

Lists every module found under `modules/` that has a valid `module.json`.


| Column | Description                                        |
| ------ | -------------------------------------------------- |
| Name   | StudlyCase module name (e.g. `MediRx`)             |
| Alias  | URL/config prefix (e.g. `medirx`)                  |
| Status | `enabled` or `disabled` based on `MODULES_ENABLED` |
| Path   | Absolute path to module folder                     |


---

### `php artisan module:make {name}`

Scaffolds a new module.

**Syntax:**

```bash
php artisan module:make {name}
```

**Examples:**

```bash
php artisan module:make Billing
php artisan module:make PatientPortal
php artisan module:make Inventory
```

**What it creates:**

```
modules/{Name}/
├── module.json
├── Config/
│   └── config.php
├── Database/
│   └── Migrations/
├── Http/
│   ├── Controllers/
│   │   └── {Name}Controller.php
│   ├── Middleware/
│   └── Requests/
├── Providers/
│   └── {Name}ServiceProvider.php
├── Resources/
│   └── views/
│       └── index.blade.php
├── Routes/
│   ├── web.php
│   └── api.php
└── Services/
```

**After running:**

1. Add `{Name}` to `MODULES_ENABLED` in `.env`
2. Run `composer dump-autoload` (if needed)
3. Run `php artisan module:list` to confirm status

---

## Project structure (full)

```
MediRx/
├── app/
│   ├── Core/Modules/
│   │   ├── Contracts/
│   │   │   └── ModuleInterface.php      # Module contract
│   │   ├── Http/Middleware/
│   │   │   └── EnsureModuleEnabled.php  # Blocks disabled modules (404)
│   │   ├── Module.php                   # Module value object
│   │   ├── ModuleManager.php            # Discovery & provider registration
│   │   ├── ModuleServiceProvider.php    # Base class — extend per module
│   │   └── helpers.php                  # module_path(), module_enabled()
│   ├── Console/Commands/
│   │   ├── ModuleListCommand.php
│   │   └── ModuleMakeCommand.php
│   └── Providers/
│       └── ModulesBootstrapProvider.php # Boots enabled modules early
├── bootstrap/
│   ├── app.php                          # Registers module.enabled middleware
│   └── providers.php                    # Registers ModulesBootstrapProvider
├── config/
│   └── modules.php                      # enabled list, path, namespace
├── modules/
│   ├── .gitkeep
│   └── MediRx/                          # First module (example)
│       ├── module.json
│       ├── Config/config.php
│       ├── Providers/MediRxServiceProvider.php
│       ├── Http/Controllers/MediRxController.php
│       ├── Routes/web.php
│       ├── Routes/api.php
│       └── Resources/views/index.blade.php
├── composer.json                        # PSR-4: "Modules\\" => "modules/"
└── .env.example                         # MODULES_ENABLED=MediRx
```

---

## Module manifest — `module.json`

Every module **must** have `modules/{Name}/module.json`:

```json
{
    "name": "MediRx",
    "alias": "medirx",
    "description": "Core MediRx application module",
    "priority": 0,
    "providers": [
        "Modules\\MediRx\\Providers\\MediRxServiceProvider"
    ]
}
```


| Field         | Required | Description                             |
| ------------- | -------- | --------------------------------------- |
| `name`        | Yes      | StudlyCase name; must match folder name |
| `alias`       | No       | URL prefix (default: lowercase name)    |
| `description` | No       | Human-readable description              |
| `priority`    | No       | Reserved for future load ordering       |
| `providers`   | Yes      | FQCN list of module service providers   |


---

## Module service provider

Each module extends `App\Core\Modules\ModuleServiceProvider`:

```php
<?php

namespace Modules\MediRx\Providers;

use App\Core\Modules\ModuleServiceProvider;

class MediRxServiceProvider extends ModuleServiceProvider
{
    public function moduleName(): string
    {
        return 'MediRx';   // Must match module.json "name"
    }

    public function moduleAlias(): string
    {
        return 'medirx';   // URL prefix & config key
    }
}
```

**Automatically loaded by base provider:**


| Asset        | Path                   | Notes                                                              |
| ------------ | ---------------------- | ------------------------------------------------------------------ |
| Config       | `Config/config.php`    | Merged as `config('{alias}.*')`                                    |
| Web routes   | `Routes/web.php`       | Prefix: `/{alias}`, middleware: `web`, `module.enabled:{Name}`     |
| API routes   | `Routes/api.php`       | Prefix: `/api/{alias}`, middleware: `api`, `module.enabled:{Name}` |
| Views        | `Resources/views/`     | Namespace: `{alias}::` (e.g. `medirx::index`)                      |
| Migrations   | `Database/Migrations/` | Loaded via `loadMigrationsFrom`                                    |
| Translations | `Resources/lang/`      | Loaded if folder exists                                            |


---

## Routing

### Web routes

File: `modules/MediRx/Routes/web.php`

```php
<?php

use Illuminate\Support\Facades\Route;
use Modules\MediRx\Http\Controllers\MediRxController;

Route::get('/', [MediRxController::class, 'index'])->name('index');
Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');
```


| Item              | Value                                    |
| ----------------- | ---------------------------------------- |
| URL prefix        | `/medirx`                                |
| Full URL example  | `/medirx/patients`                       |
| Route name prefix | `medirx.` (e.g. `medirx.patients.index`) |
| Middleware        | `web`, `module.enabled:MediRx`           |


**Generate URLs in Blade/PHP:**

```php
route('medirx.index');
route('medirx.patients.index');
```

### API routes

File: `modules/MediRx/Routes/api.php`

```php
<?php

use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => response()->json(['status' => 'ok']))
    ->name('health');
```


| Item              | Value                                    |
| ----------------- | ---------------------------------------- |
| URL prefix        | `/api/medirx`                            |
| Full URL example  | `/api/medirx/health`                     |
| Route name prefix | `api.medirx.` (e.g. `api.medirx.health`) |
| Middleware        | `api`, `module.enabled:MediRx`           |


---

## Configuration

### Global — `config/modules.php`

```php
'enabled' => /* from MODULES_ENABLED env */,
'path'    => base_path('modules'),
'namespace' => 'Modules',
```

### Per module — `modules/MediRx/Config/config.php`

```php
return [
    'name' => 'MediRx',
    'version' => '1.0.0',
];
```

**Access anywhere:**

```php
config('medirx.name');     // MediRx
config('medirx.version');  // 1.0.0
```

---

## Helper functions

Defined in `app/Core/Modules/helpers.php` (autoloaded via `composer.json`).

### `module_path(string $module, string $path = ''): string`

```php
module_path('MediRx');                    // .../modules/MediRx
module_path('MediRx', 'Routes/web.php'); // .../modules/MediRx/Routes/web.php
```

### `module_enabled(string $module): bool`

```php
if (module_enabled('MediRx')) {
    // module is in MODULES_ENABLED
}
```

---

## Security


| Feature          | How it works                                          |
| ---------------- | ----------------------------------------------------- |
| Opt-in loading   | Only modules in `MODULES_ENABLED` register providers  |
| Disabled = 404   | `EnsureModuleEnabled` middleware aborts if module off |
| Web CSRF         | Module web routes use Laravel `web` middleware group  |
| API throttling   | Module API routes use Laravel `api` middleware group  |
| Route isolation  | Each module has its own URL prefix                    |
| Config isolation | Each module config merged under its `alias` key only  |


**Disable a module:**

```env
MODULES_ENABLED=
# or remove MediRx from the list
```

Routes for that module will return **404**, not 403 (no information leak about existence).

---

## Adding code inside a module


| What          | Where                                 |
| ------------- | ------------------------------------- |
| Controllers   | `modules/{Name}/Http/Controllers/`    |
| Form requests | `modules/{Name}/Http/Requests/`       |
| Middleware    | `modules/{Name}/Http/Middleware/`     |
| Services      | `modules/{Name}/Services/`            |
| Models        | `modules/{Name}/Models/`              |
| Migrations    | `modules/{Name}/Database/Migrations/` |
| Seeders       | `modules/{Name}/Database/Seeders/`    |
| Views         | `modules/{Name}/Resources/views/`     |
| Lang files    | `modules/{Name}/Resources/lang/`      |


**Run migrations (module migrations are auto-loaded):**

```bash
php artisan migrate
```

---

## Manual module creation (without artisan)

If you prefer not to use `module:make`, copy `modules/MediRx/` and:

1. Rename folder and namespaces (`Modules\MediRx` → `Modules\YourModule`)
2. Update `module.json` (`name`, `alias`, `providers`)
3. Rename `MediRxServiceProvider` and controller
4. Add module name to `MODULES_ENABLED`
5. Run `composer dump-autoload`

---

## Composer autoload

In `composer.json`:

```json
"autoload": {
    "psr-4": {
        "Modules\\": "modules/"
    },
    "files": [
        "app/Core/Modules/helpers.php"
    ]
}
```

After adding new PHP classes under `modules/`:

```bash
composer dump-autoload
```

---

## Bootstrap registration

### `bootstrap/providers.php`

```php
return [
    App\Providers\ModulesBootstrapProvider::class,  // Loads modules first
    AppServiceProvider::class,
];
```

### `bootstrap/app.php`

```php
$middleware->alias([
    'module.enabled' => \App\Core\Modules\Http\Middleware\EnsureModuleEnabled::class,
]);
```

---

## Troubleshooting


| Problem                     | Solution                                                              |
| --------------------------- | --------------------------------------------------------------------- |
| Module not in `module:list` | Add valid `module.json` with `name` field                             |
| Module shows `disabled`     | Add module name to `MODULES_ENABLED` in `.env`                        |
| Class not found             | Run `composer dump-autoload`                                          |
| Routes 404                  | Check module is enabled; check route prefix (`/medirx` not `/MediRx`) |
| View not found              | Use `{alias}::view` (e.g. `medirx::index`)                            |
| Config returns null         | Use `config('{alias}.key')` — alias is kebab-case from `module.json`  |


**Clear caches after config changes:**

```bash
php artisan config:clear
php artisan route:clear
php artisan cache:clear
```

---

## Checklist — new module

- Run `php artisan module:make YourModule`
- Add `YourModule` to `MODULES_ENABLED` in `.env`
- Run `composer dump-autoload`
- Run `php artisan module:list` — status should be `enabled`
- Run `php artisan route:list --path=your-alias`
- Add controllers, services, migrations under `modules/YourModule/`
- Commit `modules/YourModule/` and `module.json` to git

---

## MediRx module (current)


| Property       | Value                |
| -------------- | -------------------- |
| Name           | `MediRx`             |
| Alias          | `medirx`             |
| Web URL        | `/medirx`            |
| API health     | `/api/medirx/health` |
| Config key     | `medirx`             |
| View namespace | `medirx::`           |


---

*Documentation for the custom MediRx module system — Laravel 13.*