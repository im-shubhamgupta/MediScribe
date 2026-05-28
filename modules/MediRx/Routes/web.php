<?php

use Illuminate\Support\Facades\Route;
use Modules\MediRx\Http\Controllers\MediRxController;

Route::get('/', [MediRxController::class, 'index'])->name('index');
