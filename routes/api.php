<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\EnsureIsAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::group([], function () {
    // Đăng nhập
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    // QUYỀN ADMIN
    Route::middleware(['auth:sanctum', EnsureIsAdmin::class])->group(function () {
        //Đăng kí
        Route::post('/register', [AuthController::class, 'register']);
        //Xóa user
        Route::delete('/users/{uuid}', [UserController::class, 'destroy']);
    });
    //ĐÃ ĐĂNG NHẬP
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
