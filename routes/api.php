<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::group([], function () {
    // Route để đăng nhập
    Route::post('/login', [AuthController::class, 'login']);

    // Route để lấy thông tin user đã đăng nhập
    Route::get('/user', function (Request $request) {
        return $request->user();
    })->middleware('auth:sanctum');
});
