<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Auth;

// Redirect root to login
Route::get('/', function () {
    return redirect('/login');
});

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

// Dashboards
Route::get('/home', [AuthController::class, 'userHome'])->middleware('auth')->name('home');

// Admin route protected by admin middleware
Route::get('/admin', [AuthController::class, 'adminDashboard'])->middleware(['auth','admin'])->name('admin');

// Products routes (admin only)
Route::resource('products', ProductController::class)->middleware(['auth', 'admin']);

// Shop for users
Route::get('/shop', [ProductController::class, 'shop'])->middleware('auth')->name('shop');

// Sales routes
Route::middleware('auth')->group(function () {
    Route::post('/products/{product}/buy', [SaleController::class, 'store'])->name('sales.store');
    Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
});
