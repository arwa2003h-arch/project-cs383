<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Dashboard summary (Layan)
Route::get('/dashboard', [DashboardController::class, 'index']);