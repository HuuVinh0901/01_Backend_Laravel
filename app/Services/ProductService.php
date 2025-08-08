<?php

namespace App\Services;

use App\Repositories\Interfaces\ProductRepositoryInterface;

class ProductService
{
    protected $productRepository;

    public function __construct(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }
    public function searchProducts($keyword = null)
    {
        $products = $this->productRepository->searchProducts($keyword);
        return $products;
    }
}
