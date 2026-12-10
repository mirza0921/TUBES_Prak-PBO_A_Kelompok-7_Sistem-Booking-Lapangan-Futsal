<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\FieldController;
use App\Http\Controllers\Api\V1\BookingController;
use App\Http\Controllers\Api\V1\PaymentController;
use App\Http\Controllers\Api\V1\AdminController;

Route::prefix('v1')->group(function () {
    Route::post('auth/register', [AuthController::class, 'register']);
    Route::post('auth/login', [AuthController::class, 'login']);
    Route::get('fields', [FieldController::class, 'index']);
    Route::get('fields/availability', [FieldController::class, 'availability']);
    Route::get('fields/{field}', [FieldController::class, 'show']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::get('auth/profile', [AuthController::class, 'profile']);
        Route::put('auth/profile', [AuthController::class, 'updateProfile']);

        Route::apiResource('bookings', BookingController::class)->only(['index','store','show']);
        Route::put('bookings/{booking}/cancel', [BookingController::class, 'cancel']);
        Route::post('bookings/{booking}/payment', [PaymentController::class, 'submit']);
        Route::get('payments/{payment}', [PaymentController::class, 'show']);

        Route::middleware('role:admin')->prefix('admin')->group(function () {
            Route::apiResource('fields', FieldController::class)->except(['index','show']);
            Route::get('bookings', [AdminController::class, 'bookings']);
            Route::put('bookings/{booking}/status', [AdminController::class, 'updateBookingStatus']);
            Route::get('payments', [PaymentController::class, 'adminIndex']);
            Route::put('payments/{payment}/verify', [PaymentController::class, 'verify']);
            Route::put('payments/{payment}/reject', [PaymentController::class, 'reject']);
            Route::get('dashboard', [AdminController::class, 'dashboard']);
            Route::get('reports/revenue', [AdminController::class, 'revenue']);
            Route::get('reports/bookings', [AdminController::class, 'bookingReport']);
            Route::get('users', [AdminController::class, 'users']);
        });
    });
});
