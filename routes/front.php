<?php

use App\Http\Controllers\Front\CategoryController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\ItemController;
use App\Http\Controllers\Front\LocaleController;
use App\Http\Controllers\Front\SearchController;
use Illuminate\Support\Facades\Route;
use Melbedran\Multira\Facades\Multira;

Multira::routes(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::get('/items', [SearchController::class, 'index'])->name('items.index');
    Route::get('/items/{item}', [ItemController::class, 'show'])->whereNumber('item')->name('items.show');

    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');

    Route::get('/search', [SearchController::class, 'index'])->name('search');

    Route::view('/how-it-works', 'front.pages.how-it-works')->name('how-it-works');
    Route::view('/faq', 'front.pages.faq')->name('faq');
    Route::view('/privacy', 'front.pages.privacy')->name('privacy');

});

Route::get('/lang/{locale}', [LocaleController::class, 'switch'])->name('lang.switch');
Route::get('/multira/switch/{locale}', [LocaleController::class, 'switch'])->name('multira.locale.switch');
foreach (['/', '/items', '/search', '/categories', '/categories/{slug}', '/how-it-works', '/faq', '/privacy'] as $legacyPath) {
    Route::get($legacyPath, [LocaleController::class, 'redirectLegacy']);
}
Route::get('/items/{item}', [LocaleController::class, 'redirectLegacy'])->whereNumber('item');
