<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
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

            // Nếu là .self thì kiểm tra uuid route
            if (str_ends_with($permission, '.self')) {
                $basePermission = str_replace('.self', '', $permission);

                if ($user->hasPermission($basePermission)) {
                    // So sánh uuid route với uuid user
                    $routeUuid = $request->route('uuid');
                    if ($user->uuid === $routeUuid) {
                        return $next($request);
                    }
                }
            } else {
                // Nếu có permission bình thường thì cho qua
                if ($user->hasPermission($permission)) {
                    return $next($request);
                }
            }
        }

        throw new HttpException(403, 'Bạn không có quyền thực hiện hành động này');
    }
}
