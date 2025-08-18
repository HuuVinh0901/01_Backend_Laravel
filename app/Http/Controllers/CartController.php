<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientStockException;
use App\Services\CartService;
use App\Services\CategoryService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class CartController extends Controller
{
    use ApiResponseTrait;
    protected $cartService;
    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }
    /**
     * Lấy giỏ hàng của user hiện tại
     */
    public function show(Request $request)
    {
        try {
            $user = $request->user();
            $cart = $this->cartService->getCartByUser($user->id);

            return $this->success($cart, 'Lấy thông tin giỏ hàng thành công');
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 404);
        }
    }

    /**
     * Thêm sản phẩm vào giỏ hàng của user hiện tại
     */
    public function store(Request $request)
    {
        // Validate, Laravel tự quăng ValidationException nếu sai
        $validated = $request->validate([
            'product_uuid' => 'required|string',
            'quantity' => 'required|integer|min:1',
        ]);

        $user = $request->user(); // Lấy user từ token

        try {
            $cart = $this->cartService->addToCartByUuid(
                $user->id,
                $validated['product_uuid'],
                $validated['quantity']
            );

            return $this->success($cart, 'Thêm vào giỏ hàng thành công');
        } catch (InsufficientStockException $e) {
            // Chỉ catch lỗi business rule, trả về 400
            return $this->error($e->getMessage(), 400);
        }
    }
    public function destroy(Request $request, int $cartItemId)
    {
        $user = $request->user();

        try {
            $cart = $this->cartService->removeItem($user->id, $cartItemId);
            return $this->success($cart, "Xóa sản phẩm khỏi giỏ hàng thành công");
        } catch (\Exception $e) {
            return $this->error($e->getMessage(), 404);
        }
    }
}
