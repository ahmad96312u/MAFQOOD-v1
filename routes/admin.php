<?php

use App\Http\Controllers\Admin\AdminsController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\Admin\SiteReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Middleware\AuthorizeModelTranslation;
use Illuminate\Support\Facades\Route;
use Melbedran\Multira\Http\Controllers\TranslationController;

Route::get('/admin', function () {
    return auth('admin')->check()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('admin.login');
})->name('admin.entry');

Route::get('/admin/login', [SessionController::class, 'create'])->name('admin.login');
Route::get('/admin/login/language/{locale}', [SessionController::class, 'language'])->name('admin.locale.switch');
Route::post('/admin/login', [SessionController::class, 'store'])->middleware('throttle:admin-login')->name('admin.login.store');
Route::post('/admin/logout', [SessionController::class, 'destroy'])->middleware('auth:admin')->name('admin.logout');

Route::middleware(['auth:admin', 'admin.active'])
    ->prefix('/admin')
    ->name('admin.')
    ->group(function () {

        Route::resource('admins', AdminsController::class);
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/site-reports', [SiteReportController::class, 'index'])->name('site-reports.index');
        Route::get('/site-reports/export', [SiteReportController::class, 'export'])->middleware('throttle:report-exports')->name('site-reports.export');

        // Users
        Route::resource('users', UserController::class)->except(['create', 'store', 'show']);
        Route::patch('/users/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');

        // Items
        Route::resource('items', ItemController::class)->except(['create', 'store']);
        Route::patch('/items/{item}/status', [ItemController::class, 'updateStatus'])->name('items.status');

        // Categories
        Route::resource('categories', CategoryController::class)->except('show');

        // Reports
        Route::resource('reports', ReportController::class)->only(['index', 'show', 'update']);
        Route::post('/reports/{report}/action', [ReportController::class, 'action'])->name('reports.action');
    });

Route::middleware(['auth:admin', 'admin.active', AuthorizeModelTranslation::class])
    ->prefix('admin/multira')->group(function () {
        Route::match(['post', 'put'], 'translations/{group}/{field}', [TranslationController::class, 'update'])
            ->where(['group' => '[A-Za-z0-9_-]+', 'field' => '[A-Za-z0-9_-]+'])->name('multira.translations.update');
        Route::match(['post', 'put', 'delete'], 'translations/{group}/{field}/delete', [TranslationController::class, 'destroy'])
            ->where(['group' => '[A-Za-z0-9_-]+', 'field' => '[A-Za-z0-9_-]+'])->name('multira.translations.destroy');
    });
