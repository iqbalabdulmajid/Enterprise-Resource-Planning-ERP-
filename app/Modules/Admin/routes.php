<?php

use App\Modules\Admin\Controllers\AuthController;
use App\Modules\Admin\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin', [DashboardController::class, 'index'])
            ->name('admin.dashboard');

        // User CRUD endpoints
        Route::post('/admin/users', [\App\Modules\Admin\Controllers\UserController::class, 'store'])->name('admin.users.store');
        Route::put('/admin/users/{user}', [\App\Modules\Admin\Controllers\UserController::class, 'update'])->name('admin.users.update');
        Route::delete('/admin/users/{user}', [\App\Modules\Admin\Controllers\UserController::class, 'destroy'])->name('admin.users.destroy');

        // System Settings endpoints
        Route::post('/admin/settings', [\App\Modules\Admin\Controllers\SettingController::class, 'update'])->name('admin.settings.update');
        Route::post('/admin/settings/branches', [\App\Modules\Admin\Controllers\SettingController::class, 'addBranch'])->name('admin.settings.branches.store');
        Route::delete('/admin/settings/branches/{code}', [\App\Modules\Admin\Controllers\SettingController::class, 'deleteBranch'])->name('admin.settings.branches.destroy');
        Route::post('/admin/settings/departments', [\App\Modules\Admin\Controllers\SettingController::class, 'addDepartment'])->name('admin.settings.departments.store');
        Route::delete('/admin/settings/departments/{code}', [\App\Modules\Admin\Controllers\SettingController::class, 'deleteDepartment'])->name('admin.settings.departments.destroy');

        Route::get('/admin/ui/{feature}/{page?}', [DashboardController::class, 'page'])
            ->where('page', 'index|create|edit|show')
            ->name('admin.ui');
    });

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
