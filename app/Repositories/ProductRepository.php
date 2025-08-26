<?php

namespace App\Repositories;

use App\Models\Product;
use App\Models\ProductAttributeValue;
use App\Repositories\BaseRepository;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Support\Facades\DB;

use function Illuminate\Log\log;

class ProductRepository extends BaseRepository implements ProductRepositoryInterface
{
    public function getModel(): string
    {
        return Product::class;
    }
    public function searchProducts($keyword = null)
    {
        $query = Product::with(['category']);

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

            return [
                'uuid' => $product->uuid,
                'product_name' => $product->product_name,
                'category_name' => $product->category ? $product->category->category_name : null,
                'price' => number_format($product->price, 2, '.', ''),
                'description' => $product->description,
                'quantity' => $product->quantity,
                'image' => $product->image,
                'updated_at' => $product->updated_at
            ];
        });

        return $products;
    }
    public function updateWithOptimisticLock(int $id, array $data, $oldUpdatedAt): bool
    {
        $affected = Product::where('id', $id)
            ->where('updated_at', $oldUpdatedAt) // chỉ update nếu updated_at khớp
            ->update($data);

        return $affected > 0;
    }
    //Update thuộc tính
    public function updateAttributeValues($productId, array $attributes)
    {
        ProductAttributeValue::where('product_id', $productId)->delete();

        $values = [];
        $now = now();
        foreach ($attributes as $attr) {
            $values[] = [
                'product_id'   => $productId,
                'attribute_id' => $attr['id'],
                'value'        => is_array($attr['value']) ? implode(',', $attr['value']) : $attr['value'],
                'created_at'   => $now,
                'updated_at'   => $now,
            ];
        }

        ProductAttributeValue::insert($values);
    }
    public function delete(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $product = Product::findOrFail($id);

            // Xoá các thuộc tính liên quan
            $product->attributeValues()->delete();

            // Xoá sản phẩm
            return $product->delete();
        });
    }
    /**
     * Lấy chi tiết sản phẩm kèm thuộc tính
     *
     * @param int $productId
     * @return array|null
     */
    public function getProductDetailWithAttributes(int $productId): ?array
    {
        $product = Product::with(['category', 'attributeValues.attribute'])
            ->find($productId);

        if (!$product) {
            return null;
        }

        $attributes = [];
        foreach ($product->attributeValues as $attrValue) {
            if ($attrValue->attribute) {
                $attributes[] = [
                    'id' => $attrValue->attribute->id,
                    'attribute_name' => $attrValue->attribute->attribute_name,
                    'value' => $attrValue->value
                ];
            }
        }

        return [
            'uuid' => $product->uuid,
            'product_name' => $product->product_name,
            'category_name' => $product->category ? $product->category->category_name : null,
            'price' => number_format($product->price, 2, '.', ''),
            'quantity' => $product->quantity,
            'description' => $product->description,
            'image' => $product->image,
            'attributes' => $attributes,
            'updated_at' => $product->updated_at->format('Y-m-d H:i:s'),
        ];
    }


    public function updateProductImage($productId, $fileName)
    {
        return Product::where('id', $productId)->update(['image' => $fileName]);
    }
    public function insertAttributeValues($productId, array $attributes)
    {
        $values = [];
        $now = now();
        foreach ($attributes as $attr) {
            $values[] = [
                'product_id'   => $productId,
                'attribute_id' => $attr['id'],
                'value'        => is_array($attr['value']) ? implode(',', $attr['value']) : $attr['value'],
                'created_at'   => $now,
                'updated_at'   => $now,
            ];
        }

        ProductAttributeValue::insert($values);
    }
    public function decrementQuantity(int $productId, int $quantity)
    {
        return $this->model->where('id', $productId)->decrement('quantity', $quantity);
    }
}
