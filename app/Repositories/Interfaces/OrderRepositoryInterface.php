<?php
namespace App\Repositories\Interfaces;
use App\Repositories\Interfaces\IBaseRepository;

interface OrderRepositoryInterface extends IBaseRepository
{
    public function getAllWithDetails();
    
}
