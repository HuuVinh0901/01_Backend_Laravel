<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Repositories\Interfaces\CartRepositoryInterface;
use App\Repositories\ProductRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

class CartService
{
    protected $cartRepository;
    protected $productRepository;

    public function __construct(CartRepositoryInterface $cartRepository, ProductRepository $productRepository)
    {
        $this->cartRepository = $cartRepository;
        $this->productRepository = $productRepository;
    }
    /**
     * Lấy giỏ hàng của người dùng.
     *
     * @param string $userId
     * @return \App\Models\Cart|null
     */
    public function getCartByUser(int $userId)
    {
        $cart = $this->cartRepository->findByUserId($userId);

        if (!$cart) {
            return null;
        }

        // Load items kèm product chưa bị soft delete
        $cart->load(['items.product' => fn($query) => $query->whereNull('deleted_at')]);

        // Loại bỏ những item mà product bị soft delete
        $cart->setRelation('items', $cart->items->filter(fn($item) => $item->product !== null)->values());

        return $cart;
    }
    public function addToCartByUuid(int $userId, string $productUuid, int $quantity)
    {
        return DB::transaction(function () use ($userId, $productUuid, $quantity) {
            // Lấy giỏ hàng user
            $cart = $this->cartRepository->findByUserId($userId);
            if (!$cart) {
                throw new \Exception("Không tìm thấy giỏ hàng của user");
            }

            // Lấy sản phẩm từ UUID
            $product = $this->productRepository->findByUuid($productUuid);
            if (!$product) {
                throw new \Exception("Sản phẩm không tồn tại");
            }

            if ($product->quantity < $quantity) {
                throw new InsufficientStockException("Chỉ còn {$product->quantity} sản phẩm thôi");
            }

            // Kiểm tra sản phẩm đã có trong giỏ chưa
            $cartItem = $cart->items()->where('product_id', $product->id)->first();

            if ($cartItem) {
                $newQty = $cartItem->quantity + $quantity;
                if ($product->quantity < $newQty) {
                    throw new InsufficientStockException(
                        "Sản phẩm đã có trong giỏ hàng. Thêm {$quantity} sản phẩm nữa sẽ vượt quá số lượng tồn kho ({$product->quantity})."
                    );
                }
                $cartItem->update(['quantity' => $newQty]);
            } else {
                $cart->items()->create([
                    'cart_id' => $cart->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $product->price,
                ]);
            }

            return $cart->load('items.product');
        });
    }
    /**
     * Xóa cart item
     */
    public function removeItem(int $userId, int $cartItemId)
    {
        return DB::transaction(function () use ($userId, $cartItemId) {
            $cartItem = $this->cartRepository->findItemByIdAndUser($cartItemId, $userId);

            if (!$cartItem) {
                throw new ModelNotFoundException("Cart item không tồn tại hoặc không thuộc về user");
            }

            $this->cartRepository->deleteItem($cartItem);

            // Trả về giỏ hàng mới
            return $cartItem->cart()->with('items.product')->first();
        });
    }
}
