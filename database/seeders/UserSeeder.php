<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $names = [
            'Vinh', 'Tuan', 'Nam', 'An', 'Huy', 'Khoa', 'Linh', 'Phuc', 'Bao', 'Long',
            'Minh', 'Duc', 'Nghia', 'Kien', 'Thang', 'Phong', 'Son', 'Quang', 'Tam', 'Trung',
            'Hoa', 'Mai', 'Lan', 'Huong', 'Diep', 'Thuy', 'Hang', 'Yen', 'Ngoc', 'Trang',
            'Thanh', 'Tien', 'Dat', 'Hieu', 'Cuong', 'Tan', 'Duy', 'Binh', 'Quoc', 'Tung'
        ];

        // Lấy danh sách role id theo tên
        $roles = Role::all()->keyBy('name');

        // Tạo 40 người dùng
        foreach ($names as $index => $name) {
            $user = User::create([
                'name' => $name,
                'user_name' => strtolower(str_replace(' ', '', $name)) . rand(1000, 9999),
                'email' => strtolower(str_replace(' ', '', $name)) . '@example.com',
                'password' => Hash::make('123456'),
                'role_id' => $index === 0
                    ? $roles['Admin']->id
                    : ($index === 1 ? $roles['Manager']->id : $roles['Member']->id),
            ]);
        }
    }
}
