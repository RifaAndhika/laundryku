<?php

use App\Http\Middleware\EnsureTeamMembership;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\DashboardController;


Route::view('/', 'welcome')->name('home');

Route::prefix('{current_team}')
    ->middleware(['auth', 'verified', EnsureTeamMembership::class])
    ->group(function () {
        Route::view('dashboard', 'dashboard')->name('dashboard');
    });

require __DIR__.'/settings.php';


Route::middleware(['auth'])->group(function () {

    Route::get('/orders/create', [
        OrderController::class,
        'create'
    ])->name('orders.create');

    Route::post('/orders', [
        OrderController::class,
        'store'
    ])->name('orders.store');

    Route::get('/orders/{order}', [
        OrderController::class,
        'show'
    ])->name('orders.show');


    Route::patch('/orders/{order}/status', [
        OrderController::class,
        'updateStatus'
    ])->name('orders.update-status');


    Route::post('/orders/{order}/payments', [
        PaymentController::class,
        'store'
    ])->name('orders.payments.store');

    Route::get('/orders', [
        OrderController::class,
        'index'
    ])->name('orders.index');

    Route::resource('customers',
    CustomerController::class)
    ->except(['show']);

    Route::resource('services', ServiceController::class)
    ->except(['show']);

    Route::resource('expenses', ExpenseController::class)
    ->except(['show']);

    // Route::get('/owner/dashboard', [
    // DashboardController::class,
    //     'index'
    // ])->name('owner.dashboard');

});

Route::middleware(['auth'])->group(function () {

    Route::get('/laundry-owner-panel', [
        DashboardController::class,
        'index'
    ])->name('owner.dashboard');

});

