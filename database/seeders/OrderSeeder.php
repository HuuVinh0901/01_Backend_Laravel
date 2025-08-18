<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Orders;
use App\Models\OrderDetails;
use App\Models\Product;
use App\Models\User;

class OrderSeeder extends Seeder
{
    public function run()
    {
        $users = User::pluck('id')->toArray();
        $products = Product::all();

        for ($i = 0; $i < 12; $i++) {
            $order = Orders::create([
                'user_id' => $users[array_rand($users)],
                'total_amount' => 0, 
                'address' => fake()->address(),
                'phone' => '0' . fake()->numerify('9########'),
            ]);

            $total = 0;
            $numItems = rand(1, 4);
            $chosenProducts = $products->random($numItems);

            foreach ($chosenProducts as $product) {
                $quantity = rand(1, 3);
                $unitPrice = $product->price;
                $subtotal = $unitPrice * $quantity;

                OrderDetails::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                    'notes' => rand(0, 1) ? fake()->sentence() : null,
                ]);

                $total += $subtotal;
            }

            $order->update(['total_amount' => $total]);
        }
    }
}
