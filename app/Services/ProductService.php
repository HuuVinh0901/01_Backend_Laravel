<?php

namespace App\Services;

use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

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
    public function updateProductWithAttributes(string $uuid, array $productData, ?UploadedFile $imageFile, array $attributes = [], $oldUpdatedAt)
    {
        return DB::transaction(function () use ($uuid, $productData, $imageFile, $attributes, $oldUpdatedAt) {
            // Lấy product theo UUID
            $product = $this->productRepository->findByUuid($uuid);
            if (!$product) {
                throw new \Exception("Product not found");
            }

            $productId = $product->id;

            // Xử lý ảnh
            if ($imageFile) {
                if ($product->image && Storage::disk('public')->exists('products/' . $product->image)) {
                    Storage::disk('public')->delete('products/' . $product->image);
                }

                $fileName = $this->storeProductImage($imageFile, $productId);
                $productData['image'] = $fileName;
            }

            // Optimistic Locking: update chỉ khi updated_at khớp
            $updated = $this->productRepository->updateWithOptimisticLock($productId, $productData, $oldUpdatedAt);
            if (!$updated) {
                throw new \Exception("Sản phẩm đã bị thay đổi bởi người khác. Vui lòng tải lại và thử lại.");
            }

            // Update attributes
            if (!empty($attributes)) {
                $this->productRepository->updateAttributeValues($productId, $attributes);
            }

            return $this->productRepository->getProductDetailWithAttributes($productId);
        });
    }

    public function deleteProductByUuid(string $uuid): bool
    {
        Log::info("Prodcut");
        $product = $this->productRepository->findByUuid($uuid);
        Log::info("Product", $product->toArray());
        if (!$product) return false;

        return $this->productRepository->delete($product->id);
    }
    public function getProductDetailsByUuid(string $uuid)
    {
        $product = $this->productRepository->findByUuid($uuid);
        return $product ? $this->productRepository->getProductDetailWithAttributes($product->id) : null;
    }
    public function createProductWithAttributes(array $productData, ?UploadedFile $imageFile, array $attributes = [])
    {
        return DB::transaction(function () use ($productData, $imageFile, $attributes) {
            // Tạo product
            $product = $this->productRepository->create($productData);

            // Xử lý ảnh
            if ($imageFile) {
                $fileName = $this->storeProductImage($imageFile, $product->id);
                $this->productRepository->updateProductImage($product->id, $fileName);
                $product->image = $fileName;
            }

            // Thêm attributes
            if (!empty($attributes)) {
                $this->productRepository->insertAttributeValues($product->id, $attributes);
            }

            return $product;
        });
    }
    protected function storeProductImage(UploadedFile $imageFile, int $productId): string
    {
        $extension = $imageFile->getClientOriginalExtension();
        $fileName = 'product' . $productId . '.' . $extension;
        Storage::disk('public')->putFileAs('products', $imageFile, $fileName);
        return $fileName;
    }
}
