<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\EnsureIsAdmin;
use App\Http\Middleware\EnsureOwnerOrAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::group([], function () {
    // Đăng nhập
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    //ĐÃ ĐĂNG NHẬP
    Route::middleware('auth:sanctum')->group(function () {

        // chỉ admin
        Route::middleware(EnsureIsAdmin::class)->group(function () {
            Route::post('/register', [AuthController::class, 'register']);
            Route::delete('/users/{uuid}', [UserController::class, 'destroy']);
            Route::get('/orders', [OrdersController::class, 'index']);
            Route::get('/top-buyers', [UserController::class, 'topBuyers']);
        });

        // admin hoặc chính mình
        Route::middleware(EnsureOwnerOrAdmin::class)->group(function () {
            Route::put('/users/{uuid}', [UserController::class, 'update']);
        });

        // tất cả user
        Route::get('/user', fn(Request $request) => $request->user());
        Route::get('/users', [UserController::class, 'index']);
        Route::get('/users/{uuid}', [UserController::class, 'show']);
        Route::get('/products', [ProductController::class, 'index']);
    });
});
