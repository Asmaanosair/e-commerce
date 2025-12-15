<?php

declare(strict_types=1);

use App\Interfaces\Http\Controllers\Admin\AuthController;
use App\Interfaces\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    // Guest routes (not authenticated)
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login']);
    });

    // Authenticated admin routes
    Route::middleware(['auth:admin'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Products
        Route::resource('products', \App\Interfaces\Http\Controllers\Admin\ProductController::class);

        // Categories
        Route::resource('categories', \App\Interfaces\Http\Controllers\Admin\CategoryController::class);

        // Brands
        Route::resource('brands', \App\Interfaces\Http\Controllers\Admin\BrandController::class);

        // Orders
        Route::get('orders', [\App\Interfaces\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [\App\Interfaces\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
        Route::patch('orders/{order}/status', [\App\Interfaces\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    });
});
