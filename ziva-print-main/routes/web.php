<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\OtpLoginController;
use App\Http\Controllers\Account\ProfileController;
use App\Http\Controllers\Account\AddressController;
use App\Http\Controllers\Account\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\DesignUploadController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\SpecialOrdersController;
use App\Http\Controllers\Admin\PricingSettingsController;


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');

Route::get('/categories', [App\Http\Controllers\CategoryController::class, 'index'])->name('categories.index');
Route::get('/category/{slug}', [App\Http\Controllers\CategoryController::class, 'show'])->name('category.show');

Route::view('/about-us', 'pages.about')->name('pages.about');
Route::view('/careers', 'pages.careers')->name('pages.careers');
Route::view('/support', 'pages.support')->name('pages.support');
Route::view('/shipping-policy', 'pages.shipping')->name('pages.shipping');
Route::view('/terms-and-conditions', 'pages.terms')->name('pages.terms');
Route::view('/privacy-policy', 'pages.privacy')->name('pages.privacy');
Route::view('/vendor-shipping', 'pages.vendor')->name('pages.vendor');

Route::post('/location/save', [LocationController::class, 'save'])->name('location.save');
Route::post('/location/clear', [LocationController::class, 'clear'])->name('location.clear');
Route::get('/location/current', [LocationController::class, 'current'])->name('location.current');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

Route::get('/login', [OtpLoginController::class, 'showLogin'])->name('login');

Route::post('/request-otp', [OtpLoginController::class, 'requestOtp'])->name('auth.request.otp');

Route::get('/verify-otp', [OtpLoginController::class, 'showVerify'])->name('auth.verify.form');

Route::post('/verify-otp', [OtpLoginController::class, 'verifyOtp'])->name('auth.verify.otp');

Route::post('/logout', [OtpLoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::post('/cart/add', [CartController::class, 'store'])->name('cart.store');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
});

Route::delete('/cart/item/{item}', [CartController::class, 'destroy'])
    ->name('cart.item.remove');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/place-order', [CheckoutController::class, 'placeOrder'])->name('checkout.placeOrder');
Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');

Route::get('/my-orders', [OrdersController::class, 'index'])->name('orders.index');
Route::get('/my-orders/{order}', [OrdersController::class, 'show'])->name('orders.show');
    


/*
|--------------------------------------------------------------------------
| Account Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile/complete', [ProfileController::class, 'showCompleteForm'])->name('profile.complete');

    Route::post('/profile/complete', [ProfileController::class, 'saveProfile'])->name('profile.complete.save');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Dashboard Sidebar Pages
    Route::get('/account/designs', [DashboardController::class, 'designs'])->name('account.designs');

    // Address Book — Full CRUD
    Route::get('/account/addresses', [AddressController::class, 'index'])->name('account.addresses');
    Route::post('/account/addresses', [AddressController::class, 'store'])->name('account.addresses.store');
    Route::put('/account/addresses/{address}', [AddressController::class, 'update'])->name('account.addresses.update');
    Route::delete('/account/addresses/{address}', [AddressController::class, 'destroy'])->name('account.addresses.destroy');
    Route::post('/account/addresses/{address}/set-default', [AddressController::class, 'setDefault'])->name('account.addresses.setDefault');

    // Account Settings
    Route::get('/account/settings', [ProfileController::class, 'showSettings'])->name('account.settings');
    Route::post('/account/settings', [ProfileController::class, 'updateSettings'])->name('account.settings.update');

});


Route::post('/cart/item/{item}/upload-design', [DesignUploadController::class, 'upload'])
    ->name('cart.upload.design');

Route::post('/cart/item/{item}/online-design', [DesignUploadController::class, 'uploadOnlineDesign'])
    ->name('cart.online.design');

Route::get('/cart/item/{item}/editor', [DesignUploadController::class, 'showEditor'])
    ->name('cart.editor');

/*
|--------------------------------------------------------------------------
| Special Order Routes — Bulk / Corporate / Customize
|--------------------------------------------------------------------------
*/

// ── Bulk Orders ──────────────────────────────────────────────────────────
Route::get('/bulk-orders', [SpecialOrdersController::class, 'bulkIndex'])
    ->name('bulk-orders.index');

Route::post('/bulk-orders/sample', [SpecialOrdersController::class, 'bulkSample'])
    ->name('bulk-orders.sample');

Route::post('/bulk-orders/quote', [SpecialOrdersController::class, 'bulkQuote'])
    ->name('bulk-orders.quote');

// ── Corporate Orders ─────────────────────────────────────────────────────
Route::get('/corporate-orders', [SpecialOrdersController::class, 'corporateIndex'])
    ->name('corporate.index');

Route::post('/corporate-orders/inquiry', [SpecialOrdersController::class, 'corporateInquiry'])
    ->name('corporate.inquiry');

Route::get('/corporate-orders/brochure', [SpecialOrdersController::class, 'corporateBrochure'])
    ->name('corporate.brochure');

// ── Customize Orders ─────────────────────────────────────────────────────
Route::get('/customize-orders', [SpecialOrdersController::class, 'customizeIndex'])
    ->name('customize.index');

/*
|--------------------------------------------------------------------------
| Admin Panel Routes (Web / Blade)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin.web'])
    ->group(function () {

        // ── Pricing Settings ───────────────────────────────────
        Route::get('/pricing-settings', [PricingSettingsController::class, 'index'])
            ->name('pricing-settings.index');

        Route::post('/pricing-settings', [PricingSettingsController::class, 'update'])
            ->name('pricing-settings.update');

        Route::post('/pricing-settings/reset', [PricingSettingsController::class, 'reset'])
            ->name('pricing-settings.reset');
    });

