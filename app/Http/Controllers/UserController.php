<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class UserController extends Controller
{
    use ApiResponseTrait;
    protected $userService;


    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }
    public function index(Request $request)
    {
        try {
            $result = $this->userService->getAllUsers($request->keyword);

            return $this->success($result, 'Thành công');
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 501);
        }
    }
    public function show(string $uuid)
    {
        try {
            $user = $this->userService->getUserByUuid($uuid);
            return $this->success($user, 'Lấy thông tin người dùng thành công');
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 404);
        }
    }
    public function me(Request $request)
    {
        try {
            $user = $this->userService->getCurrentUser($request);
            return $this->success($user, 'Lấy thông tin người dùng thành công');
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 404);
        }
    }
    
    public function destroy(string $uuid)
    {
        try {
            $this->userService->deleteUserByUuid($uuid);
            return $this->success(null, 'Xóa người dùng thành công');
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 500);
        }
    }
    public function update(Request $request, string $uuid)
    {
        logger('User info: ' . json_encode([
            $request,
        ]));
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'nullable|string|min:3|max:20|unique:users,username,' . $uuid . ',uuid',
            'email'    => 'nullable|email|unique:users,email,' . $uuid . ',uuid',
            'password' => 'nullable|string|min:6|max:20|regex:/[A-Z]/',
        ]);
        try {
            $updatedUser = $this->userService->updateUserByUuid($uuid, $validated);

            return $this->success($updatedUser, 'Cập nhật thành công', 200);
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 500);
        }
    }
    public function topBuyers(Request $request)
    {
        try {
            $perPage = $request->query('per_page', 10);
            $topBuyers = $this->userService->getTopBuyers($perPage);

            return $this->success($topBuyers, 'Thành công', 200);
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 500);
        }
    }
}
