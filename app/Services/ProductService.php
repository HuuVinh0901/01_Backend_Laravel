<?php

namespace App\Services;

use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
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
    public function updateProduct($id, array $data, ?UploadedFile $imageFile = null)
    {
        return DB::transaction(function () use ($id, $data, $imageFile) {
            $product = $this->productRepository->findById($id);

            $imagePath = $product->image;

            if ($imageFile) {
                // Xóa ảnh cũ nếu có và không phải là ảnh mặc định
                if ($imagePath && Storage::disk('public')->exists('products/' . $imagePath)) {
                    Storage::disk('public')->delete('products/' . $imagePath);
                }

                // Tạo tên file theo format: product{id}.{extension}
                $extension = $imageFile->getClientOriginalExtension();
                $fileName = 'product' . $id . '.' . $extension;

                // Lưu ảnh mới với tên file đã được định dạng
                Storage::disk('public')->putFileAs('products', $imageFile, $fileName);
                $imagePath = $fileName;
            }

            // Gọi Repository để cập nhật dữ liệu, bao gồm cả tên file mới
            return $this->productRepository->updateProduct($id, $data, $imagePath);
        });
    }
    public function deleteProduct(int $id): bool
    {
        return $this->productRepository->delete($id);
    }
    public function getProductDetails(int $id)
    {
        return $products = $this->productRepository->getProductDetailWithAttributes($id);
    }
    public function createProductWithAttributes(array $productData, $imageFile, array $attributes)
    {
        return DB::transaction(function () use ($productData, $imageFile, $attributes) {
            // 1. Tạo product
            $product = $this->productRepository->create($productData);

            // 2. Lưu ảnh (nếu có)
            if ($imageFile) {
                $extension = $imageFile->getClientOriginalExtension();
                $fileName = 'product' . $product->id . '.' . $extension;

                Storage::disk('public')->putFileAs('products', $imageFile, $fileName);

                $this->productRepository->updateProductImage($product->id, $fileName);
                $product->image = $fileName;
            }

            // 3. Thêm attribute values
            if (!empty($attributes)) {
                $this->productRepository->insertAttributeValues($product->id, $attributes);
            }

            return $product;
        });
    }
}
