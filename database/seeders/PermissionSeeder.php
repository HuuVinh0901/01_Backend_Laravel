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

            // Quyền sản phẩm
            ['name' => 'product.index', 'label' => 'Xem danh sách sản phẩm'],

            // Quyền đơn hàng
            ['name' => 'order.view', 'label' => 'Xem đơn hàng'],

            // Quyền thống kê
            ['name' => 'statistic.view', 'label' => 'Xem thống kê'],
        ];

        // Tạo permission nếu chưa có, đồng thời set timestamps
        foreach ($permissions as $perm) {
            Permission::updateOrCreate(
                ['name' => $perm['name']],
                [
                    'label' => $perm['label']
                ]
            );
        }

        $permissionIds = Permission::pluck('id', 'name');

        // Gán quyền cho role

        // Admin: toàn quyền
        $admin = Role::where('name', 'admin')->first();
        $admin->permissions()->sync($permissionIds->values());

        // Manager: gần như admin, nhưng không tạo user
        $manager = Role::where('name', 'manager')->first();
        $manager->permissions()->sync([
            $permissionIds['user.view'],
            $permissionIds['user.update'],
            $permissionIds['user.delete'],
            $permissionIds['user.index'],
            $permissionIds['product.index'],
            $permissionIds['order.view'],
            $permissionIds['statistic.view'],
        ]);

        // Member: quyền hạn giới hạn
        $member = Role::where('name', 'member')->first();
        $member->permissions()->sync([
            $permissionIds['user.view.self'],
            $permissionIds['user.update.self'],
            $permissionIds['user.delete.self'],
            $permissionIds['product.index'],
        ]);
    }
}
