<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            ['category_id' => 1, 'product_name' => 'Smart TV 55"', 'price' => 12000000, 'quantity' => 10, 'description' => '55 inch Smart TV'],
            ['category_id' => 2, 'product_name' => 'iPhone 14', 'price' => 15000000, 'quantity' => 15, 'description' => 'Latest iPhone model'],
            ['category_id' => 3, 'product_name' => 'Dell XPS 13', 'price' => 20000000, 'quantity' => 8, 'description' => 'High-performance laptop'],
            ['category_id' => 1, 'product_name' => 'Samsung QLED TV 65"', 'price' => 22000000, 'quantity' => 5, 'description' => '65 inch QLED TV'],
            ['category_id' => 2, 'product_name' => 'Samsung Galaxy S22', 'price' => 14000000, 'quantity' => 20, 'description' => 'Flagship Samsung smartphone'],
            ['category_id' => 3, 'product_name' => 'MacBook Pro 16"', 'price' => 45000000, 'quantity' => 4, 'description' => 'Powerful Apple laptop'],
            ['category_id' => 1, 'product_name' => 'LG OLED TV 55"', 'price' => 25000000, 'quantity' => 6, 'description' => '55 inch OLED TV'],
            ['category_id' => 2, 'product_name' => 'Google Pixel 7', 'price' => 13000000, 'quantity' => 12, 'description' => 'Google smartphone'],
            ['category_id' => 3, 'product_name' => 'HP Spectre x360', 'price' => 28000000, 'quantity' => 7, 'description' => 'Convertible laptop'],
            ['category_id' => 1, 'product_name' => 'Sony Bravia 50"', 'price' => 18000000, 'quantity' => 9, 'description' => '50 inch 4K TV'],
            ['category_id' => 2, 'product_name' => 'OnePlus 11', 'price' => 11000000, 'quantity' => 18, 'description' => 'Flagship killer smartphone'],
            ['category_id' => 3, 'product_name' => 'Lenovo ThinkPad X1', 'price' => 23000000, 'quantity' => 5, 'description' => 'Business laptop'],
            ['category_id' => 1, 'product_name' => 'Panasonic 43" TV', 'price' => 9000000, 'quantity' => 14, 'description' => 'Affordable smart TV'],
            ['category_id' => 2, 'product_name' => 'Xiaomi Mi 12', 'price' => 9000000, 'quantity' => 25, 'description' => 'High value smartphone'],
            ['category_id' => 3, 'product_name' => 'Asus ROG Strix', 'price' => 35000000, 'quantity' => 3, 'description' => 'Gaming laptop'],
            ['category_id' => 1, 'product_name' => 'TCL 55" 4K TV', 'price' => 12000000, 'quantity' => 11, 'description' => 'Affordable 4K TV'],
            ['category_id' => 2, 'product_name' => 'Motorola Edge', 'price' => 8000000, 'quantity' => 16, 'description' => 'Mid-range smartphone'],
            ['category_id' => 3, 'product_name' => 'Microsoft Surface Laptop', 'price' => 27000000, 'quantity' => 6, 'description' => 'Lightweight laptop'],
            ['category_id' => 1, 'product_name' => 'Hisense 50" TV', 'price' => 8500000, 'quantity' => 10, 'description' => 'Budget smart TV'],
            ['category_id' => 2, 'product_name' => 'Realme GT', 'price' => 7000000, 'quantity' => 22, 'description' => 'Affordable gaming smartphone'],
            ['category_id' => 3, 'product_name' => 'Acer Swift 3', 'price' => 18000000, 'quantity' => 8, 'description' => 'Thin and light laptop'],
        ];

        foreach ($products as $productData) {
            
            $product = Product::create($productData);
            
            $product->update(['image' => 'product' . $product->id . '.png']);
        }
    }
}