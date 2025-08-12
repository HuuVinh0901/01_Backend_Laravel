<?php
namespace App\Services;

use App\Repositories\CategoryRepository;

class CategoryService
{
    protected $categoryRepository;

    public function __construct(CategoryRepository $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }
    public function getAllCategory()
    {
        return $this->categoryRepository->all();
    }
    public function getAttributesByCategoryId(int $id)
    {
        return $this->categoryRepository->getAttributesByCategoryId($id);
    }
}