<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SatelliteController;
use App\Http\Controllers\PlanetController;
use App\Http\Controllers\MainController;

Route::get('/', [MainController::class, 'index']);

// Route::resource('planets', PlanetController::class);
// Route::resource('satellites', SatelliteController::class);

Route::get('/planets/{planet}', [PlanetController::class, 'show'])->name('planets.show');
Route::get('/satellites/{satellite}', [SatelliteController::class, 'show'])->name('satellites.show');