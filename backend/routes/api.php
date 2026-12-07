<?php

use Illuminate\Support\Facades\Route;

Route::prefix('register')->controller(\App\Http\Controllers\AuthController::class)->group(function () {
    Route::post('', 'register');
});

Route::prefix('login')->controller(\App\Http\Controllers\AuthController::class)->group(function () {
    Route::post('', 'login');
});

Route::prefix('logout')->controller(\App\Http\Controllers\AuthController::class)->group(function () {
    Route::post('', 'logout')->middleware('auth:sanctum');
});

Route::prefix('fixtures')->controller(\App\Http\Controllers\FixtureController::class)->group(function () {
    Route::get('', 'getAll');
    Route::get('{fixtureId}', 'getDetails');
});

Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('bookings')->controller(\App\Http\Controllers\BookingController::class)->group(function () {
        Route::post('', 'bookTicket');
        Route::get('', 'getAll');
        Route::get('{bookingId}', 'getDetails');
    });
});

Route::prefix('webhook')->controller(\App\Http\Controllers\WebhookController::class)->group(function () {
    Route::post('payment/paid', 'paymentPaid');
});
