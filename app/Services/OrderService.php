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
        return $this->orderRepository->getAllWithDetails();
    }
    public function getTopSellingProducts(int $limit = 10)
    {
        return $this->orderRepository->getTopSellingProducts($limit);
    }
}
