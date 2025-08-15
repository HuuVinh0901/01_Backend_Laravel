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
    public function getAllWithDetails(int $perPage = 10)
    {
        $orders = Orders::select('id', 'order_code', 'total_amount', 'address', 'user_id', 'created_at')
            ->with([
                'user:id,name',
                'orderDetails' => function ($query) {
                    $query->select('id', 'order_id', 'product_id', 'quantity', 'unit_price', 'subtotal');
                },
                'orderDetails.product:id,product_name,image'
            ])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        $orders->getCollection()->transform(function ($order) {
            $order->orderDetails->transform(function ($detail) {
                if ($detail->product) {
                    // Kiểm tra nếu image đã là URL thì giữ nguyên, nếu chưa thì thêm asset()
                    $detail->product->image = $detail->product->image
                        ? (filter_var($detail->product->image, FILTER_VALIDATE_URL)
                            ? $detail->product->image
                            : asset('storage/products/' . $detail->product->image))
                        : asset('images/default-product.png');
                }
                return $detail;
            });
            return $order;
        });

        return $orders;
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
                'categories.category_name'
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
                'categories.category_name'
            )
            ->orderBy('total_sales')
            ->limit($limit)
            ->get();
    }
    
}
