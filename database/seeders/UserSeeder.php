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
            ]);

            // Gán role theo thứ tự: 1 Admin, 1 Manager, 38 Member
            if ($index === 0) {
                $user->roles()->attach($roles['Admin']->id);
            } elseif ($index === 1) {
                $user->roles()->attach($roles['Manager']->id);
            } else {
                $user->roles()->attach($roles['Member']->id);
            }
        }
    }
}
