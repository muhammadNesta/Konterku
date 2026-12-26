<?php

use App\\Http\\Controllers\\AuthController;
use App\\Http\\Controllers\\CatalogController;
use App\\Http\\Controllers\\DashboardController;
use App\\Http\\Controllers\\ProductController;
use App\\Http\\Controllers\\RestockController;
use App\\Http\\Controllers\\SaleController;
use Illuminate\\Support\\Facades\\Route;

Route::get('/', [CatalogController::class, 'index'])->name('catalog');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('products', ProductController::class)->except(['show']);
    Route::get('/products/{product}/restock', [RestockController::class, 'create'])->name('products.restock.create');
    Route::post('/products/{product}/restock', [RestockController::class, 'store'])->name('products.restock.store');
    Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
    Route::get('/sales/create', [SaleController::class, 'create'])->name('sales.create');
    Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');
});
