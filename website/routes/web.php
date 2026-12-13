<?php

use App\Http\Controllers\AuthPageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationPageController;
use App\Http\Controllers\OrderPageController;
use App\Http\Controllers\ServicePageController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminUserController;
use App\Http\Middleware\AdminOnly;

Route::get('/', function () {
    return redirect('/services');
});

Route::get('/lang/{locale}', function ($locale) {
    abort_unless(in_array($locale, ['en', 'ar']), 400);
    session(['locale' => $locale]);
    App::setLocale($locale);
    return back();
});

// ===== Arwa: services + notifications pages =====
// TODO: protect admin pages with the login (role) when it is ready

Route::get('/services', [ServicePageController::class, 'index']);

Route::get('/admin/services', [ServicePageController::class, 'adminIndex']);
Route::post('/admin/services', [ServicePageController::class, 'store'])->name('admin.services.store');
Route::put('/admin/services/{id}', [ServicePageController::class, 'update'])->name('admin.services.update');
Route::delete('/admin/services/{id}', [ServicePageController::class, 'deactivate'])->name('admin.services.deactivate');
Route::patch('/admin/services/{id}/activate', [ServicePageController::class, 'activate'])->name('admin.services.activate');

Route::get('/notifications', [NotificationPageController::class, 'index']);
Route::patch('/notifications/{id}/read', [NotificationPageController::class, 'markAsRead'])->name('notifications.read');

// Login/out - reg (Norah)
Route::get('/login', [AuthPageController::class, 'showLogin']);
Route::post('/login', [AuthPageController::class, 'login']);
Route::get('/register', [AuthPageController::class, 'showRegister']);
Route::post('/register', [AuthPageController::class, 'register']);
Route::post('/logout', [AuthPageController::class, 'logout']);

// ===== Layan: dashboard (admin only) =====
Route::middleware(['admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
});

Route::get('/orders', [OrderPageController::class, 'index']);
Route::get('/my-orders', [OrderPageController::class, 'index']);
Route::get('/orders/create', [OrderPageController::class, 'create']);
Route::post('/orders', [OrderPageController::class, 'store']);
Route::get('/orders', [OrderPageController::class, 'index']);
Route::get('/my-orders', [OrderPageController::class, 'index']);
Route::get('/orders/create', [OrderPageController::class, 'create']);
Route::post('/orders', [OrderPageController::class, 'store']);
Route::get('/orders/{id}/edit', [OrderPageController::class, 'edit']);
Route::put('/orders/{id}', [OrderPageController::class, 'update']);
Route::patch('/orders/{id}/cancel', [OrderPageController::class, 'cancel']);
Route::patch('/orders/{id}/status', [OrderPageController::class, 'updateStatus']);

// ===== Admin: manage users (Norah) =====
Route::middleware(AdminOnly::class)->prefix('admin/users')->group(function () {
    Route::get('/', [AdminUserController::class, 'index']);
    Route::post('/', [AdminUserController::class, 'store']);
    Route::get('/{id}/edit', [AdminUserController::class, 'edit'])->whereNumber('id');
    Route::put('/{id}', [AdminUserController::class, 'update'])->whereNumber('id');
    Route::post('/{id}/deactivate', [AdminUserController::class, 'deactivate'])->whereNumber('id');
    Route::post('/{id}/activate', [AdminUserController::class, 'activate'])->whereNumber('id');
});