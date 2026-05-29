<?php

use App\Modules\Finance\Controllers\FinanceController;
use App\Modules\Finance\Controllers\CoaController;
use App\Modules\Finance\Controllers\JournalController;
use App\Modules\Finance\Controllers\ReceivableController;
use App\Modules\Finance\Controllers\PayableController;
use App\Modules\Finance\Controllers\ReportController;
use App\Modules\Finance\Controllers\BankReconciliationController;
use Illuminate\Support\Facades\Route;

Route::prefix('finance')
    ->name('finance.')
    ->middleware(['auth'])
    ->group(function () {
        // Receivables (Piutang) - Accessible by admin, finance, and sales roles
        Route::middleware(['role:admin,finance,sales'])->group(function () {
            Route::get('/receivables', [ReceivableController::class, 'index'])->name('receivables.index');
            Route::get('/receivables/{invoice}/pay', [ReceivableController::class, 'create'])->name('receivables.create');
            Route::post('/receivables/{invoice}/pay', [ReceivableController::class, 'store'])->name('receivables.store');
        });

        // Other finance routes - Restricted to admin and finance roles only
        Route::middleware(['role:admin,finance'])->group(function () {
            Route::get('/', [FinanceController::class, 'index'])
                ->name('index');

            // Real resource routes
            Route::resource('/coas', CoaController::class);
            Route::get('/coas/{coa}/export-ledger', [CoaController::class, 'exportLedger'])->name('coas.export-ledger');

            Route::resource('/journals', JournalController::class)->except(['edit', 'update']);
            Route::resource('/bank-reconciliations', BankReconciliationController::class)->parameters(['bank-reconciliations' => 'reconciliation']);
            Route::post('/bank-reconciliations/{reconciliation}/complete', [BankReconciliationController::class, 'complete'])->name('bank-reconciliations.complete');

            // Payables (Hutang)
            Route::get('/payables', [PayableController::class, 'index'])->name('payables.index');
            Route::get('/payables/{bill}/pay', [PayableController::class, 'create'])->name('payables.create');
            Route::post('/payables/{bill}/pay', [PayableController::class, 'store'])->name('payables.store');

            // Laporan Keuangan
            Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
            Route::get('/reports/export-laba-rugi', [ReportController::class, 'exportLabaRugi'])->name('reports.export-laba-rugi');
            Route::get('/reports/export-neraca', [ReportController::class, 'exportNeraca'])->name('reports.export-neraca');

            Route::get('/ui/{feature}/{page?}', [FinanceController::class, 'page'])
                ->where('page', 'index|create|edit|show')
                ->name('ui');
        });
    });
