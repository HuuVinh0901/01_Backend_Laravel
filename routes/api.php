<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RoleController;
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

        //USER
        // Chỉ admin được tạo user
        Route::post('/register', [AuthController::class, 'register'])
            ->middleware('permission:user.create');
        // Xóa user (admin hoặc chính mình)
        Route::delete('/users/{uuid}', [UserController::class, 'destroy'])
            ->middleware('permission:user.delete|user.delete.self');
        // Thông tin chính mình (CHính mình)
        Route::get('/me', [UserController::class, 'me'])
            ->middleware('permission:user.view.self');
        // Sửa user (admin hoặc chính mình)
        Route::put('/users/{uuid}', [UserController::class, 'update'])
            ->middleware('permission:user.update|user.update.self');
        // Xem thông tin user (Admin, Manager, Member)
        Route::get('/users', [UserController::class, 'index'])
            ->middleware('permission:user.index');
        Route::get('/users/{uuid}', [UserController::class, 'show'])
            ->middleware('permission:user.view');
        Route::get('/user', fn(Request $request) => $request->user());

        //SẢN PHẨM
        Route::get('/products', [ProductController::class, 'index'])
            ->middleware('permission:product.index');
        Route::put('/products/{uuid}', [ProductController::class, 'update'])
            ->middleware('permission:product.update');
        Route::delete('/products/{uuid}', [ProductController::class, 'destroy'])
            ->middleware('permission:product.delete');
        Route::get('/products/{uuid}', [ProductController::class, 'getProductDetails'])
            ->middleware('permission:product.index');
        Route::post('/products', [ProductController::class, 'store'])
            ->middleware('permission:product.create');
        // ORDER
        // Xem danh sách order (chỉ admin/manager)
        Route::get('/orders', [OrdersController::class, 'index'])
            ->middleware('permission:order.view');
        Route::post('/orders', [OrdersController::class, 'store'])
            ->middleware('permission:order.create.self');
        //DANH MỤC
        Route::get('/categories', [CategoryController::class, 'index'])
            ->middleware('permission:product.create');
        Route::get('/my-orders', [OrdersController::class, 'show'])
            ->middleware('permission:order.view.self');
        Route::get('/categories/{id}/attributes', [CategoryController::class, 'getAttributesByCategory'])
            ->middleware('permission:product.create');
        //GIỎ HÀNG
        Route::get('/carts', [CartController::class, 'show'])
            ->middleware('permission:cart.view.self');
        Route::post('/carts', [CartController::class, 'store'])
            ->middleware('permission:cart.create.self');
        Route::delete('/cart/items/{cartItemId}', [CartController::class, 'destroy'])
            ->middleware('permission:cart.delete.self');
        //THỐNG KÊ
        // Top người mua (admin/manager)
        Route::get('/top-purchases', [UserController::class, 'getTopBuyersByQuantity'])
            ->middleware('permission:statistic.view');
        Route::get('/top-spent', [UserController::class, 'getTopBuyersBySpent'])
            ->middleware('permission:statistic.view');
        //Top sản phẩm bán chạy (admin/manager)
        Route::get('/top-selling-products', [OrdersController::class, 'topSellingProducts'])
            ->middleware('permission:statistic.view');
        Route::get('/least-selling-products', [OrdersController::class, 'getLeastSellingProducts'])
            ->middleware('permission:statistic.view');
        // LOG
        Route::get('/logs', [ActivityLogController::class, 'index'])
            ->middleware('permission:statistic.view');
        //ROLE
        Route::get('/roles', [RoleController::class, 'index'])
            ->middleware('permission:user.create');
    });
});
