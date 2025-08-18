<?php
namespace App\Repositories\Interfaces;
use App\Repositories\Interfaces\IBaseRepository;

interface OrderRepositoryInterface extends IBaseRepository
{
    public function getAllWithDetails();
    public function getMyOrdersWithDetails(int $userId);
    public function getTopSellingProducts(int $limit = 10);
    public function getLeastSellingProducts(int $limit = 10);
}
