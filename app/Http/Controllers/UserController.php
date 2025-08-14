<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use App\Traits\ApiResponseTrait;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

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
        } catch (ModelNotFoundException $e) {
            return $this->error($e->getMessage() ?: 'Người dùng không tồn tại', 404);
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 500);
        }
    }
    public function update(Request $request, string $uuid)
    {
        // Validate, nếu lỗi Laravel tự quăng ValidationException
        $validated = $request->validate([
            'name' => 'string|max:255',
            'user_name' => 'nullable|string|min:3|max:20|unique:users,user_name,' . $uuid . ',uuid',
            'email' => 'nullable|email|unique:users,email,' . $uuid . ',uuid',
        ]);

        try {
            $updatedUser = $this->userService->updateUserByUuid($uuid, $validated);

            return $this->success($updatedUser, 'Cập nhật thành công', 200);
        } catch (\Throwable $e) {
            // Bắt lỗi server hoặc business logic khác
            return $this->error($e->getMessage(), 500);
        }
    }


    public function getTopBuyersBySpent(Request $request)
    {
        try {
            $keyword = $request->query('keyword', null);
            $limit = (int) $request->query('limit', 10); // mặc định 10 nếu muốn

            $topBuyers = $this->userService->getTopBuyersBySpent($limit, $keyword);

            return $this->success($topBuyers, 'Thành công', 200);
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 500);
        }
    }

    public function getTopBuyersByQuantity(Request $request)
    {
        try {
            $keyword = $request->query('keyword', null);
            $limit = (int) $request->query('limit', 10);

            $topBuyers = $this->userService->getTopBuyersByQuantity($limit, $keyword);

            return $this->success($topBuyers, 'Thành công', 200);
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 500);
        }
    }
}
