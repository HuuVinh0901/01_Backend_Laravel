<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\EnsureIsAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::group([], function () {
    // Route để đăng nhập
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    //Đăng kí
    Route::middleware(['auth:sanctum', EnsureIsAdmin::class])->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
    });
    Route::middleware('auth:sanctum')->group(function () {
        // Lấy thông tin user đã đăng nhập
        Route::get('/user', function (Request $request) {
            return $request->user();
        });

        // Danh sách user 
        Route::get('/users', [UserController::class, 'index']);
        //Chi tiết 1 user
        Route::get('/users/{uuid}', [UserController::class, 'show']);
    });;
});
