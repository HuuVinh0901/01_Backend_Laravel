<?php

namespace App\Repositories;

use App\Models\OrderDetails;
use App\Models\Orders;
use App\Repositories\Interfaces\OrderDetailRepositoryInterface;
use Illuminate\Support\Facades\DB;

class OrderDetailRepository extends BaseRepository implements OrderDetailRepositoryInterface
{
    public function getModel(): string
    {
        return OrderDetails::class;
    }
}
