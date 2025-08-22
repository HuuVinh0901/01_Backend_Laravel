<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use App\Traits\ApiResponseTrait;
use Illuminate\Auth\Events\Logout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    use ApiResponseTrait;
    protected $authService;


    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'is_remember' => 'nullable|boolean',
        ]);
        Log::info($credentials);
        // [LOGIC_LOGIN_API]
        // Auth::attempt() sẽ tự động mã hóa mật khẩu, so sánh với DB,
        // và kích hoạt sự kiện Login nếu thành công. 
        // Đây là cách làm chuẩn mực của Laravel để xác thực.
        if (!Auth::attempt($credentials, $request->boolean('is_remember'))) {
            // Đăng nhập thất bại, ném ra ngoại lệ
            throw ValidationException::withMessages([
                'Thông tin đăng nhập không chính xác.',
            ]);
        }

        // Đăng nhập thành công, lấy đối tượng người dùng
        $user = Auth::user();

        // Gọi service để xử lý các tác vụ khác (tạo token, v.v.)
        $result = $this->authService->generateLoginResponse($user);

        return $this->success($result, 'Đăng nhập thành công');
    }
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[\pL\s]+$/u', 
            ],
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role_id' => 'required|exists:roles,id',
            'user_name' => 'required|string|unique:users',
        ]);

        try {
            $user = $this->authService->register($validated);

            return $this->success($user, 'Đăng ký thành công', 201);
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 500);
        }
    }
    public function logout(Request $request)
    {
        try {

            // [LOGIC_LOGOUT_API]
            // Đăng xuất trong API không dùng Auth::logout() vì nó dành cho session.
            // Thay vào đó, chúng ta chỉ cần xóa token hiện tại.
            $request->user()->currentAccessToken()->delete();

            // Vì việc xóa token không tự kích hoạt sự kiện Logout, 
            // chúng ta gọi nó thủ công để listener ghi log hoạt động.
            event(new Logout('sanctum', $request->user()));
            return $this->success('Đăng xuất thành công');
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 404);
        }
    }
}
