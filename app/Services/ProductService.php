<?php
namespace App\Services;

use App\Repositories\Interfaces\ProductRepositoryInterface;

class ProductService
{
    protected $productRepository;

    public function __construct(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }
    public function getAllProductsWithAttributes()
    {
        $products = $this->productRepository->getAllWithAttributes();

        return $products->map(function ($product) {
            return [
                'id' => $product->id,
                'product_name' => $product->product_name,
                'category' => $product->category->category_name ?? null,
                'price' => $product->price,
                'attributes' => $product->attributeValues->mapWithKeys(function ($attrVal) {
                    return [$attrVal->attribute->attribute_name => $attrVal->value];
                }),
            ];
        });
    }
}