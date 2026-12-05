<?php

use App\Http\Controllers\User\ConversationController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\ItemController;
use App\Http\Controllers\User\MessageController;
use App\Http\Controllers\User\NotificationController;
use App\Http\Controllers\User\OwnershipClaimController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\ReportController;
use Illuminate\Support\Facades\Route;
use Melbedran\Multira\Facades\Multira;

Multira::routes(function(){

Route::middleware(['auth'])->group(function () {

    Route::get('/items/{item}/claims', [OwnershipClaimController::class, 'index'])->whereNumber('item')->name('ownership-claims.index');
    Route::post('/items/{item}/claims', [OwnershipClaimController::class, 'store'])->whereNumber('item')->middleware('throttle:ownership-claims')->name('ownership-claims.store');
    Route::patch('/ownership-claims/{claim}', [OwnershipClaimController::class, 'decide'])->whereNumber('claim')->name('ownership-claims.decide');
    Route::get('/items/{item}/whatsapp', [OwnershipClaimController::class, 'whatsapp'])->whereNumber('item')->name('items.whatsapp');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
    Route::post('/items', [ItemController::class, 'store'])->middleware('throttle:item-publishing')->name('items.store');
    Route::get('/items/{item}/edit', [ItemController::class, 'edit'])->whereNumber('item')->name('items.edit');
    Route::put('/items/{item}', [ItemController::class, 'update'])->whereNumber('item')->name('items.update');
    Route::delete('/items/{item}', [ItemController::class, 'destroy'])->whereNumber('item')->name('items.destroy');
    Route::patch('/items/{item}/status', [ItemController::class, 'updateStatus'])->whereNumber('item')->name('items.status');
    Route::delete('/items/{item}/images/{image}', [ItemController::class, 'destroyImage'])->whereNumber('item')->whereNumber('image')->name('items.images.destroy');

    Route::get('/conversations', [ConversationController::class, 'index'])->name('conversations.index');
    Route::post('/conversations', [ConversationController::class, 'store'])->middleware('throttle:messaging')->name('conversations.store');
    Route::get('/conversations/{conversation}', [ConversationController::class, 'show'])->whereNumber('conversation')->name('conversations.show');
    Route::post('/conversations/{conversation}/messages', [MessageController::class, 'store'])->whereNumber('conversation')->middleware('throttle:messaging')->name('messages.store');

    Route::get('/items/{item}/report', [ReportController::class, 'create'])->whereNumber('item')->name('reports.create');
    Route::post('/items/{item}/report', [ReportController::class, 'store'])->whereNumber('item')->middleware('throttle:reporting')->name('reports.store');

    Route::get('/notifications/feed', [NotificationController::class, 'feed'])->middleware('throttle:notification-feed')->name('notifications.feed');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->middleware('throttle:password-updates')->name('profile.password');
});
});
// Route::middleware(['auth'])->group(function () {

//     Route::get('/items/{item}/claims', [OwnershipClaimController::class, 'index'])->whereNumber('item')->name('ownership-claims.index');
//     Route::post('/items/{item}/claims', [OwnershipClaimController::class, 'store'])->whereNumber('item')->middleware('throttle:ownership-claims')->name('ownership-claims.store');
//     Route::patch('/ownership-claims/{claim}', [OwnershipClaimController::class, 'decide'])->whereNumber('claim')->name('ownership-claims.decide');
//     Route::get('/items/{item}/whatsapp', [OwnershipClaimController::class, 'whatsapp'])->whereNumber('item')->name('items.whatsapp');

//     Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

//     Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
//     Route::post('/items', [ItemController::class, 'store'])->middleware('throttle:item-publishing')->name('items.store');
//     Route::get('/items/{item}/edit', [ItemController::class, 'edit'])->whereNumber('item')->name('items.edit');
//     Route::put('/items/{item}', [ItemController::class, 'update'])->whereNumber('item')->name('items.update');
//     Route::delete('/items/{item}', [ItemController::class, 'destroy'])->whereNumber('item')->name('items.destroy');
//     Route::patch('/items/{item}/status', [ItemController::class, 'updateStatus'])->whereNumber('item')->name('items.status');
//     Route::delete('/items/{item}/images/{image}', [ItemController::class, 'destroyImage'])->whereNumber('item')->whereNumber('image')->name('items.images.destroy');

//     Route::get('/conversations', [ConversationController::class, 'index'])->name('conversations.index');
//     Route::post('/conversations', [ConversationController::class, 'store'])->middleware('throttle:messaging')->name('conversations.store');
//     Route::get('/conversations/{conversation}', [ConversationController::class, 'show'])->whereNumber('conversation')->name('conversations.show');
//     Route::post('/conversations/{conversation}/messages', [MessageController::class, 'store'])->whereNumber('conversation')->middleware('throttle:messaging')->name('messages.store');

//     Route::get('/items/{item}/report', [ReportController::class, 'create'])->whereNumber('item')->name('reports.create');
//     Route::post('/items/{item}/report', [ReportController::class, 'store'])->whereNumber('item')->middleware('throttle:reporting')->name('reports.store');

//     Route::get('/notifications/feed', [NotificationController::class, 'feed'])->middleware('throttle:notification-feed')->name('notifications.feed');
//     Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
//     Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
//     Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
//     Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');

//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->middleware('throttle:password-updates')->name('profile.password');
// });
