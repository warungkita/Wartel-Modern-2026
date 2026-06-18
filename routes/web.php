<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\VoucherController;
use App\Http\Controllers\Admin\DeviceController;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\Admin\SantriController;
use App\Http\Controllers\Admin\SchoolClassController;
use App\Http\Controllers\Admin\AcademicYearController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\Kasir\DashboardController as KasirDashboardController;
use App\Http\Controllers\Kasir\POSController;
use Illuminate\Support\Facades\Route;

// Auth routes
Route::get('/', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

// WebRTC Web Receiver Route
Route::get('/call/{roomCode}', function ($roomCode) {
    // We let the view handle the roomCode. If not found, it handles it.
    $session = \App\Models\CallSession::where('room_code', $roomCode)->firstOrFail();
    return view('call.room', compact('session', 'roomCode'));
})->name('call.room');

// Admin routes (authenticated)
// Admin routes (authenticated)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Vouchers
    Route::get('/vouchers', [VoucherController::class, 'index'])->name('vouchers.index');
    Route::get('/vouchers/create', [VoucherController::class, 'create'])->name('vouchers.create');
    Route::post('/vouchers', [VoucherController::class, 'store'])->name('vouchers.store');
    Route::patch('/vouchers/{voucher}/toggle', [VoucherController::class, 'toggleStatus'])->name('vouchers.toggle');
    Route::delete('/vouchers/{voucher}', [VoucherController::class, 'destroy'])->name('vouchers.destroy');

    // Santri
    Route::get('/santris', [SantriController::class, 'index'])->name('santris.index');
    Route::post('/santris/import', [SantriController::class, 'import'])->name('santris.import');
    Route::delete('/santris/bulk-delete', [SantriController::class, 'bulkDelete'])->name('santris.bulk-delete');
    Route::get('/santris/template', [SantriController::class, 'downloadTemplate'])->name('santris.template');
    Route::get('/santris/create', [SantriController::class, 'create'])->name('santris.create');
    Route::post('/santris', [SantriController::class, 'store'])->name('santris.store');
    Route::get('/santris/{santri}/edit', [SantriController::class, 'edit'])->name('santris.edit');
    Route::put('/santris/{santri}', [SantriController::class, 'update'])->name('santris.update');
    Route::delete('/santris/{santri}', [SantriController::class, 'destroy'])->name('santris.destroy');

    // School Classes
    Route::resource('school-classes', SchoolClassController::class)->except(['show']);

    // Academic Years
    Route::resource('academic-years', AcademicYearController::class)->except(['show']);

    // Devices
    Route::get('/devices', [DeviceController::class, 'index'])->name('devices.index');
    Route::post('/devices', [DeviceController::class, 'store'])->name('devices.store');
    Route::get('/devices/{device}', [DeviceController::class, 'show'])->name('devices.show');
    Route::post('/devices/{device}/force-stop', [DeviceController::class, 'forceStop'])->name('devices.forceStop');
    Route::delete('/devices/{device}', [DeviceController::class, 'destroy'])->name('devices.destroy');

    // Sessions
    Route::get('/sessions', [SessionController::class, 'index'])->name('sessions.index');
    Route::get('/sessions/export', [SessionController::class, 'export'])->name('sessions.export');
    
    // Transactions
    Route::get('/transactions', [App\Http\Controllers\Admin\TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/export', [App\Http\Controllers\Admin\TransactionController::class, 'export'])->name('transactions.export');

    // Settings
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

    // Password
    Route::get('/password', [\App\Http\Controllers\PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [\App\Http\Controllers\PasswordController::class, 'update'])->name('password.update');
});

// Kasir routes (authenticated)
Route::middleware(['auth', 'kasir'])->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/dashboard', [KasirDashboardController::class, 'index'])->name('dashboard');
    
    // POS / Penjualan
    Route::get('/pos', [POSController::class, 'index'])->name('pos.index');
    Route::post('/pos', [POSController::class, 'store'])->name('pos.store');

    // Transactions History
    Route::get('/transactions', [App\Http\Controllers\Kasir\TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/export', [App\Http\Controllers\Kasir\TransactionController::class, 'export'])->name('transactions.export');
    Route::get('/print/{transaction}', [App\Http\Controllers\Kasir\TransactionController::class, 'print'])->name('print');
    
    // Password
    Route::get('/password', [\App\Http\Controllers\PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [\App\Http\Controllers\PasswordController::class, 'update'])->name('password.update');
});
