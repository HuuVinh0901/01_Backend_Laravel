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
    public function update(Request $request, $id)
    {
        // Validate dữ liệu gửi lên
        $request->validate([
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0.01',
            'description' => 'nullable|string',
            'attributes' => 'nullable|array',
            'attributes.*' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        try {
            $data = $request->only(['quantity', 'price', 'description', 'attributes']);
            $imageFile = $request->file('image');

            $updatedProduct = $this->productService->updateProduct($id, $data, $imageFile);

            return $this->success($updatedProduct, 'Cập nhật sản phẩm thành công');
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 500);
        }
    }
    public function destroy($id)
    {
        try {
            $this->productService->deleteProduct($id);

            return $this->success(null, 'Xóa thành công');
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 501);
        }
    }
    public function getProductDetails($id)
    {
        try {
            $data=$this->productService->getProductDetails($id);

            return $this->success($data, 'Thành công');
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 501);
        }
    }
}
