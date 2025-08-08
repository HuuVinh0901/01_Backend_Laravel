<?php
namespace App\Repositories\Interfaces;
use App\Repositories\Interfaces\IBaseRepository;

interface ProductRepositoryInterface extends IBaseRepository
{
     public function searchProducts($keyword = null);
}