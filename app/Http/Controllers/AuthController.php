<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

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
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'is_remember' => 'nullable|boolean',
        ]);

        try {
            $result = $this->authService->login(
                $request->only('email', 'password'),
                $request->boolean('is_remember')
            );

            return $this->success($result, 'Đăng nhập thành công');
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 401);
        }
    }
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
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
            // currentAccessToken() trả về một 
            // instance của PersonalAccessToken, đối tượng này có method delete()
            $request->user()->currentAccessToken()->delete();

            return $this->success('Đăng xuất thành công');
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 404);
        }
    }
}
