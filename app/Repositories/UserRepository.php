<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;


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
    public function getTopBuyers(int $perPage = 10): LengthAwarePaginator
    {
        return User::select('users.id', 'users.name', 'users.email')
            ->join('orders', 'users.id', '=', 'orders.user_id')
            ->join('order_details', 'orders.id', '=', 'order_details.order_id')
            ->groupBy('users.id', 'users.name', 'users.email')
            ->selectRaw('SUM(order_details.quantity) as total_quantity')
            ->selectRaw('SUM(order_details.subtotal) as total_spent')
            ->orderByDesc('total_spent')
            ->paginate($perPage);
    }
}
