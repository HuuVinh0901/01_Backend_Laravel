<?php

namespace App\Repositories\Interfaces;

use App\Models\CartItem;
use App\Repositories\Interfaces\IBaseRepository;

interface CartRepositoryInterface extends IBaseRepository
{
    public function findByUserId(int $userId);
    public function findItemByIdAndUser(int $cartItemId, int $userId);
    public function deleteItem(CartItem $cartItem);
}