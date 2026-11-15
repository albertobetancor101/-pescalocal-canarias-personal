<?php

use App\Http\Controllers\Api\SensorController;
use Illuminate\Support\Facades\Route;

// API REST de sensores (prefijo /api añadido automáticamente por Laravel)
Route::get('/sensores', [SensorController::class, 'index'])->name('api.sensores.index');
Route::get('/sensores/{sensor}', [SensorController::class, 'show'])
    ->whereNumber('sensor')->name('api.sensores.show');
Route::get('/sensores/{sensor}/lecturas', [SensorController::class, 'lecturas'])
    ->whereNumber('sensor')->name('api.sensores.lecturas.index');
Route::post('/sensores/{sensor}/lecturas', [SensorController::class, 'guardarLectura'])
    ->whereNumber('sensor')->name('api.sensores.lecturas.store');
