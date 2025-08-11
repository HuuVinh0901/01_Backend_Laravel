<?php

namespace App\Services;

use App\Repositories\Interfaces\OrderRepositoryInterface;
use App\Repositories\Interfaces\ProductRepositoryInterface;

class OrderService
{
    protected $orderRepository;
    protected $productRepository;

    public function __construct(OrderRepositoryInterface $orderRepository, ProductRepositoryInterface $productRepository)
    {
        $this->orderRepository = $orderRepository;
        $this->productRepository = $productRepository;
    }
    public function getAllOrders()
    {
        return $this->orderRepository->getAllWithDetails(10);
    }
    public function getTopSellingProducts(int $limit = 10, ?string $keyword = null)
    {
        return $this->orderRepository->getTopSellingProducts($limit, $keyword);
    }
    public function getLeastSellingProducts(int $limit = 10, ?string $keyword = null)
    {
        return $this->orderRepository->getLeastSellingProducts($limit, $keyword);
    }
}
