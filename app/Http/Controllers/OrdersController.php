<?php

namespace App\Http\Controllers;

use App\Services\OrderService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class OrdersController extends Controller
{
    use ApiResponseTrait;
    protected $orderService;


    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }
    public function index()
    {
        try {
            $data = $this->orderService->getAllOrders(10);

            return $this->success($data, 'Thành công');
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 501);
        }
    }
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'user_id' => 'required|exists:users,id',
                'address' => 'required|string|max:255',
                'products' => 'required|array|min:1',
                'products.*.uuid' => 'required|exists:products,uuid',
                'products.*.quantity' => 'required|integer|min:1',
                'products.*.unit_price' => 'required|numeric|min:0',
            ]);

            $order = $this->orderService->createOrderWithDetails($validated);

            return $this->success($order, 'Thành công');
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 501);
        }
    }
    public function topSellingProducts(Request $request)
    {
        try {
            $keyword = $request->query('keyword', null);
            $limit = $request->input('limit', 10);
            $products = $this->orderService->getTopSellingProducts($limit, $keyword);

            return $this->success($products, 'Thành công');
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 501);
        }
    }
    public function getLeastSellingProducts(Request $request)
    {
        try {
            $keyword = $request->query('keyword', null);
            $limit = $request->input('limit', 10);
            $products = $this->orderService->getLeastSellingProducts($limit, $keyword);

            return $this->success($products, 'Thành công');
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 501);
        }
    }
}
