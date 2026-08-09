<?php

use App\Http\Controllers\Api\CourierController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Courier Master Data API Routes
Route::apiResource('couriers', CourierController::class);
