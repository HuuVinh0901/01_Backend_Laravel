<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

class EnsureOwnerOrAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth('sanctum')->check()) {
            throw new AuthenticationException('Chưa đăng nhập');
        }

        /** @var \App\Models\User $user */
        $user = auth('sanctum')->user();
        $user->loadMissing('roles');

        logger('User info: ' . json_encode([
            'username' => $user->username,
            'roles' => $user->roles->pluck('name'),
        ]));

        $routeUuid = $request->route('uuid'); 
        // Nếu là admin thì cho qua
        if ($user->hasRole('Admin')) {
            return $next($request);
        }

        // Nếu không phải admin, kiểm tra chính chủ
        if ($user->uuid !== $routeUuid) {
            throw new HttpException(403, 'Bạn không có quyền sửa thông tin người khác');
        }

        return $next($request);
    }
}
