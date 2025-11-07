<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Air Quality Display
Route::get('/air', function () {
    return view('air-quality');
});
