<?php

use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

// Route::get('/', [StoreController::class, 'index'])->name('home');
Route::get('/', [PagesController::class, 'index'])->name('index');

Route::middleware('guest:customer')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->name('customer.login');
    Route::get('auth', [AuthController::class, 'redirectToProvider'])->name('auth');
    Route::get('auth/google', [AuthController::class, 'handleProviderCallback'])->name('auth.google');
    Route::post('/register', [AuthController::class, 'register'])->name('customer.register');
});

Route::middleware('auth:customer')->group(function () {
    // Route::get('index', PagesController::class)->name('index');
    Route::post('/checkout/orders', [CustomerOrderController::class, 'store'])->name('customer.orders.store');
    Route::post('/logout', [AuthController::class, 'logout'])->name('customer.logout');
    // Put customer-only pages/actions here, e.g. checkout or order history
});

// Route::middleware('auth')->get('index', PagesController::class)->name('index');
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders.index');
    Route::get('/payments', [AdminController::class, 'payments'])->name('payments.index');
    Route::get('/products', [AdminController::class, 'products'])->name('products.index');
    Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
    Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [AdminProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');
    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [AdminCategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [AdminCategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');
    Route::get('/pages', [AdminController::class, 'pages'])->name('pages.index');
    Route::get('/audit-logs', [AdminController::class, 'auditLogs'])->name('audit-logs.index');
    Route::get('/admins', [AdminController::class, 'admins'])->name('admins.index');
    Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
    Route::get('/password', [AdminController::class, 'password'])->name('password');
});
