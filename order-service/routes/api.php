<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SoapController;
use Illuminate\Support\Facades\Route;



// Laundry services (Arwa)
Route::middleware(['auth:api', 'role:admin,staff,customer'])->group(function () {
    Route::apiResource('services', ServiceController::class)->only(['index', 'show']);
});

Route::middleware(['auth:api', 'role:admin'])->group(function () {
    Route::apiResource('services', ServiceController::class)->except(['index', 'show']);
    Route::patch('/services/{id}/activate', [ServiceController::class, 'activate']);
});

// SOAP web service (Arwa): getServices, getServicePrice
Route::post('/soap', [SoapController::class, 'handle']);

// ===== Orders (Mariah) - الأدوار المحمية =====
Route::middleware(['auth:api', 'role:customer'])->group(function () {
    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{id}', [OrderController::class, 'show'])->whereNumber('id');
    Route::put('/orders/{id}', [OrderController::class, 'update'])->whereNumber('id');
    Route::patch('/orders/{id}/cancel', [OrderController::class, 'cancel'])->whereNumber('id');
});

Route::middleware(['auth:api', 'role:admin,staff'])->group(function () {
    Route::get('/orders/all', [OrderController::class, 'all']);
    Route::get('/orders/stats', [OrderController::class, 'stats']);
    Route::patch('/orders/{id}/status', [OrderController::class, 'updateStatus'])->whereNumber('id');
});