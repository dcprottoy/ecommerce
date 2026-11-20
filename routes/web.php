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
use App\Http\Controllers\Website\LandingPageController;

Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
Route::get('/orders', [OrderController::class, 'index'])->name('admin.orders');
Route::get('/products', [ProductController::class, 'index'])->name('admin.products');
Route::get('/inventory', [InventoryController::class, 'index'])->name('admin.inventory');
Route::get('/customers', [CustomerController::class, 'index'])->name('admin.customers');
Route::get('/offers', [OfferController::class, 'index'])->name('admin.offers');
Route::get('/pixel', [PixelController::class, 'index'])->name('admin.pixel');
Route::get('/reports', [ReportController::class, 'index'])->name('admin.reports');
Route::get('/settings', [SettingController::class, 'index'])->name('admin.settings');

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

Route::get('/landingpage', [LandingPageController::class, 'index'])->name('landingpage.jeans');
Route::get('/landingpage/{slug}', [LandingPageController::class, 'show'])->name('landingpage.show');
Route::post('/landingpage/order', [LandingPageController::class, 'storeOrder'])->name('landingpage.order');

// Admin Landing Page Management (Unlimited Simultaneous Landing Pages)
Route::get('/admin/landingpage', [LandingPageBuilderController::class, 'index'])->name('admin.landingpage.index');
Route::get('/admin/landingpage/create', [LandingPageBuilderController::class, 'create'])->name('admin.landingpage.create');
Route::post('/admin/landingpage', [LandingPageBuilderController::class, 'store'])->name('admin.landingpage.store');
Route::post('/admin/landingpage/{id}/toggle', [LandingPageBuilderController::class, 'toggleStatus'])->name('admin.landingpage.toggle');
Route::post('/admin/landingpage/{id}/duplicate', [LandingPageBuilderController::class, 'duplicate'])->name('admin.landingpage.duplicate');
Route::delete('/admin/landingpage/{id}', [LandingPageBuilderController::class, 'destroy'])->name('admin.landingpage.destroy');
