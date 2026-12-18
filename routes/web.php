<?php

use App\Http\Middleware\EnsureTeamMembership;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\KasirDashboardController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\LandingController;

Route::get('/', [LandingController::class, 'index'])->name('home');

Route::prefix('{current_team}')
    ->middleware(['auth', 'verified', EnsureTeamMembership::class])
    ->group(function () {
        Route::view('dashboard', 'dashboard')->name('dashboard');
    });

require __DIR__.'/settings.php';
// Redirect pengguna berdasarkan role
Route::middleware(['auth', 'verified'])
    ->get('/login-redirect', function () {

        $user = Auth::user();

        if ($user->role === 'owner') {
            return redirect()->route('owner.dashboard');
        }

        if ($user->role === 'kasir') {
            return redirect()->route('kasir.dashboard');
        }

        abort(403, 'Role tidak dikenali.');

    })->name('login.redirect');

/*
|--------------------------------------------------------------------------
| AUTHENTICATED LAUNDRY ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | OWNER ONLY
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:owner')->group(function () {

        // Dashboard Owner
        Route::get('/laundry-owner-panel', [
            DashboardController::class,
            'index'
        ])->name('owner.dashboard');

        // Service Management
        // Route::resource(
        //     'services',
        //     ServiceController::class
        // )->except(['show']);

        // Expense Management
        Route::resource(
            'expenses',
            ExpenseController::class
        )->except(['show']);

        // Financial Report
        Route::get('/reports/finance', [
            ReportController::class,
            'index'
        ])->name('reports.finance');

    });


    /*
    |--------------------------------------------------------------------------
    | KASIR ONLY
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:kasir')->group(function () {

        // Dashboard Kasir
        Route::get('/kasir-panel', [
            KasirDashboardController::class,
            'index'
        ])->name('kasir.dashboard');

    });


    /*
    |--------------------------------------------------------------------------
    | OWNER & KASIR
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:owner,kasir')->group(function () {

        // Customers
        Route::resource(
            'customers',
            CustomerController::class
        )->except(['show']);

        // Orders
        Route::get('/orders', [
            OrderController::class,
            'index'
        ])->name('orders.index');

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

        // Update Status
        Route::patch('/orders/{order}/status', [
            OrderController::class,
            'updateStatus'
        ])->name('orders.update-status');

        // Payment
        Route::post('/orders/{order}/payments', [
            PaymentController::class,
            'store'
        ])->name('orders.payments.store');

        // Download Invoice
        Route::get('/orders/{order}/invoice', [
            InvoiceController::class,
            'download'
        ])->name('orders.invoice');


        Route::get('/ui-preview', function () {
            return view('dashboard.preview');
        })->middleware('role:owner')->name('ui.preview');

            });

     Route::resource('services', ServiceController::class)->except(['show', 'index']);
      Route::get('/services', [ServiceController::class, 'index'])->name('services.index');



        Route::get('/reports/finance/pdf', [ReportController::class, 'pdf'])->name('reports.finance.pdf');

      // Backup & Ekspor Data
        Route::get('/backup', [BackupController::class, 'index'])
            ->name('backup.index');

        Route::get('/backup/export-all', [BackupController::class, 'exportAll'])
            ->name('backup.export-all');

        Route::get('/backup/export/{dataset}', [BackupController::class, 'export'])
            ->where('dataset', 'customers|services|orders|order-details|payments|expenses')
            ->name('backup.export');
});


