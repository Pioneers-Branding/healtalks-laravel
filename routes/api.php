<?php

use App\Http\Controllers\BookingApiController;
use Illuminate\Support\Facades\Route;

/* Used by public/assets/js/app.js. No sessions or cookies here. */
Route::controller(BookingApiController::class)->group(function () {
    Route::get('/slots', 'slots')->middleware('throttle:slots');
    Route::post('/book', 'book')->middleware('throttle:book');
    Route::post('/verify', 'verify')->middleware('throttle:book');
    Route::post('/webhook', 'webhook');
});
