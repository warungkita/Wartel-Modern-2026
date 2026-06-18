<?php

use App\Http\Controllers\Api\DeviceController;
use App\Http\Controllers\Api\VoucherController;
use App\Http\Controllers\Api\SessionController;
use App\Http\Controllers\Api\SantriAuthController;
use App\Http\Middleware\AuthenticateDevice;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Wartel Digital Billing
|--------------------------------------------------------------------------
*/

// Device registration (no auth required)
Route::post('/device/register', [DeviceController::class, 'register']);

// WebRTC Webhook for Receivers 
Route::post('/call/{roomCode}/join', [SessionController::class, 'receiverJoined']);

// Device-authenticated routes
Route::middleware(AuthenticateDevice::class)->group(function () {
    // Device
    Route::post('/device/heartbeat', [DeviceController::class, 'heartbeat']);

    // Santri auth
    Route::post('/santri/login', [SantriAuthController::class, 'login']);
    Route::post('/santri/password', [SantriAuthController::class, 'updatePassword']);

    // Voucher
    Route::post('/voucher/validate', [VoucherController::class, 'validate']);

    // Session
    Route::post('/session/start', [SessionController::class, 'start']);
    Route::post('/session/heartbeat', [SessionController::class, 'heartbeat']);
    Route::post('/session/end', [SessionController::class, 'end']);
    Route::get('/session/remaining/{session}', [SessionController::class, 'remaining']);

    // History
    Route::get('/santri/history', [SessionController::class, 'history']);
});
