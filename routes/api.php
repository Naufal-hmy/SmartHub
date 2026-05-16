<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CheckInController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EquipmentApiController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/equipments', [EquipmentApiController::class, 'index']);
    Route::post('/check-in/{id}', [CheckInController::class, 'checkIn']);
    Route::post('/check-out/{id}', [CheckInController::class, 'checkOut']);
    Route::post('/logout', [AuthController::class, 'logout']);
});
