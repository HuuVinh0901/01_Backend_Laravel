<?php
namespace App\Http\Controllers;

use App\Services\OrderService;
use App\Traits\ApiResponseTrait;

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
            $data = $this->orderService->getAllOrders();

            return $this->success($data, 'Thành công');
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 501);
        }
    }
}