<?php

use App\Http\Controllers\AdminArticleController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminBannerController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminCustomerController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminPaymentController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminTestimonialController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\CustomerFeedbackController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\CustomerPaymentController;
use App\Http\Controllers\CustomerPortalController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\PaymentCallbackController;
use App\Http\Controllers\StoreController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/', [StoreController::class, 'index'])->name('home');
Route::get('/', [PagesController::class, 'index'])->name('index');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('articles.show');

Route::middleware('guest')->group(function () {
    Route::post('/login', [CustomerAuthController::class, 'login'])->name('customer.login');
    Route::get('auth', [CustomerAuthController::class, 'redirectToProvider'])->name('auth');
    Route::get('auth/google', [CustomerAuthController::class, 'handleProviderCallback'])->name('auth.google');
    Route::post('/register', [CustomerAuthController::class, 'register'])->name('customer.register');

    // Route::post('/forgot-password', function (Request $request) {
    //     $request->validate(['email' => 'required|email']);

    //     $status = Password::sendResetLink(
    //         $request->only('email')
    //     );

    //     return $status === Password::ResetLinkSent
    //         ? back()->with(['status' => __($status)])
    //         : back()->withErrors(['email' => __($status)]);
    // })->middleware('guest')->name('password.email');

});

Route::middleware('auth:customer')->name('customer.')->group(function () {
    // Route::get('index', PagesController::class)->name('index');
    Route::get('/checkout', [CustomerOrderController::class, 'checkout'])->name('checkout');
    // Route::post('/checkout/orders', [CustomerOrderController::class, 'store'])->name('orders.store');
    Route::get('/akun/profil', [CustomerPortalController::class, 'profile'])->name('profile');
    Route::put('/akun/profil', [CustomerPortalController::class, 'updateProfile'])->name('profile.update');
    // Route::get('/akun/pesanan', [CustomerPortalController::class, 'orders'])->name('orders.index');
    // Route::get('/akun/pesanan/{order}', [CustomerPortalController::class, 'showOrder'])->name('orders.show');
    Route::post('/akun/testimoni', [CustomerFeedbackController::class, 'store'])->name('testimonials.store');
    Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');
    // Put customer-only pages/actions here, e.g. checkout or order history


    Route::get('/shipping/destinations', [CustomerOrderController::class, 'searchDestination'])
        ->middleware('throttle:30,1')->name('shipping.destinations');
    Route::post('/shipping/options', [CustomerOrderController::class, 'shippingOptions'])
        ->middleware('throttle:20,1')->name('shipping.options');

    Route::get('/orders', [CustomerOrderController::class, 'index'])->name('orders.index');
    Route::post('/orders', [CustomerOrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [CustomerOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/cancel', [CustomerOrderController::class, 'cancel'])->name('orders.cancel');

    // di dalam grup customer yang sudah ada:
    Route::post('orders/{order}/payments', [CustomerPaymentController::class, 'store'])->name('orders.payments.store');
    Route::post('orders/{order}/payments/{payment}/refresh', [CustomerPaymentController::class, 'refresh'])
        ->middleware('throttle:10,1')->name('orders.payments.refresh');

    // Route::post('/orders/{order}/payments', [CustomerPaymentController::class, 'store'])->name('orders.payments.store');
    // Route::post('/orders/{order}/payments/{payment}/refresh', [CustomerPaymentController::class, 'refresh'])
    //     ->middleware('throttle:10,1')->name('orders.payments.refresh');


});

Route::prefix('admin')->
    name('admin.')->
    group(function (){
        Route::middleware('guest:admin')->group(function () {
            Route::get('/login', [
                AdminAuthController::class,
                'showLoginForm'
            ])->name('login');

            Route::post('/login', [
                AdminAuthController::class,
                'login'
            ])
                ->middleware('throttle:5,1')
                ->name('login.submit');
        });

        Route::middleware('auth:admin')->group(function () {

            Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

            // ORDERS
            Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
            Route::put('/orders/{order}', [AdminOrderController::class, 'update'])->name('orders.update');

            // PAYMENTS / TRANSACTION
            Route::get('/payments', [AdminController::class, 'payments'])->name('payments.index');
            Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
            Route::post('/payments/{payment}/sync', [AdminPaymentController::class, 'sync'])
                ->middleware('throttle:20,1')->name('payments.sync');

            // CATEGORIES
            Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
            Route::get('/categories/create', [AdminCategoryController::class, 'create'])->name('categories.create');
            Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
            Route::get('/categories/{category}/edit', [AdminCategoryController::class, 'edit'])->name('categories.edit');
            Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
            Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

            // PRODUCTS
            Route::get('/products', [AdminController::class, 'products'])->name('products.index');
            Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
            Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
            Route::get('/products/{product}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
            Route::put('/products/{product}', [AdminProductController::class, 'update'])->name('products.update');
            Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');

            // PAGES / ARTICLES
            Route::get('/pages', [AdminController::class, 'pages'])->name('pages.index');
            Route::resource('/articles', AdminArticleController::class)->except(['show'])->names('articles');
            Route::resource('/banners', AdminBannerController::class)->except(['show'])->names('banners');

            // CUSTOMERS
            Route::get('/customers', [AdminCustomerController::class, 'index'])->name('customers.index');
            Route::get('/customers/{customer}', [AdminCustomerController::class, 'show'])->name('customers.show');

            // TESTIMONIAL
            Route::get('/testimonials', [AdminTestimonialController::class, 'index'])->name('testimonials.index');
            Route::put('/testimonials/{testimonial}', [AdminTestimonialController::class, 'update'])->name('testimonials.update');
            Route::delete('/testimonials/{testimonial}', [AdminTestimonialController::class, 'destroy'])->name('testimonials.destroy');

            Route::get('/audit-logs', [AdminController::class, 'auditLogs'])->name('audit-logs.index');
            Route::get('/admins', [AdminController::class, 'admins'])->name('admins.index');
            Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
            Route::get('/password', [AdminController::class, 'password'])->name('password');
            Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        });

    });

// Route::middleware('auth')->get('index', PagesController::class)->name('index');

Route::post('/payment/callback', PaymentCallbackController::class)
    ->middleware('throttle:300,1')->name('payment.callback');
