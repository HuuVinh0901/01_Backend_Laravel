<?php

namespace Database\Seeders;

use App\Models\Attributes;
use Illuminate\Database\Seeder;


class AttributeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run()
    {
        $tvCategoryId = 1; // Assuming TV category ID from migration
        $phoneCategoryId = 2; // Assuming Phone category ID from migration
        $laptopCategoryId = 3; // Assuming Laptop category ID from migration

        $attributes = [
            ['category_id' => $tvCategoryId, 'attribute_name' => 'Kích thước', 'data_type' => 'string'],
            ['category_id' => $tvCategoryId, 'attribute_name' => 'Độ phân giải', 'data_type' => 'string'],
            ['category_id' => $phoneCategoryId, 'attribute_name' => 'Hệ điều hành', 'data_type' => 'string'],
            ['category_id' => $phoneCategoryId, 'attribute_name' => 'Màu sắc', 'data_type' => 'string'],
            ['category_id' => $phoneCategoryId, 'attribute_name' => 'RAM', 'data_type' => 'string'],
            ['category_id' => $laptopCategoryId, 'attribute_name' => 'RAM', 'data_type' => 'string'],
            ['category_id' => $laptopCategoryId, 'attribute_name' => 'Kích thước màn hình', 'data_type' => 'string'],
            ['category_id' => $laptopCategoryId, 'attribute_name' => 'CPU', 'data_type' => 'string'],
            ['category_id' => $laptopCategoryId, 'attribute_name' => 'Chip', 'data_type' => 'string'],
        ];

        foreach ($attributes as $attribute) {
            Attributes::create($attribute);
        }
    }
}
