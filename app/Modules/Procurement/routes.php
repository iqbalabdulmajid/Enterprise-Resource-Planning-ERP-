<?php

use App\Modules\Procurement\Controllers\ProcurementController;
use App\Modules\Procurement\Controllers\ProcurementReturnController;
use App\Modules\Procurement\Controllers\PurchaseRequestController;
use App\Modules\Procurement\Controllers\RfqController;
use App\Modules\Procurement\Controllers\PurchaseOrderController;
use App\Modules\Procurement\Controllers\GoodsReceiptController;
use App\Modules\Procurement\Controllers\VendorBillController;
use Illuminate\Support\Facades\Route;

Route::prefix('procurement')
    ->name('procurement.')
    ->middleware(['auth', 'role:admin,procurement'])
    ->group(function () {
        Route::get('/', [ProcurementController::class, 'index'])
            ->name('index');

        Route::resource('/requests', PurchaseRequestController::class)->parameters(['requests' => 'purchase_request']);
        Route::get('/requests/{purchase_request}/print', [PurchaseRequestController::class, 'print'])->name('requests.print');
        Route::post('/requests/{purchase_request}/convert-rfq', [PurchaseRequestController::class, 'convertToRfq'])->name('requests.convert-rfq');
        Route::post('/requests/{purchase_request}/convert-po', [PurchaseRequestController::class, 'convertToPO'])->name('requests.convert-po');

        Route::resource('/rfqs', RfqController::class);
        Route::get('/rfqs/{rfq}/print', [RfqController::class, 'print'])->name('rfqs.print');
        Route::post('/rfqs/{rfq}/convert-po', [RfqController::class, 'convertToPO'])->name('rfqs.convert-po');

        Route::resource('/orders', PurchaseOrderController::class);
        Route::get('/orders/{order}/print', [PurchaseOrderController::class, 'print'])->name('orders.print');
        Route::post('/orders/{order}/convert-receipt', [PurchaseOrderController::class, 'convertToReceipt'])->name('orders.convert-receipt');
        Route::post('/orders/{order}/convert-bill', [PurchaseOrderController::class, 'convertToBill'])->name('orders.convert-bill');

        Route::resource('/receipts', GoodsReceiptController::class);
        Route::get('/receipts/{receipt}/print', [GoodsReceiptController::class, 'print'])->name('receipts.print');

        Route::resource('/vendor-bills', VendorBillController::class)->parameters(['vendor-bills' => 'bill']);
        Route::get('/vendor-bills/{bill}/print', [VendorBillController::class, 'print'])->name('vendor-bills.print');

        Route::resource('/returns', ProcurementReturnController::class)->except(['edit', 'update'])->parameters(['returns' => 'return']);
        Route::post('/returns/{return}/complete', [ProcurementReturnController::class, 'complete'])->name('returns.complete');

        Route::get('/ui/{feature}/{page?}', [ProcurementController::class, 'page'])
            ->where('page', 'index|create|edit|show')
            ->name('ui');
    });
