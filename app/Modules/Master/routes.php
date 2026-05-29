<?php

use App\Modules\Master\Controllers\CategoryController;
use App\Modules\Master\Controllers\CustomerController;
use App\Modules\Master\Controllers\ProductController;
use App\Modules\Master\Controllers\SupplierController;
use App\Modules\Master\Controllers\TaxController;
use App\Modules\Master\Controllers\UnitController;
use App\Modules\Master\Controllers\WarehouseController;
use Illuminate\Support\Facades\Route;

Route::prefix('master')
    ->name('master.')
    ->middleware(['auth', 'role:admin,master'])
    ->group(function () {
        Route::get('/dashboard', [\App\Modules\Master\Controllers\MasterDashboardController::class, 'index'])->name('dashboard');

        Route::resource('/products', ProductController::class);
        Route::resource('/customers', CustomerController::class);
        Route::resource('/suppliers', SupplierController::class);
        Route::resource('/categories', CategoryController::class);
        Route::resource('/units', UnitController::class);
        Route::resource('/warehouses', WarehouseController::class);
        Route::resource('/taxes', TaxController::class);

        Route::get('/ui/{feature}/{page?}', [ProductController::class, 'page'])
            ->where('page', 'index|create|edit|show')
            ->name('ui');
    });
