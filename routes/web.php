<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PagesController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StoreController;

// Route::get('/', [StoreController::class, 'index'])->name('home');
Route::get('/', [PagesController::class, 'index'])->name('index');


Route::middleware('guest:customer')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->name('customer.login');
    Route::get('auth', [AuthController::class, 'redirectToProvider'])->name('auth');
    Route::get('auth/google', [AuthController::class,'handleProviderCallback'])->name('auth.google');
    Route::post('/register', [AuthController::class, 'register'])->name('customer.register');
});

Route::middleware('auth:customer')->group(function () {
    // Route::get('index', PagesController::class)->name('index');
    Route::post('/logout', [AuthController::class, 'logout'])->name('customer.logout');
    // Put customer-only pages/actions here, e.g. checkout or order history
});

// Route::middleware('guest:admin')->group(function () {
//     Route::get('/admin/login', [AdminLoginController::class, 'loginForm'])->name('admin.login');
//     Route::post('/admin/login', [AdminLoginController::class, 'login'])->name('admin.login-admin');
// });


// Route::middleware('auth')->get('index', PagesController::class)->name('index');
// Route::middleware('auth:admin')->get('/admin/dashboard', AdminDashboardController::class)->name('admin.dashboard');
