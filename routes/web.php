<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MenuController::class, 'home'])->name('home');
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/{product:slug}', [MenuController::class, 'show'])->name('menu.show');

Route::prefix('admin-internal')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'show'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('pelanggan/{customer}/foto', [CustomerController::class, 'photo'])->name('customers.photo');
        Route::resource('pelanggan', CustomerController::class)->only(['index', 'create', 'store', 'show', 'edit', 'update'])->parameters(['pelanggan' => 'customer'])->names('customers');
        Route::resource('pembelian', OrderController::class)->only(['index', 'create', 'store', 'show'])->parameters(['pembelian' => 'order'])->names('orders');
        Route::middleware('owner')->group(function () {
            Route::get('/product/categories', [CategoryController::class, 'index'])->name('categories.index');
            Route::post('/product/categories', [CategoryController::class, 'store'])->name('categories.store');
            Route::resource('product', ProductController::class)->except('show')->names('products');
            Route::resource('staf', StaffController::class)->only(['index', 'create', 'store', 'edit', 'update'])->parameters(['staf' => 'staff'])->names('staff');
        });
    });
});
