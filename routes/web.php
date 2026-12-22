<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SellerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/faq', 'faq')->name('faq');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/saved', [ProductController::class, 'saved'])->name('saved');
Route::post('/saved/{product}', [ProductController::class, 'toggle'])->name('saved.toggle');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::view('/register', 'registration')->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:8,1');
    Route::view('/forgot-password', 'password')->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'email'])->middleware('throttle:4,1')->name('password.email');
    Route::view('/reset-password/{token}', 'password')->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'reset'])->middleware('throttle:6,1')->name('password.update');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::view('/account', 'profile')->name('profile');
    Route::put('/account', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/account/password', [ProfileController::class, 'password'])->middleware('throttle:6,1')->name('profile.password');
});

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
Route::put('/cart/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{product}', [CartController::class, 'destroy'])->name('cart.destroy');

Route::middleware(['auth', 'can:customer'])->group(function () {
    Route::get('/checkout', [OrderController::class, 'showCheckout'])->name('checkout');
    Route::post('/orders', [OrderController::class, 'processOrder'])->name('orders.store');
    Route::get('/orders/confirmation/{id}', [OrderController::class, 'confirmation'])->name('order.confirmation');
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('orders.my');
});

Route::middleware(['auth', 'can:seller'])->group(function () {
    Route::get('/seller', [SellerController::class, 'landing'])->name('seller.landing');
    Route::get('/seller/products/new', [SellerController::class, 'create'])->name('seller.create');
    Route::get('/seller/products/{product}', [SellerController::class, 'edit'])->name('seller.edit');
    Route::post('/products', [SellerController::class, 'store'])->name('products.store');
    Route::put('/products/{product}', [SellerController::class, 'update'])->name('products.update');
    Route::post('/products/{product}/visibility', [SellerController::class, 'visibility'])->name('products.visibility');
    Route::post('/products/{product}/bestseller', [SellerController::class, 'markBestseller'])->name('products.bestseller');
    Route::get('/seller/orders', [OrderController::class, 'sellerOrders'])->name('seller.orders');
    Route::put('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
});
