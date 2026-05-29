<?php

use App\Modules\Sales\Controllers\DeliveryController;
use App\Modules\Sales\Controllers\InvoiceController;
use App\Modules\Sales\Controllers\QuotationController;
use App\Modules\Sales\Controllers\SalesDashboardController;
use App\Modules\Sales\Controllers\SalesOrderController;
use App\Modules\Sales\Controllers\SalesPaymentController;
use App\Modules\Sales\Controllers\SalesReturnController;
use Illuminate\Support\Facades\Route;

Route::prefix('sales')
    ->name('sales.')
    ->middleware(['auth', 'role:admin,sales'])
    ->group(function () {
        Route::get('/dashboard', [SalesDashboardController::class, 'index'])->name('dashboard');
        Route::resource('/quotations', QuotationController::class);
        Route::get('/quotations/{quotation}/print', [QuotationController::class, 'print'])->name('quotations.print');
        Route::post('/quotations/{quotation}/convert', [QuotationController::class, 'convert'])->name('quotations.convert');

        Route::resource('/orders', SalesOrderController::class);
        Route::get('/orders/{order}/print', [SalesOrderController::class, 'print'])->name('orders.print');
        Route::post('/orders/{order}/convert', [SalesOrderController::class, 'convert'])->name('orders.convert');

        Route::resource('/invoices', InvoiceController::class);
        Route::get('/invoices/{invoice}/print', [InvoiceController::class, 'print'])->name('invoices.print');

        Route::get('/payments', [SalesPaymentController::class, 'index'])->name('payments.index');

        Route::resource('/deliveries', DeliveryController::class)->except(['edit', 'update']);
        Route::get('/deliveries/{delivery}/print', [DeliveryController::class, 'print'])->name('deliveries.print');
        Route::post('/deliveries/{delivery}/complete', [DeliveryController::class, 'complete'])->name('deliveries.complete');

        Route::resource('/returns', SalesReturnController::class)->except(['edit', 'update'])->parameters(['returns' => 'return']);
        Route::post('/returns/{return}/complete', [SalesReturnController::class, 'complete'])->name('returns.complete');

        Route::get('/ui/{feature}/{page?}', [SalesOrderController::class, 'page'])
            ->where('page', 'index|create|edit|show')
            ->name('ui');
    });
