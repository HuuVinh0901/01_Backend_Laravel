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
                'category_name' => $product->category ? $product->category->category_name : null,
                'price' => number_format($product->price, 2, '.', ''),
                'description' => $product->description,
                'attributes' => $attributes,
                'quantity' => $product->quantity,
                'image' => $product->image
                    ? asset('storage/products/' . $product->image)
                    : asset('images/default-product.png')
            ];
        });

        return $products;
    }
    public function updateProduct(int $id, array $data, ?string $imagePath = null)
    {
        return DB::transaction(function () use ($id, $data, $imagePath) {
            // Tìm sản phẩm, nếu không tìm thấy sẽ ném lỗi NotFound
            $product = $this->model->findOrFail($id);

            // Cập nhật các trường cơ bản nếu có trong $data
            $product->quantity = $data['quantity'] ?? $product->quantity;
            $product->price = $data['price'] ?? $product->price;
            $product->description = $data['description'] ?? $product->description;

            if ($imagePath) {
                $product->image = $imagePath;
            }

            $product->save();

            // Kiểm tra xem sản phẩm có category hay không để tránh lỗi gọi thuộc tính null
            if (!$product->category) {
                throw new \Exception("Sản phẩm chưa có danh mục hợp lệ.");
            }

            // Cập nhật attribute values nếu có
            if (isset($data['attributes']) && is_array($data['attributes'])) {
                foreach ($data['attributes'] as $attributeName => $value) {
                    // Lấy attribute theo tên và category_id của sản phẩm
                    $attribute = $product->category->attributes()
                        ->where('attribute_name', $attributeName)
                        ->first();

                    if ($attribute) {
                        if ($attribute) {
                            $productId = $product->id;
                            $attributeId = $attribute->id;

                            // Cập nhật nếu tồn tại bản ghi
                            $updatedRows = ProductAttributeValue::where('product_id', $productId)
                                ->where('attribute_id', $attributeId)
                                ->update(['value' => $value]);

                            if (!$updatedRows) {
                                // Nếu không update được bản ghi nào, tạo mới
                                ProductAttributeValue::create([
                                    'product_id' => $productId,
                                    'attribute_id' => $attributeId,
                                    'value' => $value,
                                ]);
                            }
                        }
                    }
                }
            }

            // Load lại quan hệ trả về
            return $product->load('category', 'attributeValues.attribute');
        });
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
        // Load product với category và attributeValues + attribute
        $product = Product::with(['category', 'attributeValues.attribute'])
            ->find($productId);

        if (!$product) {
            return null; // hoặc throw exception tuỳ cách xử lý
        }

        // Map attribute values thành mảng key => value
        $attributes = [];
        foreach ($product->attributeValues as $attrValue) {
            if ($attrValue->attribute) {
                $attributes[$attrValue->attribute->attribute_name] = $attrValue->value;
            }
        }

        // Chuẩn hóa image URL
        $imageUrl = $product->image
            ? (filter_var($product->image, FILTER_VALIDATE_URL)
                ? $product->image
                : asset('storage/products/' . $product->image))
            : asset('images/default-product.png');

        return [
            'id' => $product->id,
            'product_name' => $product->product_name,
            'category_name' => $product->category ? $product->category->category_name : null,
            'price' => number_format($product->price, 2, '.', ''),
            'quantity' => $product->quantity,
            'description' => $product->description,
            'image' => $imageUrl,
            'attributes' => $attributes,
        ];
    }
}
