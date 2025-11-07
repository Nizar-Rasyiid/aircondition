<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AirQualityController;

// Endpoints for Air Quality service
Route::post('/air/update', [AirQualityController::class, 'updateStatus']);
Route::get('/air/display', [AirQualityController::class, 'getDisplayData']);
Route::match(['get','post'], '/air/set-manual', [AirQualityController::class, 'setManual']);


