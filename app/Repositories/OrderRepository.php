<?php

namespace App\Repositories;

use App\Models\Orders;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use Illuminate\Support\Facades\DB;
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
    public function getTopSellingProducts(int $limit = 10)
    {
        return DB::table('order_details')
            ->select('products.id', 'products.product_name', 'products.price', DB::raw('SUM(order_details.quantity) as total_quantity'))
            ->join('products', 'products.id', '=', 'order_details.product_id')
            ->groupBy('products.id', 'products.product_name', 'products.price')
            ->orderByDesc('total_quantity')
            ->limit($limit)
            ->get();
    }
}
