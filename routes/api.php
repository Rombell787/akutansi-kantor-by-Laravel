<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::get('/keuangan', [App\Http\Controllers\Api\KeuanganController::class, 'index']);
Route::post('/keuangan', [App\Http\Controllers\Api\KeuanganController::class, 'store']);
