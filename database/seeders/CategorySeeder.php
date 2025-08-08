<?php

namespace Database\Seeders;

use App\Models\Categories;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $categories = [
            ['category_name' => 'TV', 'description' => 'Various types of smart TVs'],
            ['category_name' => 'Phone', 'description' => 'Latest smartphone models'],
            ['category_name' => 'Laptop', 'description' => 'High-performance laptops'],
        ];

        foreach ($categories as $category) {
            Categories::create($category); 
        }
    }
}
