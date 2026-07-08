<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Master Data (Admin only)
    Route::middleware('admin')->group(function () {
        Route::resource('categories', CategoryController::class);
        Route::resource('suppliers', SupplierController::class);
        Route::resource('customers', CustomerController::class);
        Route::resource('products', ProductController::class);
    });

    // Pembelian (Admin only)
    Route::middleware('admin')->group(function () {
        Route::resource('purchases', PurchaseController::class);
    });

    // Penjualan (Admin & Kasir)
    Route::resource('sales', SaleController::class);
    Route::get('sales/{sale}/receipt', [SaleController::class, 'receipt'])->name('sales.receipt');
    Route::get('api/products/{product}', [ProductController::class, 'getProduct'])->name('products.get');

    // Laporan (Admin & Kasir)
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('sales',     [ReportController::class, 'sales'])->name('sales');
        Route::get('purchases', [ReportController::class, 'purchases'])->name('purchases');
        Route::get('stock',     [ReportController::class, 'stock'])->name('stock');
    });

});

require __DIR__.'/auth.php';
