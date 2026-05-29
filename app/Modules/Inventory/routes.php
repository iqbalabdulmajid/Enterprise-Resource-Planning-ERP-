<?php

use App\Modules\Inventory\Controllers\InventoryController;
use App\Modules\Inventory\Controllers\StockController;
use App\Modules\Inventory\Controllers\StockTransferController;
use App\Modules\Inventory\Controllers\StockAdjustmentController;
use App\Modules\Inventory\Controllers\StockOpnameController;
use App\Modules\Inventory\Controllers\ReorderRuleController;
use Illuminate\Support\Facades\Route;

Route::prefix('inventory')
    ->name('inventory.')
    ->middleware(['auth', 'role:admin,inventory'])
    ->group(function () {
        Route::get('/', [InventoryController::class, 'index'])
            ->name('index');

        // Stocks Balance & Ledger
        Route::get('/stocks', [StockController::class, 'index'])->name('stocks.index');
        Route::get('/stocks/{warehouse}/{product}/ledger', [StockController::class, 'ledger'])->name('stocks.ledger');

        // Stock Transfers
        Route::resource('/transfers', StockTransferController::class);
        Route::post('/transfers/{transfer}/complete', [StockTransferController::class, 'complete'])->name('transfers.complete');

        // Stock Adjustments
        Route::resource('/adjustments', StockAdjustmentController::class);
        Route::post('/adjustments/{adjustment}/complete', [StockAdjustmentController::class, 'complete'])->name('adjustments.complete');

        // Stock Opnames
        Route::resource('/opnames', StockOpnameController::class);
        Route::post('/opnames/{opname}/complete', [StockOpnameController::class, 'complete'])->name('opnames.complete');

        // Reorder Rules
        Route::resource('/reorder-rules', ReorderRuleController::class);

        Route::get('/ui/{feature}/{page?}', [InventoryController::class, 'page'])
            ->where('page', 'index|create|edit|show')
            ->name('ui');
    });
