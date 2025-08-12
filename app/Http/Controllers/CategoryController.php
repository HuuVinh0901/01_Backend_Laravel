<?php

namespace App\Http\Controllers;

use App\Services\CategoryService;
use App\Traits\ApiResponseTrait;

class CategoryController extends Controller
{
    use ApiResponseTrait;
    protected $categoryService;


    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }
    public function index()
    {
        try {
            $data = $this->categoryService->getAllCategory();

            return $this->success($data, 'Thành công');
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 501);
        }
    }
    public function getAttributesByCategory(int $id)
    {
        try {
            $data = $this->categoryService->getAttributesByCategoryId($id);

            return $this->success($data, 'Thành công');
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 501);
        }
    }
}
