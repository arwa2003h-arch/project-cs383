<?php

use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SoapController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

//  Laundry services (Arwa) 

// Log in and view services (admin, staff and customer)
Route::middleware(['auth:api', 'role:admin,staff,customer'])->group(function () {
    Route::apiResource('services', ServiceController::class)->only(['index', 'show']);
});

// Admin only (the role comes from the JWT token)
Route::middleware(['auth:api', 'role:admin'])->group(function () {
    Route::apiResource('services', ServiceController::class)->except(['index', 'show']);
    Route::patch('/services/{id}/activate', [ServiceController::class, 'activate']);
});

// SOAP web service (Arwa): getServices, getServicePrice
Route::post('/soap', [SoapController::class, 'handle']);

// ===== Orders (Mariah) =====
Route::get('/orders', [OrderController::class, 'index']);
Route::post('/orders', [OrderController::class, 'store']);
