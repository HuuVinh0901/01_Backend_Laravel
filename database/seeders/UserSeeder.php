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
            ]);

            // Gán role theo thứ tự như yêu cầu
            if ($index === 0) {
                $user->roles()->attach($roles['Admin']->id);
            } elseif ($index === 1) {
                $user->roles()->attach($roles['Manager']->id);
            } elseif ($index === 2) {
                $user->roles()->attach($roles['Leader']->id);
            } else {
                $user->roles()->attach($roles['Member']->id);
            }
        }
    }
}
