<?php

namespace App\Repositories\Interfaces;

use App\Repositories\Interfaces\IBaseRepository;

interface ProductRepositoryInterface extends IBaseRepository
{
     public function searchProducts($keyword = null);
     public function updateAttributeValues($productId, array $attributes);
     public function updateWithOptimisticLock(int $id, array $data, $oldUpdatedAt): bool;
     public function delete(int $id): bool;
     public function getProductDetailWithAttributes(int $productId): ?array;
     public function updateProductImage($productId, $fileName);
     public function insertAttributeValues($productId, array $attributes);
     public function decrementQuantity(int $productId, int $quantity);
}
