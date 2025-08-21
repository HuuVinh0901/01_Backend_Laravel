<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'Vinh',
            'Tuan',
            'Nam',
            'An',
            'Huy',
            'Khoa',
            'Linh',
            'Phuc',
            'Bao',
            'Long',
            'Minh',
            'Duc',
            'Nghia',
            'Kien',
            'Thang',
            'Phong',
            'Son',
            'Quang',
            'Tam',
            'Trung'
        ];

        // Lấy danh sách role id theo tên
        $roles = Role::all()->keyBy('name');

        foreach ($names as $index => $name) {
            $user = User::create([
                'name' => $name,
                'user_name' => strtolower($name) . rand(100, 999),
                'email' => strtolower($name) . '@example.com',
                'password' => Hash::make('123456'),
                'role_id' => $index === 0
                    ? $roles['Admin']->id
                    : ($index === 1 ? $roles['Manager']->id : $roles['Member']->id),
            ]);
        }
    }
}
