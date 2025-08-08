<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            ['category_id' => 1, 'product_name' => 'Smart TV 55"', 'image' => 'tv55.jpg', 'price' => 12000000, 'quantity' => 10, 'description' => '55 inch Smart TV'],
            ['category_id' => 2, 'product_name' => 'iPhone 14', 'image' => 'iphone14.jpg', 'price' => 15000000, 'quantity' => 15, 'description' => 'Latest iPhone model'],
            ['category_id' => 3, 'product_name' => 'Dell XPS 13', 'image' => 'dellxps13.jpg', 'price' => 20000000, 'quantity' => 8, 'description' => 'High-performance laptop'],

            ['category_id' => 1, 'product_name' => 'Samsung QLED TV 65"', 'image' => 'samsung65.jpg', 'price' => 22000000, 'quantity' => 5, 'description' => '65 inch QLED TV'],
            ['category_id' => 2, 'product_name' => 'Samsung Galaxy S22', 'image' => 'galaxys22.jpg', 'price' => 14000000, 'quantity' => 20, 'description' => 'Flagship Samsung smartphone'],
            ['category_id' => 3, 'product_name' => 'MacBook Pro 16"', 'image' => 'macbook16.jpg', 'price' => 45000000, 'quantity' => 4, 'description' => 'Powerful Apple laptop'],
            ['category_id' => 1, 'product_name' => 'LG OLED TV 55"', 'image' => 'lgoled55.jpg', 'price' => 25000000, 'quantity' => 6, 'description' => '55 inch OLED TV'],
            ['category_id' => 2, 'product_name' => 'Google Pixel 7', 'image' => 'pixel7.jpg', 'price' => 13000000, 'quantity' => 12, 'description' => 'Google smartphone'],
            ['category_id' => 3, 'product_name' => 'HP Spectre x360', 'image' => 'hpspectre.jpg', 'price' => 28000000, 'quantity' => 7, 'description' => 'Convertible laptop'],
            ['category_id' => 1, 'product_name' => 'Sony Bravia 50"', 'image' => 'sony50.jpg', 'price' => 18000000, 'quantity' => 9, 'description' => '50 inch 4K TV'],
            ['category_id' => 2, 'product_name' => 'OnePlus 11', 'image' => 'oneplus11.jpg', 'price' => 11000000, 'quantity' => 18, 'description' => 'Flagship killer smartphone'],
            ['category_id' => 3, 'product_name' => 'Lenovo ThinkPad X1', 'image' => 'thinkpadx1.jpg', 'price' => 23000000, 'quantity' => 5, 'description' => 'Business laptop'],
            ['category_id' => 1, 'product_name' => 'Panasonic 43" TV', 'image' => 'panasonic43.jpg', 'price' => 9000000, 'quantity' => 14, 'description' => 'Affordable smart TV'],
            ['category_id' => 2, 'product_name' => 'Xiaomi Mi 12', 'image' => 'xiaomi12.jpg', 'price' => 9000000, 'quantity' => 25, 'description' => 'High value smartphone'],
            ['category_id' => 3, 'product_name' => 'Asus ROG Strix', 'image' => 'asusrog.jpg', 'price' => 35000000, 'quantity' => 3, 'description' => 'Gaming laptop'],
            ['category_id' => 1, 'product_name' => 'TCL 55" 4K TV', 'image' => 'tcl55.jpg', 'price' => 12000000, 'quantity' => 11, 'description' => 'Affordable 4K TV'],
            ['category_id' => 2, 'product_name' => 'Motorola Edge', 'image' => 'motorolaedge.jpg', 'price' => 8000000, 'quantity' => 16, 'description' => 'Mid-range smartphone'],
            ['category_id' => 3, 'product_name' => 'Microsoft Surface Laptop', 'image' => 'surface.jpg', 'price' => 27000000, 'quantity' => 6, 'description' => 'Lightweight laptop'],
            ['category_id' => 1, 'product_name' => 'Hisense 50" TV', 'image' => 'hisense50.jpg', 'price' => 8500000, 'quantity' => 10, 'description' => 'Budget smart TV'],
            ['category_id' => 2, 'product_name' => 'Realme GT', 'image' => 'realmegt.jpg', 'price' => 7000000, 'quantity' => 22, 'description' => 'Affordable gaming smartphone'],
            ['category_id' => 3, 'product_name' => 'Acer Swift 3', 'image' => 'acerswift3.jpg', 'price' => 18000000, 'quantity' => 8, 'description' => 'Thin and light laptop'],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
