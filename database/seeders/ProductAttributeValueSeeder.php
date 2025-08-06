<?php

namespace Database\Seeders;

use App\Models\ProductAttributeValue;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductAttributeValueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $productAttributeValues = [
            ['product_id' => 1, 'attribute_id' => 1, 'value' => '55 inches'], // TV Size
            ['product_id' => 1, 'attribute_id' => 2, 'value' => '4K'], // TV Resolution
            ['product_id' => 2, 'attribute_id' => 3, 'value' => 'iOS 16'], // Phone OS
            ['product_id' => 2, 'attribute_id' => 4, 'value' => 'Space Gray'], // Phone Color
            ['product_id' => 2, 'attribute_id' => 5, 'value' => '6GB'], // Phone RAM
            ['product_id' => 3, 'attribute_id' => 6, 'value' => '16GB'], // Laptop RAM
            ['product_id' => 3, 'attribute_id' => 7, 'value' => '13.3 inches'], // Laptop ScreenSize
            ['product_id' => 3, 'attribute_id' => 8, 'value' => 'i7'], // Laptop CPU
            ['product_id' => 3, 'attribute_id' => 9, 'value' => 'Intel'], // Laptop Chip
        ];
        foreach ($productAttributeValues as $productAttributeValue) {
            ProductAttributeValue::create($productAttributeValue); 
        }
    }
}
