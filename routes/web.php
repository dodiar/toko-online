<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Ecommerce;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Models\City;
use App\Models\District;
use App\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [Ecommerce\FrontController::class, 'index'])->name('front.index');
Route::get('/product', [Ecommerce\FrontController::class, 'index'])->name('front.product');
Route::get('/category/{category:slug}', [Ecommerce\FrontController::class, 'index'])->name('front.category');
Route::get('/product/ref/{customer}/{product}', [Ecommerce\FrontController::class, 'referral'])->name('front.afiliasi');
Route::get('/product/{product:slug}', [Ecommerce\FrontController::class, 'show'])->name('front.show_product');
Route::get('/cart', [Ecommerce\CartController::class, 'index'])->name('front.list_cart');
Route::post('/cart', [Ecommerce\CartController::class, 'store'])->name('front.cart');
Route::post('/cart/update', [Ecommerce\CartController::class, 'update'])->name('front.update_cart');

Route::prefix('api')->middleware('throttle:60,1')->group(function () {
    Route::get('/provinces', fn () => Province::orderBy('name')->get(['id', 'name']));
    Route::get('/cities', function (Request $request) {
        $data = $request->validate(['province_id' => 'required|integer|exists:provinces,id']);

        return City::where('province_id', $data['province_id'])->orderBy('name')->get(['id', 'name']);
    });
    Route::get('/districts', function (Request $request) {
        $data = $request->validate(['city_id' => 'required|integer|exists:cities,id']);

        return District::where('city_id', $data['city_id'])->orderBy('name')->get(['id', 'name']);
    });
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:authentication');
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/password/reset', [PasswordController::class, 'request'])->name('password.request');
Route::post('/password/email', [PasswordController::class, 'email'])->middleware('throttle:authentication')->name('password.email');
Route::get('/password/reset/{token}', [PasswordController::class, 'resetForm'])->name('password.reset');
Route::post('/password/reset', [PasswordController::class, 'reset'])->middleware('throttle:authentication')->name('password.update');

Route::prefix('member')->name('customer.')->group(function () {
    Route::get('/login', [Ecommerce\LoginController::class, 'loginForm'])->name('login');
    Route::post('/login', [Ecommerce\LoginController::class, 'login'])->middleware('throttle:authentication')->name('post_login');
    Route::get('/register', [Ecommerce\LoginController::class, 'registerForm'])->name('register');
    Route::post('/register', [Ecommerce\LoginController::class, 'register'])->middleware('throttle:authentication');
    Route::get('/verify/{customer}', [Ecommerce\LoginController::class, 'verify'])->middleware(['signed', 'throttle:10,1'])->name('verify');
    Route::get('/password/reset', [PasswordController::class, 'request'])->name('password.request');
    Route::post('/password/email', [PasswordController::class, 'email'])->middleware('throttle:authentication')->name('password.email');
    Route::get('/password/reset/{token}', [PasswordController::class, 'resetForm'])->name('password.reset');
    Route::post('/password/reset', [PasswordController::class, 'reset'])->middleware('throttle:authentication')->name('password.update');
    Route::middleware('customer')->group(function () {
        Route::get('/dashboard', [Ecommerce\LoginController::class, 'dashboard'])->name('dashboard');
        Route::post('/logout', [Ecommerce\LoginController::class, 'logout'])->name('logout');
        Route::get('/orders', [Ecommerce\OrderController::class, 'index'])->name('orders');
        Route::get('/orders/{invoice}', [Ecommerce\OrderController::class, 'show'])->name('view_order');
        Route::get('/orders/{invoice}/pdf', [Ecommerce\OrderController::class, 'pdf'])->name('order_pdf');
        Route::post('/orders/{invoice}/payment', [Ecommerce\OrderController::class, 'payment'])->name('savePayment');
        Route::post('/orders/{invoice}/accept', [Ecommerce\OrderController::class, 'accept'])->name('order_accept');
        Route::put('/orders/{invoice}/return', [Ecommerce\OrderController::class, 'returnOrder'])->name('return');
        Route::get('/setting', [Ecommerce\FrontController::class, 'settings'])->name('settingForm');
        Route::post('/setting', [Ecommerce\FrontController::class, 'updateProfile'])->name('setting');
        Route::get('/afiliasi', [Ecommerce\FrontController::class, 'commissions'])->name('affiliate');
    });
});

Route::middleware(['customer', 'throttle:30,1'])->group(function () {
    Route::get('/checkout', [Ecommerce\CartController::class, 'checkout'])->name('front.checkout');
    Route::post('/checkout', [Ecommerce\CartController::class, 'processCheckout'])->block(10, 10)->name('front.store_checkout');
    Route::get('/checkout/{invoice}', [Ecommerce\CartController::class, 'finish'])->name('front.finish_checkout');
});

Route::prefix('administrator')->middleware('auth:web')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::resource('category', CategoryController::class)->except(['create', 'show']);
    Route::get('/product/bulk', [ProductController::class, 'massUploadForm'])->name('product.bulk');
    Route::post('/product/bulk', [ProductController::class, 'massUpload'])->name('product.saveBulk');
    Route::post('/product/marketplace', [ProductController::class, 'marketplace'])->name('product.marketplace');
    Route::resource('product', ProductController::class)->except('show');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{invoice}', [OrderController::class, 'show'])->name('orders.view');
    Route::post('/orders/{invoice}/payment', [OrderController::class, 'approvePayment'])->name('orders.approve_payment');
    Route::post('/orders/{invoice}/shipping', [OrderController::class, 'shipping'])->name('orders.shipping');
    Route::post('/orders/{invoice}/return', [OrderController::class, 'approveReturn'])->name('orders.approve_return');
    Route::get('/orders/{invoice}/attachment/{type}', [OrderController::class, 'attachment'])->name('orders.attachment');
    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
    Route::get('/reports/{type}', [HomeController::class, 'report'])->name('report.index');
});
