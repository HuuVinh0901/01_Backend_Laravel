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
        $user->loadMissing('role.permissions');


        $permissionList = explode('|', $permissions);

        foreach ($permissionList as $permission) {
            $permission = trim($permission);

            // Kiểm tra quyền loại .self
            if (str_ends_with($permission, '.self')) {
                // Nếu người dùng có quyền .self
                if ($user->hasPermission($permission)) {
                    $routeUuid = $request->route('uuid');

                    // Nếu có uuid trên route, kiểm tra xem có khớp với uuid của user không
                    if ($routeUuid && $user->uuid === $routeUuid) {
                        return $next($request);
                    }
                    // Trường hợp không có uuid trên route (ví dụ: /me)
                    else if (!$routeUuid) {
                        return $next($request);
                    }
                }
            }
            // Kiểm tra quyền thông thường (không có .self)
            else {
                if ($user->hasPermission($permission)) {
                    return $next($request);
                }
            }
        }

        // Nếu không có quyền nào thỏa mãn, ném lỗi 403
        throw new HttpException(403, 'Bạn không có quyền thực hiện hành động này');
    }
}
