<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerController;

// Public routes
Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware(['auth','role:admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Products routes
    Route::resource('products', ProductController::class);

    // Customers routes
    Route::resource('customers', CustomerController::class);

    // Orders routes (admin)
    Route::resource('orders', OrderController::class);
});

// Buyer routes
Route::middleware(['auth','role:buyer'])->group(function () {
    Route::get('/buyer/dashboard', [\App\Http\Controllers\Buyer\BuyerDashboardController::class, 'index'])
        ->name('buyer.dashboard');
});


