<?php

use Illuminate\Support\Facades\Route;

Route::group(['middleware' => 'throttle:5,1'], function () {
    Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register']);
    Route::post('/login',    [\App\Http\Controllers\AuthController::class, 'login']);

    Route::group(['middleware' => 'auth:api'], function () {
        Route::post('/files',        [\App\Http\Controllers\FileController::class, 'store']);
        Route::post('/logout',       [\App\Http\Controllers\AuthController::class, 'logout']);
        Route::get('/files',         [\App\Http\Controllers\FileController::class, 'index']);
        Route::get('/files/{id}',    [\App\Http\Controllers\FileController::class, 'show']);
        Route::delete('/files/{id}', [\App\Http\Controllers\FileController::class, 'destroy']);
    });
});
