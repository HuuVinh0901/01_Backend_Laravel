<?php

namespace App\Repositories;

use App\Models\Attributes;
use App\Models\Categories;
use App\Repositories\Interfaces\CategoryRepositoryInterface;

class CategoryRepository extends BaseRepository implements CategoryRepositoryInterface
{
    public function getModel(): string
    {
        return Categories::class;
    }
    public function getAttributesByCategoryId(int $categoryId)
    {
        return Attributes::where('category_id', $categoryId)
            ->select('id', 'attribute_name', 'data_type')
            ->orderBy('attribute_name')
            ->get();
    }
}
