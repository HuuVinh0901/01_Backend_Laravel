<?php

namespace App\Repositories\Interfaces;

use App\Repositories\Interfaces\IBaseRepository;

interface CategoryRepositoryInterface extends IBaseRepository
{
    public function getAttributesByCategoryId(int $categoryId);
}
