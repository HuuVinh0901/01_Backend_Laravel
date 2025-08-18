<?php

namespace App\Repositories;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\User;
use App\Repositories\Interfaces\CartRepositoryInterface;

class CartRepository extends BaseRepository implements CartRepositoryInterface
{
    public function getModel(): string
    {
        return Cart::class;
    }
    /**
     * Lấy giỏ hàng của người dùng dựa trên UUID.
     *
     * @param string $userId
     * @return \App\Models\Cart|null
     */
    public function findByUserId(int $userId)
    {
        return Cart::where('user_id', $userId)->firstOrFail();
    }
    /**
     * Lấy cart item theo ID và user
     */
    public function findItemByIdAndUser(int $cartItemId, int $userId)
    {
        return CartItem::where('id', $cartItemId)
            ->whereHas('cart', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->first(); // <- not firstOrFail
    }
    /**
     * Xóa cart item theo model
     */
    public function deleteItem(CartItem $cartItem)
    {
        return $cartItem->delete();
    }
}
