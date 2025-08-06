<?php
namespace App\Repositories;
use App\Models\Product;
use App\Repositories\BaseRepository;
use App\Repositories\Interfaces\ProductRepositoryInterface;

class ProductRepository extends BaseRepository implements ProductRepositoryInterface
{
    public function getModel(): string
    {
        return Product::class;
    }
    public function getAllWithAttributes()
    {
        return Product::with(['category', 'attributeValues.attribute'])->get();
    }
}
