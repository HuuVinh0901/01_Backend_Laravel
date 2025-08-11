<?php

namespace App\Services;

use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Http\UploadedFile;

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
    public function updateProduct($id, array $data, ?UploadedFile $imageFile = null)
    {
        $imagePath = null;
        if ($imageFile) {
            // Lưu ảnh vào storage/public/products
            $imagePath = $imageFile->store('products', 'public');
        }

        return $this->productRepository->updateProduct($id, $data, $imagePath);
    }
    public function deleteProduct(int $id): bool
    {
        return $this->productRepository->delete($id);
    }
    public function getProductDetails(int $id)
    {
        return $products = $this->productRepository->getProductDetailWithAttributes($id);
    }
}
