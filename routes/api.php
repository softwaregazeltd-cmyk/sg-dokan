<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ShopController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;



// Test route
Route::get('/test', function () {
    return response()->json(['message' => 'API is working']);
});

// Public route: login
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    // Auth-related
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Shops for current user
    Route::get('/shops', [ShopController::class, 'index']);

    // shop owner: get his own shop
    Route::get('/shop', [ShopController::class, 'myShop']);

    // admin: get all shops
    Route::get('/admin/shops', [ShopController::class, 'allShops']);

    // Products for current user
    Route::get('/products', [ProductController::class, 'index']);
    Route::post('/products', [ProductController::class, 'store']);

    // Orders (sales)
    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);

});
