<?php

use App\Http\Controllers\AdminArticleController;
use App\Http\Controllers\AdminBannerController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminCustomerController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminTestimonialController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerFeedbackController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\CustomerPortalController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

// Route::get('/', [StoreController::class, 'index'])->name('home');
Route::get('/', [PagesController::class, 'index'])->name('index');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('articles.show');

Route::middleware('guest:customer')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->name('customer.login');
    Route::get('auth', [AuthController::class, 'redirectToProvider'])->name('auth');
    Route::get('auth/google', [AuthController::class, 'handleProviderCallback'])->name('auth.google');
    Route::post('/register', [AuthController::class, 'register'])->name('customer.register');
});

Route::middleware('auth:customer')->group(function () {
    // Route::get('index', PagesController::class)->name('index');
    Route::post('/checkout/orders', [CustomerOrderController::class, 'store'])->name('customer.orders.store');
    Route::get('/akun/profil', [CustomerPortalController::class, 'profile'])->name('customer.profile');
    Route::put('/akun/profil', [CustomerPortalController::class, 'updateProfile'])->name('customer.profile.update');
    Route::get('/akun/pesanan', [CustomerPortalController::class, 'orders'])->name('customer.orders.index');
    Route::get('/akun/pesanan/{order}', [CustomerPortalController::class, 'showOrder'])->name('customer.orders.show');
    Route::post('/akun/testimoni', [CustomerFeedbackController::class, 'store'])->name('customer.testimonials.store');
    Route::post('/logout', [AuthController::class, 'logout'])->name('customer.logout');
    // Put customer-only pages/actions here, e.g. checkout or order history
});

// Route::middleware('auth')->get('index', PagesController::class)->name('index');
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::put('/orders/{order}', [AdminOrderController::class, 'update'])->name('orders.update');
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
    Route::resource('/articles', AdminArticleController::class)->except(['show'])->names('articles');
    Route::resource('/banners', AdminBannerController::class)->except(['show'])->names('banners');
    Route::get('/customers', [AdminCustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{customer}', [AdminCustomerController::class, 'show'])->name('customers.show');
    Route::get('/testimonials', [AdminTestimonialController::class, 'index'])->name('testimonials.index');
    Route::put('/testimonials/{testimonial}', [AdminTestimonialController::class, 'update'])->name('testimonials.update');
    Route::delete('/testimonials/{testimonial}', [AdminTestimonialController::class, 'destroy'])->name('testimonials.destroy');
    Route::get('/audit-logs', [AdminController::class, 'auditLogs'])->name('audit-logs.index');
    Route::get('/admins', [AdminController::class, 'admins'])->name('admins.index');
    Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
    Route::get('/password', [AdminController::class, 'password'])->name('password');
});
