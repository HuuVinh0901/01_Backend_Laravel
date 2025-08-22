<?php

namespace App\Services;

use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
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
    public function deleteUserByUuid(string $uuid): bool
    {
        $user = $this->userRepository->findByUuid($uuid);

        if (!$user) return false;
        return $this->userRepository->deleteByUuid($uuid);
    }
    public function updateUserByUuid(string $uuid, array $data)
    {
        return DB::transaction(function () use ($uuid, $data) {
            $user = $this->userRepository->updateByUuid($uuid, $data);
            if (!$user) {
                throw new NotFoundHttpException('Không tìm thấy user để cập nhật');
            }

            return $user;
        });
    }






    public function getTopBuyersBySpent(int $limit = 10, ?string $keyword = null)
    {
        return $this->userRepository->getTopBuyersBySpent($limit, $keyword);
    }

    public function getTopBuyersByQuantity(int $limit = 10, ?string $keyword = null)
    {
        return $this->userRepository->getTopBuyersByQuantity($limit, $keyword);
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
