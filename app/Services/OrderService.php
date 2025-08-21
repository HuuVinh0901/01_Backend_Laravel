<?php

namespace App\Services;

use App\Repositories\Interfaces\OrderRepositoryInterface;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Repositories\OrderDetailRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderService
{
    protected $orderRepository;
    protected $productRepository;
    protected $orderDetailRepository;

    public function __construct(OrderRepositoryInterface $orderRepository, ProductRepositoryInterface $productRepository, OrderDetailRepository $orderDetailRepository)
    {
        $this->orderRepository = $orderRepository;
        $this->productRepository = $productRepository;
        $this->orderDetailRepository = $orderDetailRepository;
    }
    public function getAllOrders(int $perPage = 10, ?string $keyword = null)
    {
        return $this->orderRepository->getAllWithDetails($perPage, $keyword);
    }
    public function getMyOrders(int $userId, int $perPage = 10, ?string $keyword = null)
    {
        return $this->orderRepository->getMyOrdersWithDetails($userId, $perPage, $keyword);
    }
    public function getTopSellingProducts(int $limit = 10, ?string $keyword = null)
    {
        return $this->orderRepository->getTopSellingProducts($limit, $keyword);
    }
    public function getLeastSellingProducts(int $limit = 10, ?string $keyword = null)
    {
        return $this->orderRepository->getLeastSellingProducts($limit, $keyword);
    }
    public function createOrderWithDetails(array $data)
    {
        return DB::transaction(function () use ($data) {
            // Tính tổng tiền
            $totalAmount = collect($data['products'])
                ->reduce(fn($carry, $item) => $carry + ($item['unit_price'] * $item['quantity']), 0);
            // Tạo đơn hàng
            $order = $this->orderRepository->create([
                'user_id' => $data['user_id'],
                'address' => $data['address'],
                'phone' => $data['phone'],
                'total_amount' => $totalAmount
            ]);
            // Tạo các order detail
            foreach ($data['products'] as $product) {
                $product_id = $this->productRepository->getIdByUuid($product['uuid']);
                $this->orderDetailRepository->create([
                    'order_id' => $order->id,
                    'product_id' => $product_id,
                    'quantity' => $product['quantity'],
                    'unit_price' => $product['unit_price'],
                    'subtotal' => $product['unit_price'] * $product['quantity'],
                ]);
                // Giảm số lượng tồn kho
                $this->productRepository->decrementQuantity($product_id, $product['quantity']);
            }

            return $order->load('orderDetails');
        });
    }
}
