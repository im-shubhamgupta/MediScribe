<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});




Route::get('/test', function () {
    die("helo world");
    return view('Hello buddy');
});

Route::get('/dashboard', function () {
    return view('medirx.dashboard');
});