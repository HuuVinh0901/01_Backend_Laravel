<?php

namespace App\Services;

use App\Repositories\Interfaces\OrderRepositoryInterface;

class OrderService
{
    protected $orderRepository;

    public function __construct(OrderRepositoryInterface $orderRepository)
    {
        $this->orderRepository = $orderRepository;
    }
    public function getAllOrders()
    {
        return $this->orderRepository->getAllWithDetails(10);
    }
    public function getTopSellingProducts(int $limit = 10,?string $keyword = null)
    {
        $products = $this->orderRepository->getTopSellingProducts($limit,$keyword);

        // Map dữ liệu tại đây
        return $products->map(function ($product) {
            return [
                'id' => $product->id,
                'product_name' => $product->product_name,
                'price' => number_format($product->price, 2, '.', ''),
                'quantity' => $product->quantity,
                'category_name' => $product->category_name,
                'total_sales' => $product->total_sales,
                'image' => $product->image
                    ? asset('storage/products/' . $product->image)
                    : asset('images/default-product.png'),
            ];
        });
    }
    public function getLeastSellingProducts(int $limit = 10,?string $keyword = null)
    {
        $products = $this->orderRepository->getLeastSellingProducts($limit,$keyword);

        // Map dữ liệu tại đây
        return $products->map(function ($product) {
            return [
                'id' => $product->id,
                'product_name' => $product->product_name,
                'price' => number_format($product->price, 2, '.', ''),
                'quantity' => $product->quantity,
                'category_name' => $product->category_name,
                'total_sales' => $product->total_sales,
                'image' => $product->image
                    ? asset('storage/products/' . $product->image)
                    : asset('images/default-product.png'),
            ];
        });
    }
}
