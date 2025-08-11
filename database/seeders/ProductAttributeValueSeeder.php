<?php

namespace Database\Seeders;

use App\Models\ProductAttributeValue;
use Illuminate\Database\Seeder;

class ProductAttributeValueSeeder extends Seeder
{
    public function run()
    {
        $values = [
            // Sản phẩm TV (category_id = 1) dùng attribute_id từ 1, 2
            ['product_id' => 1, 'attribute_id' => 1, 'value' => '55 inches'],         // Kích thước
            ['product_id' => 1, 'attribute_id' => 2, 'value' => '4K'],                // Độ phân giải

            ['product_id' => 4, 'attribute_id' => 1, 'value' => '65 inches'],
            ['product_id' => 4, 'attribute_id' => 2, 'value' => '4K QLED'],

            ['product_id' => 7, 'attribute_id' => 1, 'value' => '55 inches'],
            ['product_id' => 7, 'attribute_id' => 2, 'value' => '4K OLED'],

            ['product_id' => 10, 'attribute_id' => 1, 'value' => '50 inches'],
            ['product_id' => 10, 'attribute_id' => 2, 'value' => '4K HDR'],

            ['product_id' => 13, 'attribute_id' => 1, 'value' => '43 inches'],
            ['product_id' => 13, 'attribute_id' => 2, 'value' => 'Full HD'],

            ['product_id' => 16, 'attribute_id' => 1, 'value' => '55 inches'],
            ['product_id' => 16, 'attribute_id' => 2, 'value' => '4K'],

            ['product_id' => 19, 'attribute_id' => 1, 'value' => '50 inches'],
            ['product_id' => 19, 'attribute_id' => 2, 'value' => '4K'],

            // Sản phẩm Phone (category_id = 2) dùng attribute_id từ 3, 4, 5
            ['product_id' => 2, 'attribute_id' => 3, 'value' => 'iOS 16'],            // Hệ điều hành
            ['product_id' => 2, 'attribute_id' => 4, 'value' => 'Space Gray'],        // Màu sắc
            ['product_id' => 2, 'attribute_id' => 5, 'value' => '6GB'],               // RAM

            ['product_id' => 5, 'attribute_id' => 3, 'value' => 'Android 12'],
            ['product_id' => 5, 'attribute_id' => 4, 'value' => 'Phantom Black'],
            ['product_id' => 5, 'attribute_id' => 5, 'value' => '8GB'],

            ['product_id' => 8, 'attribute_id' => 3, 'value' => 'Android 13'],
            ['product_id' => 8, 'attribute_id' => 4, 'value' => 'Snow'],
            ['product_id' => 8, 'attribute_id' => 5, 'value' => '8GB'],

            ['product_id' => 11, 'attribute_id' => 3, 'value' => 'Android 13'],
            ['product_id' => 11, 'attribute_id' => 4, 'value' => 'Black'],
            ['product_id' => 11, 'attribute_id' => 5, 'value' => '12GB'],

            ['product_id' => 14, 'attribute_id' => 3, 'value' => 'Android 12'],
            ['product_id' => 14, 'attribute_id' => 4, 'value' => 'Blue'],
            ['product_id' => 14, 'attribute_id' => 5, 'value' => '8GB'],

            ['product_id' => 17, 'attribute_id' => 3, 'value' => 'Android 11'],
            ['product_id' => 17, 'attribute_id' => 4, 'value' => 'Black'],
            ['product_id' => 17, 'attribute_id' => 5, 'value' => '6GB'],

            ['product_id' => 20, 'attribute_id' => 3, 'value' => 'Android 11'],
            ['product_id' => 20, 'attribute_id' => 4, 'value' => 'Silver'],
            ['product_id' => 20, 'attribute_id' => 5, 'value' => '8GB'],

            // Sản phẩm Laptop (category_id = 3) dùng attribute_id từ 6 đến 9
            ['product_id' => 3, 'attribute_id' => 6, 'value' => '16GB'],               // RAM
            ['product_id' => 3, 'attribute_id' => 7, 'value' => '13.3 inches'],        // Kích thước màn hình
            ['product_id' => 3, 'attribute_id' => 8, 'value' => 'i7'],                 // CPU
            ['product_id' => 3, 'attribute_id' => 9, 'value' => 'Intel'],              // Chip

            ['product_id' => 6, 'attribute_id' => 6, 'value' => '32GB'],
            ['product_id' => 6, 'attribute_id' => 7, 'value' => '16 inches'],
            ['product_id' => 6, 'attribute_id' => 8, 'value' => 'M1 Pro'],
            ['product_id' => 6, 'attribute_id' => 9, 'value' => 'Apple'],

            ['product_id' => 9, 'attribute_id' => 6, 'value' => '16GB'],
            ['product_id' => 9, 'attribute_id' => 7, 'value' => '13.5 inches'],
            ['product_id' => 9, 'attribute_id' => 8, 'value' => 'i7'],
            ['product_id' => 9, 'attribute_id' => 9, 'value' => 'Intel'],

            ['product_id' => 12, 'attribute_id' => 6, 'value' => '16GB'],
            ['product_id' => 12, 'attribute_id' => 7, 'value' => '14 inches'],
            ['product_id' => 12, 'attribute_id' => 8, 'value' => 'i7'],
            ['product_id' => 12, 'attribute_id' => 9, 'value' => 'Intel'],

            ['product_id' => 15, 'attribute_id' => 6, 'value' => '32GB'],
            ['product_id' => 15, 'attribute_id' => 7, 'value' => '15.6 inches'],
            ['product_id' => 15, 'attribute_id' => 8, 'value' => 'i9'],
            ['product_id' => 15, 'attribute_id' => 9, 'value' => 'Intel'],

            ['product_id' => 18, 'attribute_id' => 6, 'value' => '16GB'],
            ['product_id' => 18, 'attribute_id' => 7, 'value' => '13.5 inches'],
            ['product_id' => 18, 'attribute_id' => 8, 'value' => 'i5'],
            ['product_id' => 18, 'attribute_id' => 9, 'value' => 'Intel'],

            ['product_id' => 21, 'attribute_id' => 6, 'value' => '32GB'],
            ['product_id' => 21, 'attribute_id' => 7, 'value' => '15s inches'],
            ['product_id' => 21, 'attribute_id' => 8, 'value' => 'i5'],
            ['product_id' => 21, 'attribute_id' => 9, 'value' => 'Intel'],
        ];

        foreach ($values as $value) {
            ProductAttributeValue::updateOrCreate(
                [
                    'product_id' => $value['product_id'],
                    'attribute_id' => $value['attribute_id'],
                ],
                [
                    'value' => $value['value'],
                ]
            );
        }
    }
}
