<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WcGeminiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::post('/midtrans-callback', [WcGeminiController::class, 'midtransCallback']);
// Rute untuk ESP32 mengecek status pintu
Route::get('/esp32/check', [WcGeminiController::class, 'checkDoorStatus']);