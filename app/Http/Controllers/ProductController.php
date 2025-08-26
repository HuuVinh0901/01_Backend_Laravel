<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\ProductService;
use App\Traits\ApiResponseTrait;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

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
    public function update(Request $request, string $uuid)
    {
        Log::info('Request data for product update:', $request->all());

        $request->validate([
            'quantity'    => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0.01',
            'description' => 'nullable|string',
            'attributes' => 'sometimes|array',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'updated_at'  => 'required|date',
        ]);

        try {
            $productData = $request->only(['quantity', 'price', 'description']);
            $imageFile   = $request->file('image');
            $attributes  = $request->input('attributes', []);
            $oldUpdatedAt = $request->input('updated_at');
            $updatedProduct = $this->productService
                ->updateProductWithAttributes($uuid, $productData, $imageFile, $attributes,$oldUpdatedAt);

            return $this->success($updatedProduct, 'Cập nhật sản phẩm thành công');
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 500);
        }
    }
    public function destroy(string $uuid)
    {
        try {
            $this->productService->deleteProductByUuid($uuid);

            return $this->success(null, 'Xóa thành công');
        } catch (ModelNotFoundException $e) {
            return $this->error('Không tìm thấy sản phẩm', 404);
        } catch (\Throwable $e) {
            return $this->error('Lỗi hệ thống: ' . $e->getMessage(), 500);
        }
    }
    public function getProductDetails(string $uuid)
    {
        try {
            $data = $this->productService->getProductDetailsByUuid($uuid);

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
