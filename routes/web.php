<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\MenuController as SiteMenuController;
use App\Http\Controllers\Site\NewsController as SiteNewsController;



// Admin authentication and Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
Route::prefix('news')->name('news.')->group(function () {
    Route::get('/', [SiteNewsController::class, 'index'])->name('index');
    Route::get('/{slug}', [SiteNewsController::class, 'show'])->name('show');
});
Route::get('/menu/{slug}', [SiteMenuController::class, 'show'])->name('menu.show');




// this is for admin dashboard routes
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('menus', AdminMenuController::class);
    Route::post('menus/reorder', [AdminMenuController::class, 'reorder'])->name('menus.reorder');

    Route::resource('news', AdminNewsController::class);
    Route::delete('news/{news}/images/{image}', [AdminNewsController::class, 'deleteImage'])->name('news.delete-image');
    Route::post('news/{news}/images/{image}/preview', [AdminNewsController::class, 'setPreviewImage'])->name('news.set-preview');
    Route::post('news/{news}/images/reorder', [AdminNewsController::class, 'reorderImages'])->name('news.reorder-images');
});
