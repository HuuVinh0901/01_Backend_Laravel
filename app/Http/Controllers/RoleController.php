<?php

namespace App\Http\Controllers;

use App\Services\RoleService;
use App\Services\UserService;
use App\Traits\ApiResponseTrait;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class RoleController extends Controller
{
    use ApiResponseTrait;
    protected $roleService;
    public function __construct(RoleService $roleService)
    {
        $this->roleService = $roleService;
    }
    public function index()
    {
        try {
            $data = $this->roleService->getAllRole();

            return $this->success($data, 'Thành công');
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 501);
        }
    }
}
