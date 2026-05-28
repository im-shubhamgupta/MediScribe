<?php

namespace Modules\MediRx\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class MediRxController extends Controller
{
    public function index(): View
    {
        return view('medirx::index', [
            'module' => config('medirx.name'),
            'version' => config('medirx.version'),
        ]);
    }
}
