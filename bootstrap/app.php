<?php

use App\Http\Middleware\CheckPermission;
use App\Http\Middleware\EnsureIsAdmin;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            // 'admin' => EnsureIsAdmin::class,
            // 'ownerOrAdmin' => EnsureIsAdmin::class,
            'permission' => CheckPermission::class
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (AuthenticationException $e, $request) {
            return response()->json([
                'status' => 401,
                'message' => $e->getMessage(),
                'result' => null,
            ], 401);
        });
        $exceptions->render(function (ValidationException $e, $request) {
            return response()->json([
                'status' => 422,
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $e->errors(),
                'result' => null,
            ], 422);
        });
        $exceptions->render(function (HttpException $e, $request) {
            return response()->json([
                'status' => $e->getStatusCode(),
                'message' => $e->getMessage() ?: 'Error',
                'result' => null,
            ], $e->getStatusCode());
        });
    })->create();
