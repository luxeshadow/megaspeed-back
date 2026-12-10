<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Countries\CountryController;
use App\Http\Controllers\Deposits\DepositController;
use App\Http\Controllers\Devices\DeviceController;
use App\Http\Controllers\ExchangeRates\ExchangeRateController;
use App\Http\Controllers\Operators\OperatorController;
use App\Http\Controllers\PaymentMethods\PaymentMethodController;
use App\Http\Controllers\Recipients\RecipientController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->name('auth.')->group(function () {
    Route::middleware('throttle:10,1')->group(function () {
        Route::post('register', [AuthController::class, 'register'])->name('register');
        Route::post('login', [AuthController::class, 'login'])->name('login');
        Route::post('login/google', [AuthController::class, 'loginByGoogle'])->name('google');
        Route::post('forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot-password');
        Route::post('resend-otp', [AuthController::class, 'resendOtp'])->name('resend-otp');
        Route::post('verify-otp', [AuthController::class, 'verifyOtp'])->name('verify-otp');
        Route::post('reset-password', [AuthController::class, 'resetPassword'])->name('reset-password');
    });

    Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum')->name('logout');
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('devices', [DeviceController::class, 'store'])->name('devices.store');
    Route::apiResource('recipients', RecipientController::class);
    Route::apiResource('countries', CountryController::class);
    Route::apiResource('deposits', DepositController::class)->only(['index', 'store', 'show']);
    Route::post('deposits/{deposit}/complete', [DepositController::class, 'complete'])->name('deposits.complete');
    Route::post('deposits/{deposit}/reject', [DepositController::class, 'reject'])->name('deposits.reject');
    Route::apiResource('exchange-rates', ExchangeRateController::class);
    Route::apiResource('payment-methods', PaymentMethodController::class);
    Route::post('payment-methods/{payment_method}', [PaymentMethodController::class, 'update'])->name('payment-methods.update-with-logo');
    Route::apiResource('operators', OperatorController::class);
    Route::post('operators/{operator}', [OperatorController::class, 'update'])->name('operators.update-with-logo');
    Route::post('countries/{country}', [CountryController::class, 'update'])->name('countries.update-with-flag');
});
