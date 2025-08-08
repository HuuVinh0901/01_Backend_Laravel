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
    public function searchProducts($keyword = null)
    {
        $query = Product::with(['category', 'attributeValues.attribute']);

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('product_name', 'like', "%$keyword%")
                    ->orWhereHas('category', function ($q2) use ($keyword) {
                        $q2->where('category_name', 'like', "%$keyword%");
                    });
            });
        }

        // Sắp xếp theo tên sản phẩm tăng dần
        $query->orderBy('product_name', 'asc');

        $products = $query->paginate(10);

        $products->getCollection()->transform(function ($product) {
            $attributes = [];
            foreach ($product->attributeValues as $attrValue) {
                if ($attrValue->attribute) {
                    $attributes[$attrValue->attribute->attribute_name] = $attrValue->value;
                }
            }

            return [
                'id' => $product->id,
                'product_name' => $product->product_name,
                'category' => $product->category ? $product->category->category_name : null,
                'price' => number_format($product->price, 2, '.', ''),
                'attributes' => $attributes,
                'quantity'=>$product->quantity
            ];
        });

        return $products;
    }
}
