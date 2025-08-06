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
    public function destroy(string $uuid)
    {
        try {
            $this->userService->deleteUserByUuid($uuid);
            return $this->success(null, 'Xóa người dùng thành công');
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 500);
        }
    }
}
