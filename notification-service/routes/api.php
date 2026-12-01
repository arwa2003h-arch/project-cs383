<?php

use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

// Called by the Order service when staff or admin change an order status
Route::middleware(['auth:api', 'role:admin,staff'])->group(function () {
    Route::post('/notifications', [NotificationController::class, 'store']);
});

// Customer: her own notifications (her id comes from the token)
Route::middleware(['auth:api', 'role:customer'])->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
});
