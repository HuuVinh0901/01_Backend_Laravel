<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Services\ProductService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use ApiResponseTrait;
    protected $productService;


    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }
    public function index(Request $request)
    {
        try {
            $data = $this->productService->searchProducts($request->keyword);

            return $this->success($data, 'Thành công');
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 501);
        }
    }
}
