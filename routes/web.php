<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/users', [UserController::class, 'index'])
        ->name('users.index');
    Route::get('/customers', [CustomerController::class, 'index'])
        ->name('customers.index');
    Route::get('/shop', [ShopController::class, 'index'])
        ->name('shop.index');
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');
    Route::get('/users/{id}', [UserController::class, 'show'])
        ->name('users.show')
        ->where('id', '[0-9]+');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])
        ->name('users.edit')
        ->where('id', '[0-9]+');
    Route::put('/users/{id}', [UserController::class, 'update'])
        ->name('users.update')
        ->where('id', '[0-9]+');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])
        ->name('users.destroy')
        ->where('id', '[0-9]+');
    Route::get('/users/{username}/{email}', [UserController::class, 'getUserNameEmail'])
        ->name('users.getUserNameEmail');

    // auth route
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // category route
    Route::get('/categories', [CategoryController::class, 'index'])
        ->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])
        ->name('categories.create');
    Route::post('/categories/store', [CategoryController::class, 'store'])
        ->name('categories.store');
    Route::get('/categories/{id}/show', [CategoryController::class, 'show'])
        ->name('categories.show')
        ->where('id', '[0-9]+');
    Route::get('/categories/{id}', [CategoryController::class, 'edit'])
        ->name('categories.edit');
    Route::put('/categories/{id}', [CategoryController::class, 'update'])
        ->name('categories.update');
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])
        ->name('categories.destroy');

    // product route
    Route::get('/products', [ProductController::class, 'index'])
        ->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])
        ->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])
        ->name('products.store');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])
        ->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])
        ->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])
        ->name('products.destroy');
    Route::get('/products/{id}', [ProductController::class, 'show'])
        ->name('products.show');

    // cart route
    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');
    Route::post('/cart/{productId}', [CartController::class, 'store'])
        ->name('cart.store');
    Route::put('/cart/{cartItemId}', [CartController::class, 'update'])
        ->name('cart.update');
    Route::delete('/cart/{cartItemId}', [CartController::class, 'destroy'])
        ->name('cart.destroy');

    // checkout route
    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    // order route
    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])
        ->name('orders.show');
    Route::put('/orders/{id}/status', [OrderController::class, 'updateStatus'])
        ->name('orders.updateStatus');
});

// auth route
Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])
    ->name('register');
Route::post('/register', [AuthController::class, 'register']);
