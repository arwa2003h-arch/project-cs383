<?php

use App\Http\Controllers\NotificationPageController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ServicePageController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;


Route::get('/', [PageController::class, 'home']);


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
