<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    public function getModel(): string
    {
        return User::class;
    }
    public function findByEmail(string $email): ?User
    {
        return User::with('roles')->where('email', $email)->first();
    }
    public function searchUsers($keyword = null)
    {
        $query = User::query();

        if ($keyword) {
            $query->where('name', 'like', "%$keyword%")
                ->orWhere('user_name', 'like', "%$keyword%")
                ->orWhere('email', 'like', "%$keyword%");
        }

        $users = $query->paginate(10);

        return [
            'total' => $users->total(),
            'per_page' => $users->perPage(),
            'data' => $users->map(function ($user) {
                return [
                    'name' => $user->name,
                    'user_name' => $user->user_name,
                    'email' => $user->email,
                ];
            }),
        ];
    }
    public function findWithRolesByUuid(string $uuid): ?User
    {
        return User::with('roles')->where('uuid', $uuid)->first();
    }
}
