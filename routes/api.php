<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AIController;
use App\Http\Controllers\ContactController;


Route::post('/chat', [AIController::class, 'chat']);
Route::post('/contact', [ContactController::class, 'submit']);
Route::get('/hotels', [HotelController::class, 'index']);
Route::get('/hotels/{id}', [HotelController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/bookings', [BookingController::class, 'store']);
    
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});