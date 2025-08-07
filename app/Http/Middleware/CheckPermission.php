<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $permissions): mixed
    {
        if (!auth('sanctum')->check()) {
            throw new AuthenticationException('Chưa đăng nhập');
        }

        /** @var \App\Models\User $user */
        $user = auth('sanctum')->user();
        $user->loadMissing('roles.permissions');

        $permissionList = explode('|', $permissions);

        foreach ($permissionList as $permission) {
            $permission = trim($permission);

            // Nếu là quyền kiểu .self
            if (str_ends_with($permission, '.self')) {
                // Kiểm tra đúng tên quyền trong DB là có .self luôn!
                if ($user->hasPermission($permission)) {
                    $routeUuid = $request->route('uuid');

                    // Nếu route có uuid, kiểm tra trùng với uuid user
                    if ($routeUuid) {
                        if ($user->uuid === $routeUuid) {
                            return $next($request);
                        }
                    } else {
                        // Nếu không có uuid (ví dụ /me)
                        return $next($request);
                    }
                }
            } else {
                // Quyền thông thường (không có .self)
                if ($user->hasPermission($permission)) {
                    return $next($request);
                }
            }
        }

        throw new HttpException(403, 'Bạn không có quyền thực hiện hành động này');
    }
}
