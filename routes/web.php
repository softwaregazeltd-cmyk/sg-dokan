<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\AdminDashboardController;
use App\Http\Controllers\Web\OwnerDashboardController;
use App\Http\Controllers\Web\OwnerPosController;
use App\Http\Controllers\Web\OwnerProductController;
use App\Http\Controllers\Web\OwnerSettingsController;
use App\Http\Controllers\Web\OwnerCategoryController;




// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Web login form
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    // Shop owner dashboard
    Route::get('/owner/dashboard', [OwnerDashboardController::class, 'index'])
        ->name('owner.dashboard');

    // Super admin dashboard
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    // Shop owner POS
    Route::get('/owner/pos', [OwnerPosController::class, 'index'])->name('owner.pos');
    Route::post('/owner/pos/order', [OwnerPosController::class, 'store'])->name('owner.pos.order');

    // Owner products management
    Route::get('/owner/products', [OwnerProductController::class, 'index'])->name('owner.products.index');
    Route::post('/owner/products', [OwnerProductController::class, 'store'])->name('owner.products.store');
    Route::get('/owner/products/{product}/edit', [OwnerProductController::class, 'edit'])->name('owner.products.edit');
    Route::put('/owner/products/{product}', [OwnerProductController::class, 'update'])->name('owner.products.update');
    Route::delete('/owner/products/{product}', [OwnerProductController::class, 'destroy'])->name('owner.products.destroy');
    

    // Owner settings: shop details
    Route::get('/owner/settings/shop', [OwnerSettingsController::class, 'editShop'])->name('owner.settings.shop');
    Route::post('/owner/settings/shop', [OwnerSettingsController::class, 'updateShop'])->name('owner.settings.shop.update');

    // Owner categories management
    Route::get('/owner/settings/categories', [OwnerCategoryController::class, 'index'])->name('owner.categories.index');
    Route::post('/owner/settings/categories', [OwnerCategoryController::class, 'store'])->name('owner.categories.store');
    Route::get('/owner/settings/categories/{category}/edit', [OwnerCategoryController::class, 'edit'])->name('owner.categories.edit');
    Route::put('/owner/settings/categories/{category}', [OwnerCategoryController::class, 'update'])->name('owner.categories.update');
    Route::delete('/owner/settings/categories/{category}', [OwnerCategoryController::class, 'destroy'])->name('owner.categories.destroy');
    
    

});
