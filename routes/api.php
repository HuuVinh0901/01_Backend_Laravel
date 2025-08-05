<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::group([], function () {
    // Route để đăng nhập
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        // Lấy thông tin user đã đăng nhập
        Route::get('/user', function (Request $request) {
            return $request->user();
        });

        // Danh sách user 
        Route::get('/users', [UserController::class, 'index']);
    });;
});
