<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\ProductService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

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
        Log::info('Request data for product update:', $request->all());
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
            $data = $this->productService->getProductDetails($id);

            return $this->success($data, 'Thành công');
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 501);
        }
    }
    public function store(Request $request)
    {
        $request->validate([
            'category_id'   => 'required|exists:categories,id',
            'product_name'  => 'required|string|max:255',
            'price'         => 'required|numeric|min:0',
            'quantity'      => 'required|integer|min:0',
            'description'   => 'nullable|string',
            'image'         => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'attributes'    => 'required|array',
        ]);



        try {
            $productData = $request->only(['category_id', 'product_name', 'price', 'quantity', 'description']);
            $imageFile   = $request->file('image');
            $attributes  = $request->input('attributes', []);

            $product = $this->productService->createProductWithAttributes($productData, $imageFile, $attributes);

            return $this->success($product, 'Cập nhật sản phẩm thành công');
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 500);
        }
    }
}
