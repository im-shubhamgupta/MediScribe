<?php

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Route;

Route::get('/health', function (): JsonResponse {
    return response()->json([
        'module' => config('medirx.name'),
        'version' => config('medirx.version'),
        'status' => 'ok',
    ]);
})->name('health');
