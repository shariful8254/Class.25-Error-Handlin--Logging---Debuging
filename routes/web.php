<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CreateController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sharif', [CreateController::class, 'index']);
Route::get('/create', [CreateController::class, 'create']);
