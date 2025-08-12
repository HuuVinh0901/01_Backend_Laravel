<?php

namespace App\Repositories\Interfaces;

use App\Repositories\Interfaces\IBaseRepository;

interface ProductRepositoryInterface extends IBaseRepository
{
     public function searchProducts($keyword = null);
     public function updateProduct(int $id, array $data, ?string $imagePath = null);
     public function delete(int $id): bool;
     public function getProductDetailWithAttributes(int $productId): ?array;
     public function updateProductImage($productId, $fileName);
     public function insertAttributeValues($productId, array $attributes);
}
