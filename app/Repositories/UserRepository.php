<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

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
    public function searchUsers($keyword = null): LengthAwarePaginator
    {
        $query = User::query();

        if ($keyword) {
            $query->where('name', 'like', "%$keyword%")
                ->orWhere('user_name', 'like', "%$keyword%")
                ->orWhere('email', 'like', "%$keyword%");
        }
        //Sắp xếp tên
        $query->orderBy('name', 'asc');

        $users = $query->paginate(10);

        // Gắn lại định dạng từng user
        $users->getCollection()->transform(function ($user) {
            return [
                'uuid' => $user->uuid,
                'name' => $user->name,
                'user_name' => $user->user_name,
                'email' => $user->email,
                'role'=>$user->roles
            ];
        });

        return $users;
    }

    public function findWithRolesByUuid(string $uuid): ?User
    {
        return User::with('roles')->where('uuid', $uuid)->first();
    }
    // 1. Lấy top user mua nhiều đơn hàng nhất (tính theo số lượng sản phẩm đã mua)
    public function getTopBuyersByQuantity(int $limit = 10, ?string $keyword = null): Collection
    {
        $query = User::select('users.id', 'users.name', 'users.email','users.uuid')
            ->join('orders', 'users.id', '=', 'orders.user_id')
            ->join('order_details', 'orders.id', '=', 'order_details.order_id')
            ->groupBy('users.id', 'users.name', 'users.email','users.uuid')
            ->selectRaw('SUM(order_details.quantity) as total_quantity');

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('users.name', 'like', "%{$keyword}%")
                    ->orWhere('users.user_name', 'like', "%{$keyword}%")
                    ->orWhere('users.email', 'like', "%{$keyword}%");
            });
        }

        return $query->orderByDesc('total_quantity')
            ->limit($limit)
            ->get();
    }

    // 2. Lấy top user mua nhiều tiền nhất (tính theo tổng tiền đã chi)


    public function getTopBuyersBySpent(int $limit = 10, ?string $keyword = null): Collection
    {
        $query = User::select('users.id', 'users.name', 'users.email','users.uuid')
            ->join('orders', 'users.id', '=', 'orders.user_id')
            ->join('order_details', 'orders.id', '=', 'order_details.order_id')
            ->groupBy('users.id', 'users.name', 'users.email','users.uuid')
            ->selectRaw('SUM(order_details.subtotal) as total_spent');

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('users.name', 'like', "%{$keyword}%")
                    ->orWhere('users.user_name', 'like', "%{$keyword}%")
                    ->orWhere('users.email', 'like', "%{$keyword}%");
            });
        }

        return $query->orderByDesc('total_spent')
            ->limit($limit)
            ->get();
    }
}
