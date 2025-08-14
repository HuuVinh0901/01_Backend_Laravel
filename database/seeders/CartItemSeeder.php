<?php

namespace Database\Seeders;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CartItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $carts = Cart::all();
        $products = Product::all();

        foreach ($carts as $cart) {
            // Lấy ngẫu nhiên từ 1 đến 5 sản phẩm
            $randomProducts = $products->random(rand(1, 5));

            foreach ($randomProducts as $product) {
                // Kiểm tra xem sản phẩm đã có trong giỏ hàng chưa
                // Nếu chưa, thêm mới
                if (!$cart->items()->where('product_id', $product->id)->exists()) {
                    CartItem::create([
                        'cart_id' => $cart->id,
                        'product_id' => $product->id,
                        'quantity' => rand(1, 3),//Số lượng
                        'price' => $product->price, 
                    ]);
                }
            }
        }
    }
}
