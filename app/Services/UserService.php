<?php

namespace App\Services;

use App\Repositories\Interfaces\UserRepositoryInterface;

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
}
