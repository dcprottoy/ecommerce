<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\Admin\PixelController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\OrgSetupController;
use App\Http\Controllers\Admin\LandingPageBuilderController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ProductTypeController;
use App\Http\Controllers\Admin\ProductCategoryController;
use App\Http\Controllers\Admin\ProductSubCategoryController;
use App\Http\Controllers\Admin\ProductColorController;
use App\Http\Controllers\Admin\SizeController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Website\LandingPageController;
use App\Http\Controllers\Website\WebsiteController;

/*
|--------------------------------------------------------------------------
| Website / Frontend Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [WebsiteController::class, 'index'])->name('home');
Route::get('/website', [WebsiteController::class, 'index'])->name('website.index');
Route::get('/ecommerce', [WebsiteController::class, 'index'])->name('website.ecommerce');
Route::get('/shop', [WebsiteController::class, 'index'])->name('website.shop');

/*
|--------------------------------------------------------------------------
| Website Landing Page Routes
|--------------------------------------------------------------------------
*/
Route::get('/landingpage', [LandingPageController::class, 'index'])->name('landingpage.jeans');
Route::get('/landingpage/{slug}', [LandingPageController::class, 'show'])->name('landingpage.show');
Route::post('/landingpage/order', [LandingPageController::class, 'storeOrder'])->name('landingpage.order');

/*
|--------------------------------------------------------------------------
| Admin Authentication Routes (Login & Registration)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('admin.register');
    Route::post('/register', [AuthController::class, 'register'])->name('admin.register.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');
});

// Global auth aliases for Laravel defaults
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

/*
|--------------------------------------------------------------------------
| Protected Admin Panel Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard.alias');
    Route::get('/orders', [OrderController::class, 'index'])->name('admin.orders');
    Route::get('/products', [ProductController::class, 'index'])->name('admin.products');
    Route::get('/inventory', [InventoryController::class, 'index'])->name('admin.inventory');
    Route::get('/customers', [CustomerController::class, 'index'])->name('admin.customers');
    Route::get('/offers', [OfferController::class, 'index'])->name('admin.offers');
    Route::get('/pixel', [PixelController::class, 'index'])->name('admin.pixel');
    Route::get('/reports', [ReportController::class, 'index'])->name('admin.reports');
    Route::get('/settings', [SettingController::class, 'index'])->name('admin.settings');
    // Product Settings CRUD (Type, Category, Sub Category, Color, Size)
    Route::resource('/product-types', ProductTypeController::class)->names('admin.product-types');
    Route::resource('/product-categories', ProductCategoryController::class)->names('admin.product-categories');
    Route::resource('/product-sub-categories', ProductSubCategoryController::class)->names('admin.product-sub-categories');
    Route::get('/api/product-categories-by-type/{type_id}', [ProductSubCategoryController::class, 'getCategoriesByType'])->name('admin.api.categories-by-type');
    Route::resource('/product-colors', ProductColorController::class)->names('admin.product-colors');
    Route::resource('/sizes', SizeController::class)->names('admin.sizes');
    Route::resource('/banners', BannerController::class)->names('admin.banners');
    Route::post('/banners/{id}/toggle-status', [BannerController::class, 'toggleStatus'])->name('admin.banners.toggle-status');

    Route::resource('/orgsetup', OrgSetupController::class)
        ->except(['destroy'])
        ->names([
            'index'   => 'admin.orgsetup',
            'create'  => 'admin.orgsetup.create',
            'store'   => 'admin.orgsetup.store',
            'show'    => 'admin.orgsetup.show',
            'edit'    => 'admin.orgsetup.edit',
            'update'  => 'admin.orgsetup.update',
        ]);

    // Admin Landing Page Management (Unlimited Simultaneous Landing Pages)
    Route::get('/landingpage', [LandingPageBuilderController::class, 'index'])->name('admin.landingpage.index');
    Route::get('/landingpage/create', [LandingPageBuilderController::class, 'create'])->name('admin.landingpage.create');
    Route::post('/landingpage', [LandingPageBuilderController::class, 'store'])->name('admin.landingpage.store');
    Route::post('/landingpage/{id}/toggle', [LandingPageBuilderController::class, 'toggleStatus'])->name('admin.landingpage.toggle');
    Route::post('/landingpage/{id}/duplicate', [LandingPageBuilderController::class, 'duplicate'])->name('admin.landingpage.duplicate');
    Route::delete('/landingpage/{id}', [LandingPageBuilderController::class, 'destroy'])->name('admin.landingpage.destroy');
});

// Legacy non-prefixed admin routes for backward compatibility
Route::middleware('auth')->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('admin.orders.legacy');
    Route::get('/products', [ProductController::class, 'index'])->name('admin.products.legacy');
    Route::get('/inventory', [InventoryController::class, 'index'])->name('admin.inventory.legacy');
    Route::get('/customers', [CustomerController::class, 'index'])->name('admin.customers.legacy');
    Route::get('/offers', [OfferController::class, 'index'])->name('admin.offers.legacy');
    Route::get('/pixel', [PixelController::class, 'index'])->name('admin.pixel.legacy');
    Route::get('/reports', [ReportController::class, 'index'])->name('admin.reports.legacy');
    Route::get('/settings', [SettingController::class, 'index'])->name('admin.settings.legacy');
});
