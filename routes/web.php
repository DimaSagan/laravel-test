<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MockController;
use App\Http\Controllers\HomeController;


Route::get('/', [HomeController::class, 'index']);
Route::get('/mock', [MockController::class, 'index']);
