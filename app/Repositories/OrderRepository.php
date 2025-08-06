<?php

namespace App\Repositories;

use App\Models\Orders;
use App\Repositories\Interfaces\OrderRepositoryInterface;

class OrderRepository extends BaseRepository implements OrderRepositoryInterface
{
    public function getModel(): string
    {
        return Orders::class;
    }
    public function getAllWithDetails()
    {
        return Orders::with('orderDetails')->get();
    }
}
