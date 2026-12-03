<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\LapanganController;
use Illuminate\Support\Facades\Route;

Route::get('/lapangan/get', [LapanganController::class, 'index']);
Route::post('/lapangan/create', [LapanganController::class, 'store']);

Route::get('/booking/get', [BookingController::class, 'index']);
Route::post('/booking/create', [BookingController::class, 'store']);
Route::patch('/booking/batal/{id}', [BookingController::class, 'batal']);