<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

class EnsureIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth('sanctum')->check()) {
            throw new AuthenticationException('Chưa đăng nhập');
        }

        /** @var \App\Models\User $user */
        $user = auth('sanctum')->user();

        // Load quan hệ roles thủ công nếu cần
        $user->loadMissing('roles');

        // Log để debug
        logger('User info: ' . json_encode([
            'username' => $user->username,
            'roles' => $user->roles->pluck('name'),
        ]));

        // Kiểm tra vai trò
        if (!$user->hasRole('Admin')) {
            throw new HttpException(403, 'Chỉ admin mới có quyền truy cập');
        }

        return $next($request);
    }
}
