<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Enabled Modules
    |--------------------------------------------------------------------------
    |
    | Comma-separated list in MODULES_ENABLED env, or define here.
    | Disabled modules are not booted and their routes return 404.
    |
    */

    'enabled' => array_values(array_filter(array_map(
        trim(...),
        explode(',', (string) env('MODULES_ENABLED', 'MediRx'))
    ))),

    /*
    |--------------------------------------------------------------------------
    | Modules Root Path
    |--------------------------------------------------------------------------
    */

    'path' => base_path('modules'),

    /*
    |--------------------------------------------------------------------------
    | Module Namespace
    |--------------------------------------------------------------------------
    */

    'namespace' => 'Modules',

];
