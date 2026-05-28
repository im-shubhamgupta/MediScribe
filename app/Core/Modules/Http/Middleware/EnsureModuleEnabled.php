<?php

namespace App\Core\Modules\Http\Middleware;

use App\Core\Modules\ModuleManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureModuleEnabled
{
    public function __construct(
        protected ModuleManager $modules,
    ) {}

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next, string $module): Response
    {
        $instance = $this->modules->find($module);

        if ($instance === null || ! $instance->isEnabled()) {
            abort(404);
        }

        return $next($request);
    }
}
