<?php

use Illuminate\Support\Facades\Route;
// routes/web.php
Route::resource('equipments', EquipmentController::class);

// routes/api.php
Route::post('/check-in/{id}', [CheckInController::class, 'checkIn'])
     ->middleware('auth:sanctum'); // Keamanan berbasis token [cite: 39, 74]

Route::get('/', function () {
    return view('welcome');
});
