<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::group([], function () {
    // Đăng nhập
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    //ĐÃ ĐĂNG NHẬP
    Route::middleware('auth:sanctum')->group(function () {
        //Đăng xuất
        Route::post('/logout', [AuthController::class, 'logout']);
        // Chỉ admin được tạo user
        Route::post('/register', [AuthController::class, 'register'])
            ->middleware('permission:user.create');

        // Xóa user (admin hoặc chính mình)
        Route::delete('/users/{uuid}', [UserController::class, 'destroy'])
            ->middleware('permission:user.delete|user.delete.self');

        Route::get('/me', [UserController::class, 'me'])
            ->middleware('permission:user.view.self');
        // Sửa user (admin hoặc chính mình)
        Route::put('/users/{uuid}', [UserController::class, 'update'])
            ->middleware('permission:user.update|user.update.self');

        // Xem danh sách order (chỉ admin/manager)
        Route::get('/orders', [OrdersController::class, 'index'])
            ->middleware('permission:order.view');

        // Top người mua (admin/manager)
        Route::get('/top-buyers', [UserController::class, 'topBuyers'])
            ->middleware('permission:statistic.view');
        //Top sản phẩm bán chạy (admin/manager)
        Route::get('/top-selling-products', [OrdersController::class, 'topSellingProducts'])
            ->middleware('permission:statistic.view');;
        // Ai cũng được
        Route::get('/user', fn(Request $request) => $request->user());
        Route::get('/users', [UserController::class, 'index'])
            ->middleware('permission:user.index');
        Route::get('/users/{uuid}', [UserController::class, 'show'])
            ->middleware('permission:user.view|user.view.self');
        Route::get('/products', [ProductController::class, 'index'])
            ->middleware('permission:product.index');
    });
});
