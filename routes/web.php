<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WebAuthController;
use App\Http\Controllers\DashboardController;

Route::get('/login', [WebAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [WebAuthController::class, 'login']);
Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::resource('equipments', EquipmentController::class);
    Route::resource('bookings', BookingController::class);
    Route::post('/bookings/{booking}/approve', [BookingController::class, 'approve'])->name('bookings.approve');
    Route::post('/bookings/{booking}/reject', [BookingController::class, 'reject'])->name('bookings.reject');
    Route::resource('users', UserController::class);

    // Dashboard & Check-in Routes
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::post('/check-in/{id}', [\App\Http\Controllers\Api\CheckInController::class, 'checkIn']);
    Route::post('/check-out/{id}', [\App\Http\Controllers\Api\CheckInController::class, 'checkOut']);

    Route::get('/', function () {
        return redirect()->route('equipments.index');
    });
});
