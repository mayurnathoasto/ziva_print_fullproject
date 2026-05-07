<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AdminAuthController;
use App\Http\Controllers\Api\AdminDashboardController;
use App\Http\Controllers\Api\AdminOrderController;
use App\Http\Controllers\Api\AdminProductController;
use App\Http\Controllers\Api\AdminZoneController;
use App\Http\Controllers\Api\VendorAuthController;
use App\Http\Controllers\Api\VendorMachineController;
use App\Http\Controllers\Api\VendorOrderController;
use App\Http\Controllers\Api\GeoController;
use App\Http\Controllers\Api\PricingController;

Route::get('/geo/zones', [GeoController::class, 'zones']);
Route::get('/geo/cities', [GeoController::class, 'cities']);

// ── Public Pricing Engine API ─────────────────────────────────────────────
Route::post('/calculate-price', [PricingController::class, 'calculate'])->name('api.pricing.calculate');
Route::get('/price-table',      [PricingController::class, 'priceTable'])->name('api.pricing.table');

Route::prefix('admin')->group(function () {
    Route::post('/login', [AdminAuthController::class, 'login']);

    Route::middleware(['auth:sanctum', 'admin.api'])->group(function () {
        Route::get('/me', [AdminAuthController::class, 'me']);
        Route::post('/logout', [AdminAuthController::class, 'logout']);
        Route::get('/dashboard', [AdminDashboardController::class, 'index']);

        Route::get('/orders', [AdminOrderController::class, 'index']);
        Route::get('/orders/{order}', [AdminOrderController::class, 'show']);

        Route::get('/products', [AdminProductController::class, 'index']);
        Route::post('/products', [AdminProductController::class, 'store']);
        Route::put('/products/{product}', [AdminProductController::class, 'update']);
        Route::delete('/products/{product}', [AdminProductController::class, 'destroy']);
        Route::post('/products/{product}/toggle-status', [AdminProductController::class, 'toggleStatus']);

        Route::get('/zones', [AdminZoneController::class, 'index']);
        Route::post('/zones', [AdminZoneController::class, 'store']);
        Route::put('/zones/{zone}', [AdminZoneController::class, 'update']);
        Route::delete('/zones/{zone}', [AdminZoneController::class, 'destroy']);
    });
});

Route::prefix('vendor')->group(function () {
    Route::post('/login', [VendorAuthController::class, 'login']);

    Route::middleware(['auth:sanctum', 'vendor.api'])->group(function () {
        Route::get('/me', [VendorAuthController::class, 'me']);
        Route::post('/logout', [VendorAuthController::class, 'logout']);

        Route::get('/profile', [VendorAuthController::class, 'profile']);
        Route::put('/profile', [VendorAuthController::class, 'updateProfile']);
        Route::post('/toggle-online', [VendorAuthController::class, 'toggleOnline']);

        Route::get('/machines', [VendorMachineController::class, 'index']);
        Route::post('/machines', [VendorMachineController::class, 'store']);
        Route::put('/machines/{machine}', [VendorMachineController::class, 'update']);
        Route::delete('/machines/{machine}', [VendorMachineController::class, 'destroy']);
        Route::post('/machines/{machine}/toggle-status', [VendorMachineController::class, 'toggleStatus']);

        Route::get('/orders', [VendorOrderController::class, 'index']);
        Route::get('/orders/{order}', [VendorOrderController::class, 'show']);
        Route::post('/orders/{order}/accept', [VendorOrderController::class, 'accept']);
        Route::post('/orders/{order}/reject', [VendorOrderController::class, 'reject']);
        Route::post('/orders/{order}/mark-processing', [VendorOrderController::class, 'markProcessing']);
        Route::post('/orders/{order}/mark-dispatched', [VendorOrderController::class, 'markDispatched']);
    });
});
