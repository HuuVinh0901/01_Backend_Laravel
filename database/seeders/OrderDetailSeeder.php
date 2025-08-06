<?php

namespace Database\Seeders;

use App\Models\OrderDetails;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderDetailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $orderDetails = [
            [
                'order_id' => 1, // Giả sử order_id 1 đã tồn tại
                'product_id' => 1, // Giả sử product_id 1 đã tồn tại
                'quantity' => 2,
                'unit_price' => 500.00,
                'subtotal' => 1000.00,
                'notes' => 'Giao hàng nhanh',
            ],
            [
                'order_id' => 1, // Giả sử order_id 1 đã tồn tại
                'product_id' => 2, // Giả sử product_id 2 đã tồn tại
                'quantity' => 1,
                'unit_price' => 799.00,
                'subtotal' => 799.00,
                'notes' => null,
            ],
            [
                'order_id' => 2, // Giả sử order_id 2 đã tồn tại
                'product_id' => 3, // Giả sử product_id 3 đã tồn tại
                'quantity' => 1,
                'unit_price' => 500.00,
                'subtotal' => 500.50,
                'notes' => 'Kiểm tra kỹ trước khi giao',
            ],
        ];

        foreach ($orderDetails as $orderDetail) {
            OrderDetails::create($orderDetail); 
        }
    }
}
