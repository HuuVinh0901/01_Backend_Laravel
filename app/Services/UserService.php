<?php

namespace App\Services;

use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class UserService
{
    protected $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }
    public function getAllUsers($keyword = null)
    {
        return $this->userRepository->searchUsers($keyword);
    }
    public function getUserByUuid(string $uuid): array
    {
        $user = $this->userRepository->findWithRolesByUuid($uuid);

        if (!$user) {
            throw new \Exception('Không tìm thấy người dùng');
        }

        return [
            'id' => $user->id,
            'name' => $user->name,
            'user_name' => $user->user_name,
            'email' => $user->email,
            'roles' => $user->roles->pluck('name')->toArray(),
        ];
    }
    public function deleteUserByUuid(string $uuid): void
    {
        $deleted = $this->userRepository->deleteByUuid($uuid);

        if (!$deleted) {
            throw new \Exception('Không tìm thấy người dùng để xóa');
        }
    }
    public function updateUserByUuid(string $uuid, array $data)
    {
        $user = $this->userRepository->update($uuid, $data);

        if (!$user) {
            throw new NotFoundHttpException('Không tìm thấy user để cập nhật');
        }

        return $user;
    }
    public function getTopBuyers(int $perPage = 10): LengthAwarePaginator
    {
        return $this->userRepository->getTopBuyers($perPage);
    }
    public function getCurrentUser(Request $request)
    {
        // Eager load roles và permissions của role đó
        $user = $request->user()->load('roles.permissions');

        return [
            'uuid' => $user->uuid,
            'user_name'   => $user->user_name,
            'name'        => $user->name,
            'email'       => $user->email,
            'roles'       => $user->roles->pluck('name'),
            'permissions' => $user->roles
                ->flatMap(fn($role) => $role->permissions->pluck('name'))
                ->unique()
                ->values(),
        ];
    }
}
