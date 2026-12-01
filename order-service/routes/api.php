<?php

use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

//  Laundry services (Arwa) 

// Everyone can read the services
Route::apiResource('services', ServiceController::class)->only(['index', 'show']);

// Admin only

Route::apiResource('services', ServiceController::class)->except(['index', 'show']);
Route::patch('/services/{id}/activate', [ServiceController::class, 'activate']);

// ===== Orders (Mariah) =====
Route::get('/orders', [OrderController::class, 'index']);
Route::post('/orders', [OrderController::class, 'store']);
