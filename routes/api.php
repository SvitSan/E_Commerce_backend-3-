<?php

use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BannerController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CouponController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\ShippingController;
use App\Http\Controllers\Api\SupportController;
use App\Http\Controllers\Api\WishlistController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/sanctum/csrf-cookie', function () {
    return response()->json(['message' => 'CSRF cookie set']);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Throttle auth endpoints to prevent brute force attacks
Route::middleware('throttle:10,1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Public APIs
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{id}', [CategoryController::class, 'show'])
    ->where('id', '[0-9]+');

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show'])
    ->where('id', '[0-9]+');
Route::get('/products/search/{query}', [ProductController::class, 'search'])
    ->where('query', '[a-zA-Z0-9 ]+');

Route::get('/products/{productId}/reviews', [ReviewController::class, 'index'])
    ->where('productId', '[0-9]+');

// Protected APIs (require auth:sanctum)
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    Route::put('/change-password', [AuthController::class, 'changePassword']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);
    Route::post('/profile/avatar', [AuthController::class, 'uploadAvatar']);
    Route::post('/verify-email', [AuthController::class, 'verifyEmail']);

    // Categories (admin)
    Route::middleware([EnsureAdmin::class])->group(function () {
        Route::post('/categories', [CategoryController::class, 'store']);
        Route::put('/categories/{id}', [CategoryController::class, 'update'])
            ->where('id', '[0-9]+');
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])
            ->where('id', '[0-9]+');

        // Products (admin)
        Route::get('/admin/products', [ProductController::class, 'adminIndex']);
        Route::post('/products', [ProductController::class, 'store']);
        Route::put('/products/{id}', [ProductController::class, 'update'])
            ->where('id', '[0-9]+');
        Route::delete('/products/{id}', [ProductController::class, 'destroy'])
            ->where('id', '[0-9]+');
    });

    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index']);
    Route::post('/wishlist', [WishlistController::class, 'store']);
    Route::delete('/wishlist/{id}', [WishlistController::class, 'destroy']);

    // Cart
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart', [CartController::class, 'store']);
    Route::put('/cart/{id}', [CartController::class, 'update']);
    Route::delete('/cart/{id}', [CartController::class, 'destroy']);

    // Coupons
    Route::post('/coupons/validate', [CouponController::class, 'validate']);

    // Addresses
    Route::get('/addresses', [AddressController::class, 'index']);
    Route::post('/addresses', [AddressController::class, 'store']);
    Route::put('/addresses/{id}', [AddressController::class, 'update']);
    Route::delete('/addresses/{id}', [AddressController::class, 'destroy']);

    // Orders
    Route::post('/checkout', [OrderController::class, 'checkout']);
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{id}', [OrderController::class, 'show'])
        ->where('id', '[0-9]+');
    Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel'])
        ->where('id', '[0-9]+');
    Route::post('/orders/{id}/return', [OrderController::class, 'requestReturn'])
        ->where('id', '[0-9]+');
    Route::post('/orders/{id}/refund', [OrderController::class, 'requestRefund'])
        ->where('id', '[0-9]+');

    // Payments
    Route::post('/payments/{orderId}', [OrderController::class, 'processPayment'])
        ->where('orderId', '[0-9]+');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::put('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::put('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy']);

    // Admin Order Management
    Route::middleware([EnsureAdmin::class])->group(function () {
        Route::get('/admin/orders', [OrderController::class, 'all']);
        Route::get('/admin/orders/{id}', [OrderController::class, 'showAdminOrder'])
            ->where('id', '[0-9]+');
        Route::put('/admin/orders/{id}/status', [OrderController::class, 'updateStatus'])
            ->where('id', '[0-9]+');
        Route::post('/admin/orders/{id}/approve-return', [OrderController::class, 'approveReturn'])
            ->where('id', '[0-9]+');
        Route::post('/admin/orders/{id}/reject-return', [OrderController::class, 'rejectReturn'])
            ->where('id', '[0-9]+');
        Route::post('/admin/orders/{id}/process-refund', [OrderController::class, 'processRefund'])
            ->where('id', '[0-9]+');
    });

    // Reviews
    Route::post('/products/{productId}/reviews', [ReviewController::class, 'store'])
        ->where('productId', '[0-9]+');
    Route::put('/reviews/{id}', [ReviewController::class, 'update']);
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy']);

    // Admin Review Management
    Route::middleware([EnsureAdmin::class])->group(function () {
        Route::put('/admin/reviews/{id}/approve', [ReviewController::class, 'approve']);
        Route::put('/admin/reviews/{id}/hide', [ReviewController::class, 'hide']);
    });

    // Support
    Route::get('/support/tickets', [SupportController::class, 'index']);
    Route::post('/support/tickets', [SupportController::class, 'store']);
    Route::get('/support/tickets/{id}', [SupportController::class, 'show'])
        ->where('id', '[0-9]+');
    Route::post('/support/tickets/{id}/reply', [SupportController::class, 'reply'])
        ->where('id', '[0-9]+');
    Route::post('/support/tickets/{id}/close', [SupportController::class, 'close'])
        ->where('id', '[0-9]+');

    // Admin - Brands, Banners, Shipping, Notifications
    Route::middleware([EnsureAdmin::class])->group(function () {
        // Brands
        Route::get('/admin/brands', [BrandController::class, 'index']);
        Route::post('/admin/brands', [BrandController::class, 'store']);
        Route::get('/admin/brands/{id}', [BrandController::class, 'show'])
            ->where('id', '[0-9]+');
        Route::put('/admin/brands/{id}', [BrandController::class, 'update'])
            ->where('id', '[0-9]+');
        Route::delete('/admin/brands/{id}', [BrandController::class, 'destroy'])
            ->where('id', '[0-9]+');

        // Banners
        Route::get('/admin/banners', [BannerController::class, 'index']);
        Route::post('/admin/banners', [BannerController::class, 'store']);
        Route::get('/admin/banners/{id}', [BannerController::class, 'show'])
            ->where('id', '[0-9]+');
        Route::put('/admin/banners/{id}', [BannerController::class, 'update'])
            ->where('id', '[0-9]+');
        Route::delete('/admin/banners/{id}', [BannerController::class, 'destroy'])
            ->where('id', '[0-9]+');

        // Shipping
        Route::get('/admin/shipping', [ShippingController::class, 'index']);
        Route::post('/admin/shipping', [ShippingController::class, 'store']);
        Route::get('/admin/shipping/{id}', [ShippingController::class, 'show'])
            ->where('id', '[0-9]+');
        Route::put('/admin/shipping/{id}', [ShippingController::class, 'update'])
            ->where('id', '[0-9]+');
        Route::delete('/admin/shipping/{id}', [ShippingController::class, 'destroy'])
            ->where('id', '[0-9]+');

        // Notifications
        Route::get('/admin/notifications', [NotificationController::class, 'adminIndex']);
        Route::post('/admin/notifications', [NotificationController::class, 'store']);
        Route::put('/admin/notifications/{id}', [NotificationController::class, 'update'])
            ->where('id', '[0-9]+');
        Route::delete('/admin/notifications/{id}', [NotificationController::class, 'adminDestroy'])
            ->where('id', '[0-9]+');
        Route::get('/users', [AuthController::class, 'getUsers']);
    });
});