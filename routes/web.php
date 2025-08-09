<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductInController;
use App\Http\Controllers\ProductOutController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('dashboard')->middleware('admin')->group(function () {
        Route::get('/products', [ProductController::class, 'index'])->name('admin.products.index');
        Route::get('/products/create', [ProductController::class, 'create'])->name('admin.products.create');
        Route::get('/products/{product:id_product}/edit', [ProductController::class, 'edit'])->name('admin.products.edit');
        Route::put('/products/{product:id_product}', [ProductController::class, 'update'])->name('admin.products.update');
        Route::post('/products', [ProductController::class, 'store'])->name('admin.products.store');
        Route::delete('/products/{product:id_product}', [ProductController::class, 'destroy'])->name('admin.products.destroy');

        Route::get('products/product-in', [ProductInController::class, 'indexStockIn'])->name('admin.products_in.index');
        Route::get('products/product-in/create', [ProductInController::class, 'createStockIn'])->name('admin.products_in.create');
        Route::post('products/product-in', [ProductInController::class, 'storeProductIn'])->name('admin.products_in.store');

        Route::get('products/product-out', [ProductOutController::class, 'index'])->name('admin.products_out.index');

        Route::get('admin/orders', [OrderController::class, 'index'])->name('admin.orders.index');
        Route::patch('admin/orders/{order:id_order}/approve', [OrderController::class, 'approve'])->name('admin.orders.approve');
        Route::patch('admin/orders/{order:id_order}/reject', [OrderController::class, 'reject'])->name('admin.orders.reject');

        Route::get('/admin/store', [StoreController::class, 'index'])->name('admin.store.index');

        Route::get('/admin/sales', [SalesController::class, 'index'])->name('admin.sales.index');
        Route::get('/admin/sales/create', [SalesController::class, 'create'])->name('admin.sales.create');
        Route::post('/admin/sales/store', [SalesController::class, 'store'])->name('admin.sales.store');
        Route::get('/admin/sales/{sales}/edit', [SalesController::class, 'edit'])->name('admin.sales.edit');
        Route::put('/admin/sales/{sales}/update', [SalesController::class, 'update'])->name('admin.sales.update');
        Route::delete('/admin/sales/destroy', [SalesController::class, 'destroy'])->name('admin.sales.destroy');
    });
    Route::get('/store/{store:id_store}/edit', [StoreController::class, 'edit'])->name('store.edit');

    Route::put('/stores/{store}/update-status', [StoreController::class, 'updateStatus'])
        ->name('stores.update-status');
    Route::get('store/map', [StoreController::class, 'ShowMapStores'])->name('show.map');

    Route::put('/store/{store:id_store}', [StoreController::class, 'update'])->name('store.update');
    Route::delete('/store/{store:id_store}', [StoreController::class, 'destroy'])->name('store.destroy');
    Route::prefix('dashboard')->middleware('sales')->group(function () {
        Route::get('/store', [StoreController::class, 'index'])->name('sales.store.index');

        Route::get('/store/create', [StoreController::class, 'create'])->name('sales.store.create');
        Route::post('/store', [StoreController::class, 'store'])->name('sales.store.store');




        Route::get('/orders', [OrderController::class, 'salesIndex'])->name('sales.orders.index');
        Route::get('/orders/create', [OrderController::class, 'create'])->name('sales.order.create');
        Route::post('/orders', [OrderController::class, 'store'])->name('sales.order.store');
        Route::get('/orders/{order:id_order}/edit', [OrderController::class, 'edit'])->name('sales.order.edit');
        Route::put('/orders/{order:id_order}', [OrderController::class, 'update'])->name('sales.order.update');
        Route::patch('/orders/{order:id_order}/complete', [OrderController::class, 'complete'])->name('sales.orders.complete');
    });
});

require __DIR__ . '/auth.php';
