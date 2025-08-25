<?php

namespace App\Repositories;

use App\Models\Orders;
use App\Models\ProductAttributeValue;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use Illuminate\Support\Facades\DB;

class OrderRepository extends BaseRepository implements OrderRepositoryInterface
{
    public function getModel(): string
    {
        return Orders::class;
    }
    public function getAllWithDetails(int $perPage = 10, ?string $keyword = null)
    {
        $orders = Orders::select('id', 'order_code', 'total_amount', 'address', 'user_id', 'created_at')
            ->with([
                'user:id,name',
                'orderDetails' => function ($query) {
                    $query->select('id', 'order_id', 'product_id', 'quantity', 'unit_price', 'subtotal');
                },
                'orderDetails.product:id,product_name,image'
            ])
            ->when($keyword, function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('order_code', 'like', "%{$keyword}%")
                        ->orWhereHas('user', function ($q2) use ($keyword) {
                            $q2->where('name', 'like', "%{$keyword}%");
                        });
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return $orders;
    }
    public function getMyOrdersWithDetails(int $userId, int $perPage = 10, ?string $keyword = null)
    {
        return Orders::select('id', 'order_code', 'total_amount', 'address', 'user_id', 'created_at')
            ->where('user_id', $userId)
            ->with([
                'orderDetails:id,order_id,product_id,quantity,unit_price,subtotal',
                'orderDetails.product:id,product_name,image',
            ])
            ->when($keyword, function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('order_code', 'like', "%{$keyword}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }



    /**
     * Lấy top sản phẩm bán chạy kèm theo thuộc tính động
     * @param int $limit
     * @param string|null $keyword
     * @return \Illuminate\Support\Collection
     */
    public function getTopSellingProducts(int $limit = 10, ?string $keyword = null)
    {
        $query = DB::table('order_details')
            ->select(
                'products.id',
                'products.product_name',
                'products.price',
                'products.quantity',
                'categories.category_name',
                'products.uuid',
                DB::raw('SUM(order_details.quantity) as total_sales')
            )
            ->join('products', 'products.id', '=', 'order_details.product_id')
            ->join('categories', 'categories.id', '=', 'products.category_id');

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('products.product_name', 'like', "%{$keyword}%")
                    ->orWhere('categories.category_name', 'like', "%{$keyword}%");
            });
        }

        return $query
            ->groupBy(
                'products.id',
                'products.product_name',
                'products.price',
                'products.quantity',
                'categories.category_name',
                'products.uuid'
            )
            ->orderByDesc('total_sales')
            ->limit($limit)
            ->get();
    }

    public function getLeastSellingProducts(int $limit = 10, ?string $keyword = null)
    {
        $query = DB::table('order_details')
            ->select(
                'products.id',
                'products.product_name',
                'products.price',
                'products.quantity',
                'categories.category_name',
                'products.uuid',
                DB::raw('SUM(order_details.quantity) as total_sales')
            )
            ->join('products', 'products.id', '=', 'order_details.product_id')
            ->join('categories', 'categories.id', '=', 'products.category_id');

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('products.product_name', 'like', "%{$keyword}%")
                    ->orWhere('categories.category_name', 'like', "%{$keyword}%");
            });
        }

        return $query
            ->groupBy(
                'products.id',
                'products.product_name',
                'products.price',
                'products.quantity',
                'categories.category_name',
                'products.uuid'
            )
            ->orderBy('total_sales')
            ->limit($limit)
            ->get();
    }
}
