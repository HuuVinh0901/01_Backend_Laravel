<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['name' => 'Admin', 'description' => 'Quản trị toàn hệ thống'],
            ['name' => 'Manager', 'description' => 'Quản lý trung cấp'],
            ['name' => 'Leader', 'description' => 'Trưởng nhóm, điều phối'],
            ['name' => 'Member', 'description' => 'Thành viên'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role['name']], ['description' => $role['description']]);
        }
    }
}
