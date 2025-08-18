<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Quyền người dùng
            ['name' => 'user.create', 'label' => 'Tạo người dùng'],
            ['name' => 'user.view', 'label' => 'Xem người dùng'],
            ['name' => 'user.view.self', 'label' => 'Xem thông tin chính mình'],
            ['name' => 'user.update', 'label' => 'Sửa người dùng'],
            ['name' => 'user.update.self', 'label' => 'Sửa chính mình'],
            ['name' => 'user.delete', 'label' => 'Xoá người dùng'],
            ['name' => 'user.delete.self', 'label' => 'Xoá chính mình'],
            ['name' => 'user.index', 'label' => 'Xem danh sách người dùng'],

            // Quyền sản phẩm (mở rộng)
            ['name' => 'product.index', 'label' => 'Xem danh sách sản phẩm'],
            ['name' => 'product.create', 'label' => 'Thêm sản phẩm'],
            ['name' => 'product.update', 'label' => 'Sửa sản phẩm'],
            ['name' => 'product.delete', 'label' => 'Xoá sản phẩm'],

            // Quyền đơn hàng
            ['name' => 'order.view', 'label' => 'Xem đơn hàng'],
            ['name' => 'order.view.self', 'label' => 'Xem lịch sử mua hàng của chính mình'],
            ['name' => 'order.create.self', 'label' => 'Tạo đơn hàng cho chính mình'],
            // Quyền giỏ hàng (mới)
            ['name' => 'cart.view.self', 'label' => 'Xem giỏ hàng của chính mình'],
            ['name' => 'cart.create.self', 'label' => 'Xem giỏ hàng của chính mình'],
            ['name' => 'cart.update.self', 'label' => 'Xem giỏ hàng của chính mình'],
            ['name' => 'cart.delete.self', 'label' => 'Xem giỏ hàng của chính mình'],

            // Quyền thống kê
            ['name' => 'statistic.view', 'label' => 'Xem thống kê'],
        ];

        foreach ($permissions as $perm) {
            Permission::updateOrCreate(
                ['name' => $perm['name']],
                ['label' => $perm['label']]
            );
        }

        $permissionIds = Permission::pluck('id', 'name');

        // Gán quyền cho role

        // Admin: toàn quyền (gán tất cả permission)
        $admin = Role::where('name', 'admin')->first();
        $admin->permissions()->sync($permissionIds->values());

        // Manager: gần như admin nhưng KHÔNG có quyền thêm, sửa, xoá sản phẩm
        $manager = Role::where('name', 'manager')->first();
        $manager->permissions()->sync([
            $permissionIds['user.view'],
            $permissionIds['user.view.self'],
            $permissionIds['user.update'],
            $permissionIds['user.delete'],
            $permissionIds['user.index'],
            $permissionIds['product.index'],
            $permissionIds['order.create.self'],
            $permissionIds['order.view'],
            $permissionIds['order.view.self'],
            $permissionIds['statistic.view'],
            $permissionIds['cart.view.self'],
            $permissionIds['cart.create.self'],
            $permissionIds['cart.update.self'],
            $permissionIds['cart.delete.self'],

        ]);

        // Member: quyền hạn giới hạn
        $member = Role::where('name', 'member')->first();
        $member->permissions()->sync([
            $permissionIds['user.view'],
            $permissionIds['user.view.self'],
            $permissionIds['user.view'],
            $permissionIds['user.index'],
            $permissionIds['user.update.self'],
            $permissionIds['user.delete.self'],
            $permissionIds['user.index'],
            $permissionIds['product.index'],
            $permissionIds['cart.view.self'],
            $permissionIds['cart.create.self'],
            $permissionIds['cart.update.self'],
            $permissionIds['cart.delete.self'],
            $permissionIds['order.create.self'],
            $permissionIds['order.view.self'],
        ]);
    }
}
