<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $products = [
            ['category_id' => 1, 'product_name' => 'Smart TV 55"', 'image' => 'tv55.jpg', 'price' => 12000000, 'quantity' => 10, 'description' => '55 inch Smart TV'],
            ['category_id' => 2, 'product_name' => 'iPhone 14', 'image' => 'iphone14.jpg', 'price' => 15000000, 'quantity' => 15, 'description' => 'Latest iPhone model'],
            ['category_id' => 3, 'product_name' => 'Dell XPS 13', 'image' => 'dellxps13.jpg', 'price' => 20000000, 'quantity' => 8, 'description' => 'High-performance laptop'],
        ];

        foreach ($products as $product) {
            Product::create($product); 
        }
    }
}
