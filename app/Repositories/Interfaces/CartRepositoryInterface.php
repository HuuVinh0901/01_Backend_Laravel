<?php

namespace App\Repositories\Interfaces;

use App\Repositories\Interfaces\IBaseRepository;

interface CartRepositoryInterface extends IBaseRepository
{
    public function findByUserId(int $userId);
}