<?php

namespace Database\Seeders;

use App\Models\Orders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $orders = [
            [
                'user_id' => 1, // Giả sử user_id 1 đã tồn tại
                'total_amount' => 1500.00,
                'address' => '123 Đường Lê Lợi, Quận 1, TP.HCM',
                
            ],
            [
                'user_id' => 2, // Giả sử user_id 2 đã tồn tại
                'total_amount' => 800.50,
                'address' => '456 Đường Nguyễn Huệ, Quận 3, TP.HCM',
                
            ],
        ];

        foreach ($orders as $order) {
            Orders::create($order); 
        }
    }
}
